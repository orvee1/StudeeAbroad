<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\SuccessStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->published()
            ->withCount(['registrations as registered_count' => fn ($query) => $query->where('status', 'registered')])
            ->orderBy('starts_at')
            ->get();

        $upcomingEvents = $events->filter(fn (Event $event) => $event->starts_at->isFuture())->values();
        $pastEvents = $events->filter(fn (Event $event) => $event->starts_at->isPast())->sortByDesc('starts_at')->values();
        $stories = SuccessStory::query()
            ->where('is_active', true)
            ->with('user')
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('client.events.index', compact('upcomingEvents', 'pastEvents', 'stories'));
    }

    public function show(Event $event): View
    {
        abort_unless($event->is_published, 404);

        $event->loadCount(['registrations as registered_count' => fn ($query) => $query->where('status', 'registered')]);
        $relatedEvents = Event::query()
            ->published()
            ->where('id', '<>', $event->id)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        return view('client.events.show', compact('event', 'relatedEvents'));
    }

    public function register(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->is_published, 404);
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('event_registrations', 'email')->where('event_id', $event->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
        ]);

        $registered = DB::transaction(function () use ($event, $request, $data) {
            $lockedEvent = Event::query()->lockForUpdate()->findOrFail($event->id);

            if (! $lockedEvent->registrationIsOpen()) {
                return false;
            }

            EventRegistration::create([
                'event_id' => $lockedEvent->id,
                'user_id' => $request->user()?->id,
                'name' => trim($data['name']),
                'email' => mb_strtolower(trim($data['email'])),
                'phone' => isset($data['phone']) ? trim($data['phone']) : null,
                'message' => isset($data['message']) ? trim(strip_tags($data['message'])) : null,
                'consented_at' => now(),
                'status' => 'registered',
            ]);

            return true;
        });

        if (! $registered) {
            return redirect()->route('events.show', $event->slug)->with('registration_closed', 'Registration closed while you were filling in the form. Please check for another event.')->withFragment('event-registration');
        }

        return redirect()->route('events.show', $event->slug)->withFragment('event-registration')->with('success', 'Your registration has been received. Our team can contact you with event updates using the details you provided.');
    }
}
