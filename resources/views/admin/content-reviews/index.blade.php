@extends('admin.layouts.app')

@section('title', 'Content sources & reviews')
@section('page_title', 'Content sources & review dates')
@section('breadcrumb', 'Website content / Trust & updates')

@section('content')
    <div class="space-y-6">
        @if (session('success'))
            <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900">{{ session('success') }}</div>
        @endif

        <section class="grid gap-3 sm:grid-cols-2" aria-label="Review totals">
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5"><p class="text-xs font-bold uppercase tracking-wide text-amber-800">Due for review</p><p class="mt-1 text-3xl font-extrabold text-amber-950">{{ number_format($dueCount) }}</p></div>
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5"><p class="text-xs font-bold uppercase tracking-wide text-emerald-800">Current</p><p class="mt-1 text-3xl font-extrabold text-emerald-950">{{ number_format($currentCount) }}</p></div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div><h2 class="text-lg font-extrabold text-slate-950">Source register</h2><p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">Add the original institution or official authority URL and the date your team checked it. A saved review is due again after 180 days.</p></div>
                <form method="GET" action="{{ route('admin.content_reviews.index') }}" class="grid gap-2 sm:grid-cols-2">
                    <label class="text-xs font-bold text-slate-600">Status<select name="status" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"><option value="due" @selected($filter === 'due')>Due or missing</option><option value="current" @selected($filter === 'current')>Current</option><option value="all" @selected($filter === 'all')>All items</option></select></label>
                    <label class="text-xs font-bold text-slate-600">Content type<select name="type" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"><option value="">All types</option>@foreach ($types as $type => $label)<option value="{{ $type }}" @selected($typeFilter === $type)>{{ $label }}</option>@endforeach</select></label>
                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-bold text-white hover:bg-slate-700 sm:col-span-2">Apply filters</button>
                </form>
            </div>

            <div class="mt-6 space-y-4">
                @forelse ($items as $item)
                    @php($editingThisItem = session('review_edit_key') === ($item['content_type'] . ':' . $item['content_key']))
                    <article class="rounded-2xl border {{ $item['is_due'] ? 'border-amber-200 bg-amber-50/40' : 'border-slate-200 bg-white' }} p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-slate-700">{{ $item['type_label'] }}</span><span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $item['is_due'] ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' }}">{{ $item['is_due'] ? 'Due / missing' : 'Current' }}</span></div>
                                <h3 class="mt-2 text-base font-extrabold text-slate-950">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-xs text-slate-500">{{ $item['context'] }} <span aria-hidden="true">·</span> Key: {{ $item['content_key'] }}</p>
                                @if ($item['reviewed_at'])<p class="mt-2 text-xs text-slate-600">Last checked {{ \Illuminate\Support\Carbon::parse($item['reviewed_at'])->format('F j, Y') }}@if ($item['review_due_at']) · due {{ \Illuminate\Support\Carbon::parse($item['review_due_at'])->format('F j, Y') }}@endif</p>@else<p class="mt-2 text-xs font-semibold text-amber-800">No review date recorded</p>@endif
                            </div>
                            @if ($item['edit_url'])<a href="{{ $item['edit_url'] }}" target="_blank" rel="noopener noreferrer" class="shrink-0 text-sm font-bold text-blue-700 underline underline-offset-2">Edit content ↗</a>@endif
                        </div>

                        <form method="POST" action="{{ route('admin.content_reviews.update', [$item['content_type'], $item['content_key']]) }}" class="mt-4 grid gap-3 border-t border-slate-200 pt-4 lg:grid-cols-[minmax(0,1.5fr)_12rem_minmax(0,1fr)_auto] lg:items-end">
                            @csrf
                            @method('PUT')
                            <label class="text-xs font-bold text-slate-700">Official source URL
                                <input type="url" name="source_url" value="{{ $editingThisItem ? old('source_url', $item['source_url']) : $item['source_url'] }}" placeholder="https://institution.example/official-page" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                @if ($editingThisItem) @error('source_url')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror @endif
                            </label>
                            <label class="text-xs font-bold text-slate-700">Date checked
                                <input type="date" name="reviewed_at" value="{{ $editingThisItem ? old('reviewed_at', $item['reviewed_at']) : $item['reviewed_at'] }}" max="{{ now('Asia/Dhaka')->toDateString() }}" required class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                @if ($editingThisItem) @error('reviewed_at')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror @endif
                            </label>
                            <label class="text-xs font-bold text-slate-700">Internal review note
                                <input type="text" name="notes" value="{{ $editingThisItem ? old('notes', $item['notes']) : $item['notes'] }}" maxlength="2000" placeholder="What was checked? (optional)" class="mt-1 block w-full rounded-lg border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                                @if ($editingThisItem) @error('notes')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror @endif
                            </label>
                            <button class="rounded-lg bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600 focus-visible:ring-offset-2">Save review</button>
                        </form>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-10 text-center"><h3 class="font-bold text-slate-900">No items match these filters</h3><p class="mt-2 text-sm text-slate-600">Try another status or content type.</p></div>
                @endforelse
            </div>

            @if ($items->hasPages())<div class="mt-5 border-t border-slate-100 pt-4">{{ $items->links() }}</div>@endif
        </section>
    </div>
@endsection
