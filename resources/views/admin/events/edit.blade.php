@extends('admin.layouts.app')

@section('page_title', 'Edit event')
@section('breadcrumb', 'Admin / Events / Edit')

@section('content')
    <div class="mx-auto max-w-5xl space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><a href="{{ route('admin.events.index') }}" class="text-sm font-bold text-emerald-700 hover:underline">← Back to events</a><h2 class="mt-3 text-2xl font-extrabold">Edit {{ $event->title }}</h2><p class="mt-1 text-sm text-slate-600">Manage details, publication and post-event resources.</p></div>
            <div class="flex flex-wrap gap-2"><a href="{{ route('admin.events.registrations', $event) }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">{{ $event->registrationCount() }} attendees</a>@if ($event->is_published)<a href="{{ route('events.show', $event->slug) }}" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">View public event ↗</a>@endif</div>
        </div>
        @if (session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
        @include('admin.events._form', ['types' => $types, 'action' => route('admin.events.update', $event)])
        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event and all of its registrations?')" class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
            @csrf @method('DELETE')
            <p class="text-sm font-bold text-rose-900">Delete this event</p><p class="mt-1 text-xs leading-5 text-rose-800">This also removes its registration records. Download the attendee CSV first if you need to keep it.</p>
            <button type="submit" class="mt-4 rounded-xl border border-rose-300 bg-white px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-100">Delete event</button>
        </form>
    </div>
@endsection
