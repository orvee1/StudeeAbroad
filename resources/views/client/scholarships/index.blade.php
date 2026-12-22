<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Find universities in our directory marked as offering scholarships, then check eligibility, award details and deadlines with the institution.">
    <title>Scholarship finder | {{ config('app.name', 'EXFREELANCE') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="brand-theme bg-[#fffaf5] font-sans text-[#142b4a] antialiased">
    <header class="border-b border-[#dce8f1] bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name', 'EXFREELANCE') }} home"><x-brand-mark size="h-14 w-56" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex flex-wrap items-center justify-end gap-x-4 gap-y-1 text-sm font-semibold text-[#365d7e]" aria-label="Main navigation">
                <a href="{{ route('study-guide') }}" class="hover:text-[#0757a6]">Study guide</a>
                <a href="{{ route('destinations.compare') }}" class="hover:text-[#0757a6]">Compare destinations</a>
                <a href="{{ route('public.programs.index') }}" class="hover:text-[#0757a6]">Programs</a>
                <a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-2.5 text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="bg-[#102d48] px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
            <div class="mx-auto max-w-7xl">
                <nav class="text-sm text-white/65" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><a href="{{ route('study-guide') }}#scholarships" class="hover:text-white">Study guide</a><span class="mx-2">/</span><span>Scholarship finder</span></nav>
                <div class="mt-7 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="max-w-3xl">
                        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#ffb15e]">Funding your next step</p>
                        <h1 class="mt-3 text-4xl font-semibold tracking-tight sm:text-5xl">Explore scholarship options</h1>
                        <p class="mt-4 text-base leading-7 text-white/75">Search universities and programs, then filter for scholarship availability recorded in our directory. An unmarked university may still offer funding, so confirm details with the institution.</p>
                    </div>
                    <a href="{{ route('study-guide') }}#budget" class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">Open the budget planner</a>
                </div>
            </div>
        </section>

        <x-study-explainer topic="scholarship" />

        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[18rem_minmax(0,1fr)] lg:items-start">
                <aside class="rounded-2xl border border-[#dce8f1] bg-white p-5 shadow-sm lg:sticky lg:top-5">
                    <div class="flex items-center justify-between gap-3"><div><h2 class="font-bold">Refine your search</h2><p class="mt-1 text-xs text-[#71879b]">Choose the options that fit your plan.</p></div><a href="{{ route('scholarships.index') }}" class="text-xs font-bold text-[#0757a6] hover:underline">Reset</a></div>
                    <form method="GET" action="{{ route('scholarships.index') }}" class="mt-5 space-y-4">
                        <div><label for="scholarship-q" class="text-sm font-semibold">University name</label><input id="scholarship-q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search universities" class="mt-1.5 w-full rounded-xl border-[#d5e0e8] text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"></div>
                        <div><label for="scholarship-country" class="text-sm font-semibold">Destination</label><select id="scholarship-country" name="country_id" class="mt-1.5 w-full rounded-xl border-[#d5e0e8] bg-white text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"><option value="">Any destination</option>@foreach ($countries as $country)<option value="{{ $country->id }}" @selected(($filters['country_id'] ?? '') == $country->id)>{{ $country->name }}</option>@endforeach</select></div>
                        <div><label for="scholarship-level" class="text-sm font-semibold">Study level</label><select id="scholarship-level" name="level" class="mt-1.5 w-full rounded-xl border-[#d5e0e8] bg-white text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"><option value="">Any level</option>@foreach ($levels as $level)<option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>@endforeach</select></div>
                        <div><label for="scholarship-field" class="text-sm font-semibold">Subject area</label><select id="scholarship-field" name="field" class="mt-1.5 w-full rounded-xl border-[#d5e0e8] bg-white text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"><option value="">Any subject</option>@foreach ($fields as $field)<option value="{{ $field }}" @selected(($filters['field'] ?? '') === $field)>{{ $field }}</option>@endforeach</select></div>
                        <div><label for="scholarship-availability" class="text-sm font-semibold">Scholarship status</label><select id="scholarship-availability" name="availability" class="mt-1.5 w-full rounded-xl border-[#d5e0e8] bg-white text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"><option value="all" @selected(($filters['availability'] ?? 'all') === 'all')>Any directory status</option><option value="available" @selected(($filters['availability'] ?? '') === 'available')>Marked as available</option><option value="not_recorded" @selected(($filters['availability'] ?? '') === 'not_recorded')>Not marked as available</option></select></div>
                        <button class="w-full rounded-xl bg-[#0757a6] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Show matching universities</button>
                    </form>
                    <p class="mt-4 border-t border-[#e7eff6] pt-4 text-xs leading-5 text-[#71879b]">Scholarship status is an institution-level directory field. It does not confirm a specific award or guarantee eligibility.</p>
                </aside>

                <section aria-labelledby="scholarship-results-heading">
                    <div class="flex flex-col gap-2 border-b border-[#dce8f1] pb-4 sm:flex-row sm:items-end sm:justify-between">
                        <div><p class="text-sm text-[#71879b]">University directory</p><h2 id="scholarship-results-heading" class="mt-1 text-2xl font-semibold">{{ number_format($universities->total()) }} {{ Str::plural('university', $universities->total()) }} found</h2></div>
                        <p class="text-xs text-[#71879b]">Check award details and deadlines with each university.</p>
                    </div>
                    <div class="mt-5 space-y-4">
                        @forelse ($universities as $university)
                            <article class="rounded-2xl border border-[#dce8f1] bg-white p-5 shadow-sm transition hover:border-[#9fc2e0] hover:shadow-md sm:p-6">
                                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $university->scholarship_available ? 'bg-[#e8f6ef] text-[#24764c]' : 'bg-[#f1f4f6] text-[#5c6f7e]' }}">{{ $university->scholarship_available ? 'Scholarship availability marked' : 'No availability marked' }}</span>@if ($university->is_featured)<span class="rounded-full bg-[#fff2df] px-3 py-1 text-xs font-bold text-[#a85c1b]">Featured university</span>@endif</div>
                                        <h3 class="mt-3 text-xl font-bold"><a href="{{ route('public.universities.show', $university->slug) }}" class="hover:text-[#0757a6]">{{ $university->name }}</a></h3>
                                        <p class="mt-1 text-sm text-[#71879b]">{{ collect([$university->city?->name, $university->state?->name, $university->country?->name])->filter()->unique()->implode(', ') ?: 'Location details not listed' }}</p>
                                        <p class="mt-4 max-w-2xl text-sm leading-6 text-[#58718a]">{{ $university->scholarship_available ? 'Our directory marks this university as offering scholarship support. Award names, values, eligibility and deadlines need to be confirmed with the university.' : 'Our directory has no scholarship availability recorded for this university. It may still offer funding; ask the institution directly.' }}</p>
                                        <x-content-provenance :review="$university->scholarshipReview" compact class="mt-2 text-xs leading-5 text-[#71879b]" label="Scholarship source" />
                                    </div>
                                    <div class="shrink-0 rounded-xl bg-[#f4f9fd] px-4 py-3 text-sm sm:min-w-36 sm:text-right"><span class="block text-xs font-semibold uppercase tracking-wide text-[#71879b]">Matching programs</span><strong class="mt-1 block text-xl text-[#0757a6]">{{ number_format($university->matching_programs_count) }}</strong></div>
                                </div>
                                <div class="mt-5 flex flex-wrap gap-2 border-t border-[#e7eff6] pt-4"><a href="{{ route('public.universities.show', $university->slug) }}" class="inline-flex items-center justify-center rounded-lg bg-[#0757a6] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102d48]">View university details</a><a href="{{ route('public.programs.index', array_filter(['country_id' => $university->country_id, 'level' => $filters['level'] ?? null, 'field' => $filters['field'] ?? null])) }}" class="inline-flex items-center justify-center rounded-lg border border-[#cfe0f3] px-4 py-2.5 text-xs font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">Explore matching programs</a></div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-dashed border-[#b9d1e6] bg-white p-8 text-center sm:p-10"><span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#eef7ff] text-2xl text-[#0757a6]" aria-hidden="true">◎</span><h3 class="mt-4 text-xl font-bold">No matching universities found</h3><p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-[#71879b]">Try another destination, subject or study level. If you filtered for scholarship availability, clear that filter to browse universities whose status has not been marked yet. You can also check university funding pages or ask our team for help.</p><a href="{{ route('contact') }}" class="mt-5 inline-flex rounded-xl bg-[#ef8b22] px-5 py-3 text-sm font-bold text-[#142b4a] transition hover:bg-[#ffa54e]">Ask about funding options</a></div>
                        @endforelse
                    </div>
                    @if ($universities->hasPages())<nav class="mt-6" aria-label="Scholarship result pages">{{ $universities->links() }}</nav>@endif
                </section>
            </div>
        </section>

        <section class="border-y border-[#dce8f1] bg-[#eef7ff] px-4 py-12 sm:px-6 lg:px-8">
            <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[.8fr_1.2fr]">
                <div><p class="text-xs font-bold uppercase tracking-[.18em] text-[#0757a6]">Before applying</p><h2 class="mt-2 text-3xl font-semibold tracking-tight">Check the full award conditions</h2><p class="mt-4 text-sm leading-6 text-[#58718a]">A scholarship may depend on your grades, course, study level, application timing and continuing academic performance. Ask the university for the current written terms before including an award in your budget.</p><a href="{{ route('study-guide') }}#budget" class="mt-5 inline-flex rounded-xl bg-[#102d48] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#0757a6]">Estimate your first-year costs</a></div>
                <div class="grid gap-3 sm:grid-cols-2">@foreach ([['Eligibility','Check academic results, subject prerequisites, nationality and any separate application.'],['Award value','Confirm whether support is a fee discount, fixed award or living-cost contribution.'],['Deadlines','Check scholarship deadlines separately from the program application date.'],['Renewal terms','Ask whether the award continues automatically or requires grades and annual review.']] as [$title, $copy])<article class="rounded-2xl border border-[#d6e5f0] bg-white p-5"><h3 class="font-bold">{{ $title }}</h3><p class="mt-2 text-sm leading-6 text-[#58718a]">{{ $copy }}</p></article>@endforeach</div>
            </div>
        </section>

        <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Common questions</p><h2 class="mt-2 text-3xl font-semibold tracking-tight">Scholarship search FAQs</h2>
            <div class="mt-6 space-y-3">@foreach ([['Does a listing mean I will receive a scholarship?', 'No. It means the university is marked as offering scholarship support. Every award has its own eligibility rules, deadlines and available funding.'],['Are award amounts and deadlines shown here?', 'Not unless those details have been published and checked. Confirm the latest award information directly with the university.'],['What if no universities match my search?', 'Try another destination, study level or subject. You can also contact our team or check university funding pages directly.']] as [$question, $answer])<details class="group rounded-2xl border border-[#dce8f1] bg-white p-5"><summary class="flex cursor-pointer list-none items-start justify-between gap-4 font-bold"><span>{{ $question }}</span><span class="text-[#0757a6] transition group-open:rotate-45" aria-hidden="true">+</span></summary><p class="mt-3 text-sm leading-6 text-[#58718a]">{{ $answer }}</p></details>@endforeach</div>
        </section>

        <section class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8 lg:pb-20"><div class="flex flex-col gap-5 rounded-[1.75rem] bg-[#102d48] p-6 text-white sm:flex-row sm:items-center sm:justify-between sm:p-8"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#ffb15e]">Talk through your options</p><h2 class="mt-2 text-2xl font-semibold">Build a funding plan that fits your study goal</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-white/70">Share your destination, course and budget so our team can help you find useful next steps.</p></div><a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#ef8b22] px-5 py-3 text-sm font-bold text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a></div></section>
    </main>
    <x-site-footer />
</body>
</html>
