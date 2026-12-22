<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $when = $request->query('when', 'upcoming');
        $query = Event::query()->withCount(['registrations as registered_count' => fn ($builder) => $builder->where('status', 'registered')]);

        if ($when === 'past') {
            $query->where('is_published', true)->where('starts_at', '<', now())->orderByDesc('starts_at');
        } elseif ($when === 'drafts') {
            $query->where('is_published', false)->orderBy('starts_at');
        } else {
            $when = 'upcoming';
            $query->where('is_published', true)->where('starts_at', '>=', now())->orderBy('starts_at');
        }

        $events = $query->paginate(20)->withQueryString();

        return view('admin.events.index', compact('events', 'when'));
    }

    public function create(): View
    {
        return view('admin.events.create', ['types' => Event::TYPES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data = $this->normalizeDhakaDateTimes($data);
        $data['slug'] = $this->uniqueSlug(trim((string) ($data['slug'] ?? '')) ?: $data['title']);
        $data['is_published'] = $request->boolean('is_published');
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('events', 'public');
        }
        unset($data['image']);

        $event = Event::create($data);

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event created.');
    }

    public function edit(Event $event): View
    {
        $event->loadCount(['registrations as registered_count' => fn ($query) => $query->where('status', 'registered')]);

        return view('admin.events.edit', ['event' => $event, 'types' => Event::TYPES]);
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate($this->rules($event));
        $data = $this->normalizeDhakaDateTimes($data);
        $data['slug'] = $this->uniqueSlug(trim((string) ($data['slug'] ?? '')) ?: $data['title'], $event->id);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($event->image_path) {
                Storage::disk('public')->delete($event->image_path);
            }
            $data['image_path'] = $request->file('image')->store('events', 'public');
        }
        unset($data['image']);

        $event->update($data);

        return redirect()->route('admin.events.edit', $event)->with('success', 'Event updated.');
    }

    public function registrations(Event $event): View
    {
        $registrations = $event->registrations()
            ->where('status', 'registered')
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('admin.events.registrations', compact('event', 'registrations'));
    }

    public function exportRegistrations(Event $event): StreamedResponse
    {
        $registrations = $event->registrations()->where('status', 'registered')->orderBy('created_at')->cursor();
        $filename = Str::slug($event->title) . '-attendees.csv';

        return response()->streamDownload(function () use ($registrations) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Message', 'Registered at (Bangladesh time)']);

            foreach ($registrations as $registration) {
                $values = [$registration->name, $registration->email, $registration->phone, $registration->message, $registration->created_at?->timezone('Asia/Dhaka')->toDateTimeString()];
                fputcsv($handle, array_map(fn ($value) => preg_match('/^[=+\-@]/', (string) $value) ? "'{$value}" : $value, $values));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Event $event)
    {
        if ($event->image_path) {
            Storage::disk('public')->delete($event->image_path);
        }

        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event and its registrations deleted.');
    }

    private function rules(?Event $event = null): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('events', 'slug')->ignore($event?->id)],
            'event_type' => ['required', Rule::in(array_keys(Event::TYPES))],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'registration_deadline' => ['nullable', 'date', 'before_or_equal:starts_at'],
            'venue' => ['nullable', 'string', 'max:255'],
            'recap_url' => ['nullable', 'url', 'max:2048'],
            'recording_url' => ['nullable', 'url', 'max:2048'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'is_published' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ];
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'event';
        $slug = $base;
        $suffix = 2;

        while (Event::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '<>', $ignoreId))->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    private function normalizeDhakaDateTimes(array $data): array
    {
        foreach (['starts_at', 'ends_at', 'registration_deadline'] as $field) {
            $data[$field] = filled($data[$field] ?? null)
                ? Carbon::parse($data[$field], 'Asia/Dhaka')->utc()
                : null;
        }

        return $data;
    }
}
