@extends('admin.layouts.app')

@section('page_title', 'Events & community')
@section('breadcrumb', 'Admin / Website content / Events')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div><p class="text-sm font-semibold text-emerald-700">Plan and manage public sessions</p><h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Events &amp; community</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Publish seminars, university visits, webinars and fairs. Past events can link to a recap or recording.</p></div>
            <a href="{{ route('admin.events.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800">Add an event</a>
        </div>

        @if (session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif

        <div class="flex flex-wrap gap-2" aria-label="Event filters">
            @foreach (['upcoming' => 'Upcoming', 'past' => 'Past events', 'drafts' => 'Drafts'] as $key => $label)
                <a href="{{ route('admin.events.index', ['when' => $key]) }}" @class(['rounded-xl border px-4 py-2.5 text-sm font-bold transition', 'border-emerald-700 bg-emerald-700 text-white' => $when === $key, 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' => $when !== $key])>{{ $label }}</a>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Event</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Registrations</th><th class="px-5 py-3">Visibility</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($events as $event)
                            <tr class="align-top hover:bg-slate-50/60">
                                <td class="px-5 py-4"><div class="font-bold text-slate-900">{{ $event->title }}</div><div class="mt-1 text-xs text-slate-500">{{ $event->event_type_label }} · {{ $event->venue ?: 'Location not set' }}</div></td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-700"><div class="font-semibold">{{ $event->starts_at->timezone('Asia/Dhaka')->format('d M Y') }}</div><div class="mt-1 text-xs text-slate-500">{{ $event->starts_at->timezone('Asia/Dhaka')->format('g:i A') }} · BD</div></td>
                                <td class="px-5 py-4"><div class="font-bold text-slate-900">{{ $event->registrationCount() }}@if ($event->capacity) / {{ $event->capacity }}@endif</div><a href="{{ route('admin.events.registrations', $event) }}" class="mt-1 inline-flex text-xs font-semibold text-emerald-700 hover:underline">View attendees</a></td>
                                <td class="px-5 py-4"><span @class(['rounded-full px-2.5 py-1 text-xs font-bold', 'bg-emerald-50 text-emerald-700' => $event->is_published, 'bg-amber-50 text-amber-700' => !$event->is_published])>{{ $event->is_published ? 'Published' : 'Draft' }}</span></td>
                                <td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Edit</a>@if ($event->is_published)<a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">View ↗</a>@endif</div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center"><p class="font-bold text-slate-800">No {{ $when === 'drafts' ? 'drafts' : $when . ' events' }} found</p><p class="mt-1 text-sm text-slate-500">Add an event with its date and registration details to publish it.</p><a href="{{ route('admin.events.create') }}" class="mt-4 inline-flex rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">Create an event</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($events->hasPages())<div class="border-t border-slate-100 p-4">{{ $events->links() }}</div>@endif
        </div>
    </div>
@endsection
