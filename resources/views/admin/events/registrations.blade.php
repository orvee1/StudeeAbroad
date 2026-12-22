@extends('admin.layouts.app')

@section('page_title', 'Event attendees')
@section('breadcrumb', 'Admin / Events / Attendees')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><a href="{{ route('admin.events.edit', $event) }}" class="text-sm font-bold text-emerald-700 hover:underline">← Back to event</a><h2 class="mt-3 text-2xl font-extrabold">{{ $event->title }}</h2><p class="mt-1 text-sm text-slate-600">{{ $event->starts_at->timezone('Asia/Dhaka')->format('D, d M Y · g:i A') }} Bangladesh time · {{ $event->registrationCount() }} registered</p></div>
            <a href="{{ route('admin.events.registrations.export', $event) }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800">Download attendee CSV</a>
        </div>
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto"><table class="min-w-full text-sm"><thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Phone</th><th class="px-5 py-3">Question or note</th><th class="px-5 py-3">Registered</th></tr></thead><tbody class="divide-y divide-slate-100">
                @forelse ($registrations as $registration)<tr class="align-top"><td class="px-5 py-4 font-semibold text-slate-900">{{ $registration->name }}</td><td class="px-5 py-4"><a href="mailto:{{ $registration->email }}" class="text-emerald-700 hover:underline">{{ $registration->email }}</a></td><td class="px-5 py-4 text-slate-600">{{ $registration->phone ?: '—' }}</td><td class="max-w-sm whitespace-pre-line px-5 py-4 text-slate-600">{{ $registration->message ?: '—' }}</td><td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $registration->created_at->timezone('Asia/Dhaka')->format('d M Y · g:i A') }}</td></tr>
                @empty<tr><td colspan="5" class="px-5 py-12 text-center text-sm text-slate-500">No registrations have been received yet.</td></tr>@endforelse
            </tbody></table></div>
            @if ($registrations->hasPages())<div class="border-t border-slate-100 p-4">{{ $registrations->links() }}</div>@endif
        </div>
        <p class="text-xs leading-5 text-slate-500">Attendee contact details are for coordinating this event. Store and share the downloaded file only with staff who need it.</p>
    </div>
@endsection
