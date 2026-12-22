<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Save up to three programs and compare university, destination, tuition, level, duration, language and intake details.">
    <title>Compare study programs | {{ config('app.name', 'EXFREELANCE') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data class="brand-theme bg-[#fbf9f4] font-sans text-[#183b36] antialiased">
    <header class="border-b border-[#e8e5db] bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3"><x-brand-mark size="h-14 w-56" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex flex-wrap items-center gap-3 text-sm" aria-label="Program comparison navigation"><a href="{{ route('public.programs.index') }}" class="font-semibold text-[#52665f]">Browse programs</a><a href="{{ route('study-guide') }}" class="font-semibold text-[#52665f]">Study guide</a></nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
        <nav class="text-sm text-[#819087]" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-[#174f46]">Home</a><span class="mx-2">/</span><a href="{{ route('public.programs.index') }}" class="hover:text-[#174f46]">Programs</a><span class="mx-2">/</span><span>Compare</span></nav>
        <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-3xl"><p class="text-xs font-bold uppercase tracking-[.16em] text-[#b96748]">Your study shortlist</p><h1 class="mt-2 text-4xl font-semibold tracking-tight sm:text-5xl">Compare programs side by side</h1><p class="mt-4 text-base leading-7 text-[#687871]">Compare up to three saved programs using the information currently listed. Confirm tuition, entry requirements and intakes with each university before applying.</p></div>
            <a href="{{ route('public.programs.index') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#174f46] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#103e37]">Find more programs</a>
        </div>

        @if ($programs->isNotEmpty())
            <section class="mt-8" aria-labelledby="program-comparison-heading">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-3"><div><h2 id="program-comparison-heading" class="text-2xl font-semibold">Selected program comparison</h2><p class="mt-1 text-sm text-[#819087]">{{ $programs->count() }} of up to 3 programs</p></div><a href="{{ route('public.programs.compare') }}" class="text-sm font-bold text-[#174f46] hover:underline">Manage saved shortlist</a></div>
                <div class="overflow-x-auto rounded-2xl border border-[#e6e5dc] bg-white shadow-sm" tabindex="0" aria-label="Scrollable comparison table">
                    <table class="min-w-[48rem] w-full border-collapse text-left text-sm">
                        <caption class="sr-only">Comparison of selected university study programs</caption>
                        <thead><tr class="bg-[#174f46] text-white"><th scope="col" class="sticky left-0 z-10 w-44 border-r border-white/10 bg-[#174f46] px-4 py-4 text-xs font-bold uppercase tracking-wide">Compare</th>
                            @foreach ($programs as $program)<th scope="col" class="min-w-64 px-4 py-4 align-top"><span class="text-base font-bold">{{ $program->title }}</span><a href="{{ route('public.programs.show', ['university' => $program->university->slug, 'program' => $program->slug]) }}" class="mt-2 inline-flex text-xs font-semibold text-white/75 underline underline-offset-4 hover:text-white">Full program details <span class="ml-1" aria-hidden="true">↗</span></a></th>@endforeach
                        </tr></thead>
                        <tbody class="divide-y divide-[#e9e7df]">
                            @foreach ([['University', fn ($program) => $program->university->name], ['Destination', fn ($program) => $program->university->country?->name ?: 'Not listed'], ['Study level', fn ($program) => $program->level ?: 'Not listed'], ['Subject', fn ($program) => $program->field ?: 'Not listed'], ['Duration', fn ($program) => $program->duration_months ? $program->duration_months . ' months' : 'Not listed'], ['Language', fn ($program) => $program->language ?: 'Not listed'], ['Intakes', fn ($program) => $program->intake_months ? implode(', ', $program->intake_months) : 'Not listed']] as [$label, $value])
                                <tr><th scope="row" class="sticky left-0 z-[1] border-r border-[#e9e7df] bg-[#f3f8f2] px-4 py-4 font-bold">{{ $label }}</th>@foreach ($programs as $program)<td class="px-4 py-4 leading-6">{{ $value($program) }}</td>@endforeach</tr>
                            @endforeach
                            <tr><th scope="row" class="sticky left-0 z-[1] border-r border-[#e9e7df] bg-[#f3f8f2] px-4 py-4 font-bold">Annual tuition</th>@foreach ($programs as $program)
                                @php
                                    $annualMin = $program->tuition_per_year_min ?? ($program->tuition_per_semester_min !== null && $program->semesters_per_year ? $program->tuition_per_semester_min * $program->semesters_per_year : null);
                                    $annualMax = $program->tuition_per_year_max ?? ($program->tuition_per_semester_max !== null && $program->semesters_per_year ? $program->tuition_per_semester_max * $program->semesters_per_year : null);
                                @endphp
                                <td class="px-4 py-4 leading-6">@if ($annualMin !== null || $annualMax !== null)<strong>{{ $program->university->country?->currency ? $program->university->country->currency . ' ' : '' }}{{ $annualMin !== null ? number_format($annualMin) : '—' }}–{{ $annualMax !== null ? number_format($annualMax) : '—' }}</strong><span class="mt-1 block text-xs text-[#819087]">Estimate from listing</span>@else Ask university for current fees @endif</td>
                            @endforeach</tr>
                            <tr><th scope="row" class="sticky left-0 z-[1] border-r border-[#e9e7df] bg-[#f3f8f2] px-4 py-4 font-bold">Scholarships</th>@foreach ($programs as $program)<td class="px-4 py-4">{{ is_null($program->university->scholarship_available) ? 'Not confirmed' : ($program->university->scholarship_available ? 'Availability marked' : 'Not listed') }}</td>@endforeach</tr>
                            <tr><th scope="row" class="sticky left-0 z-[1] border-r border-[#e9e7df] bg-[#f3f8f2] px-4 py-4 font-bold">Program source &amp; review</th>@foreach ($programs as $program)<td class="px-4 py-4"><x-content-provenance :review="$program->infoReview" compact label="Program source" /></td>@endforeach</tr>
                            <tr><th scope="row" class="sticky left-0 z-[1] border-r border-[#e9e7df] bg-[#f3f8f2] px-4 py-4 font-bold">Tuition source &amp; review</th>@foreach ($programs as $program)<td class="px-4 py-4">@if ($program->tuition_per_year_min !== null || $program->tuition_per_year_max !== null || $program->tuition_per_semester_min !== null || $program->tuition_per_semester_max !== null)<x-content-provenance :review="$program->costReview" compact label="Tuition source" />@else Tuition not listed @endif</td>@endforeach</tr>
                            <tr><th scope="row" class="sticky left-0 z-[1] border-r border-[#e9e7df] bg-[#f3f8f2] px-4 py-4 font-bold">Scholarship source &amp; review</th>@foreach ($programs as $program)<td class="px-4 py-4"><x-content-provenance :review="$program->university->scholarshipReview" compact label="Scholarship source" /></td>@endforeach</tr>
                        </tbody>
                    </table>
                </div>
                <p class="mt-3 text-xs leading-5 text-[#819087]">Tuition figures remain in each destination’s listed currency. No exchange conversion is applied. Amounts, admission conditions and dates can change.</p>
            </section>
        @else
            <section class="mt-8 rounded-3xl border border-[#dce8f1] bg-white p-6 shadow-sm sm:p-8" aria-labelledby="saved-shortlist-heading">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between"><div><h2 id="saved-shortlist-heading" class="text-2xl font-semibold">Your saved programs</h2><p class="mt-1 text-sm text-[#819087]">Saved on this browser and device. Choose up to three.</p></div><button type="button" x-show="$store.programShortlist.items.length" @click="$store.programShortlist.clear()" class="self-start rounded-lg border border-[#d6e1e7] px-3 py-2 text-xs font-bold text-[#52665f] hover:bg-[#f3f8f2]">Clear shortlist</button></div>
                <div x-show="$store.programShortlist.items.length" x-cloak class="mt-5 space-y-3">
                    <template x-for="program in $store.programShortlist.items" :key="program.id">
                        <article class="flex flex-col gap-3 rounded-xl border border-[#e6e5dc] p-4 sm:flex-row sm:items-center sm:justify-between"><div class="min-w-0"><a :href="program.url" class="font-bold text-[#174f46] hover:underline" x-text="program.title"></a><p class="mt-1 text-xs text-[#819087]"><span x-text="program.university"></span><span x-show="program.country"> · <span x-text="program.country"></span></span></p><p class="mt-1 text-xs text-[#71817a]"><span x-text="program.level"></span><span x-show="program.field"> · <span x-text="program.field"></span></span></p></div><button type="button" @click="$store.programShortlist.toggle(program)" class="self-start rounded-lg border border-[#d6e1e7] px-3 py-2 text-xs font-bold text-[#52665f] hover:bg-[#f3f8f2] sm:self-auto">Remove</button></article>
                    </template>
                    <a x-bind:href="$store.programShortlist.compareUrl('{{ route('public.programs.compare', [], false) }}')" class="inline-flex items-center justify-center rounded-xl bg-[#0757a6] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Compare saved programs (<span x-text="$store.programShortlist.items.length"></span>) <span class="ml-2" aria-hidden="true">→</span></a>
                </div>
                <div x-show="!$store.programShortlist.items.length" class="mt-5 rounded-2xl border border-dashed border-[#cbd9df] p-8 text-center"><p class="font-bold">Your shortlist is empty</p><p class="mt-2 text-sm text-[#819087]">Browse the directory and add programs you want to compare.</p><a href="{{ route('public.programs.index') }}" class="mt-4 inline-flex rounded-xl bg-[#174f46] px-4 py-2.5 text-sm font-bold text-white">Browse programs</a></div>
                <p x-text="$store.programShortlist.status" aria-live="polite" class="mt-3 text-sm font-semibold text-[#174f46]"></p>
            </section>
        @endif
    </main>
    <x-site-footer />
</body>
</html>
