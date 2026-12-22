@extends('admin.layouts.app')

@section('title', 'Infographics & videos')
@section('page_title', 'Infographics & short videos')
@section('breadcrumb', 'Website content / Study explainers')

@section('content')
    <div class="space-y-6">
        @if (session('success'))<div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-900">{{ session('success') }}</div>@endif

        <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div><h2 class="text-lg font-extrabold text-slate-950">Manage study explainers</h2><p class="mt-1 max-w-2xl text-sm leading-6 text-slate-600">Edit the four-scene animations, upload infographic images, or add YouTube/Vimeo short videos. Choose a guide topic and link each item to the next useful page.</p></div>
            <a href="{{ route('study_resources.create') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-slate-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-700">Add infographic or video</a>
        </section>

        <form method="GET" action="{{ route('study_resources.index') }}" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-4">
            <label class="text-xs font-bold text-slate-600">Topic<select name="topic" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"><option value="">All topics</option>@foreach ($topics as $key => $label)<option value="{{ $key }}" @selected(($filters['topic'] ?? '') === $key)>{{ $label }}</option>@endforeach</select></label>
            <label class="text-xs font-bold text-slate-600">Media type<select name="kind" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"><option value="">All media</option>@foreach ($kinds as $key => $label)<option value="{{ $key }}" @selected(($filters['kind'] ?? '') === $key)>{{ $label }}</option>@endforeach</select></label>
            <label class="text-xs font-bold text-slate-600">Status<select name="status" class="mt-1 block w-full rounded-lg border-slate-300 text-sm"><option value="active" @selected(($filters['status'] ?? 'active') === 'active')>Published</option><option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Hidden</option><option value="all" @selected(($filters['status'] ?? '') === 'all')>All</option></select></label>
            <button class="self-end rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Filter</button>
        </form>

        <section class="space-y-3">
            @forelse ($resources as $resource)
                <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:p-5">
                    @if ($resource->kind === 'infographic' && $resource->image_path)
                        <img src="{{ asset('storage/' . ltrim($resource->image_path, '/')) }}" alt="{{ $resource->title }}" class="h-24 w-full rounded-xl border border-slate-200 object-cover sm:w-36">
                    @else
                        <div class="flex h-24 w-full shrink-0 items-center justify-center rounded-xl bg-slate-100 text-3xl text-slate-500 sm:w-36" aria-hidden="true">▶</div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-800">{{ $topics[$resource->topic] ?? $resource->topic }}</span><span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-700">{{ $kinds[$resource->kind] ?? $resource->kind }}</span><span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $resource->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">{{ $resource->is_active ? 'Published' : 'Hidden' }}</span><span class="text-xs text-slate-500">Order {{ $resource->sort_order }}</span></div>
                        <h3 class="mt-2 text-base font-extrabold text-slate-950">{{ $resource->title }}</h3>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $resource->caption }}</p>
                        @if ($resource->cta_url)<p class="mt-1 truncate text-xs text-slate-500">CTA: {{ $resource->cta_label }} → {{ $resource->cta_url }}</p>@endif
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('study_resources.edit', $resource) }}" class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Edit</a>
                        @if ($resource->kind !== 'animation')<form method="POST" action="{{ route('study_resources.destroy', $resource) }}" onsubmit="return confirm('Delete this study resource?')">@csrf @method('DELETE')<button class="rounded-lg border border-rose-200 px-3.5 py-2 text-sm font-bold text-rose-700 hover:bg-rose-50">Delete</button></form>@else<span class="text-xs text-slate-500">Hide by unpublishing</span>@endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center"><h3 class="font-bold text-slate-900">No explainers found</h3><p class="mt-2 text-sm text-slate-600">Add an infographic image or short video for a guide topic.</p></div>
            @endforelse
            @if ($resources->hasPages())<div class="pt-3">{{ $resources->links() }}</div>@endif
        </section>
    </div>
@endsection
