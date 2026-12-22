<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Compare study destinations, listed programs, tuition ranges, intakes and official guidance in one place.">
    <title>Compare study destinations | {{ config('app.name', 'EXFREELANCE') }}</title>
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
                <a href="{{ route('public.programs.index') }}" class="hover:text-[#0757a6]">Programs</a>
                <a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-2.5 text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="bg-[#102d48] px-4 py-12 text-white sm:px-6 lg:px-8 lg:py-16">
            <div class="mx-auto max-w-7xl">
                <nav class="text-sm text-white/65" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><a href="{{ route('study-guide') }}" class="hover:text-white">Study guide</a><span class="mx-2">/</span><span>Compare destinations</span></nav>
                <div class="mt-7 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="max-w-3xl">
                        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#ffb15e]">Make a clearer shortlist</p>
                        <h1 class="mt-3 text-4xl font-semibold tracking-tight sm:text-5xl">Compare study destinations</h1>
                        <p class="mt-4 text-base leading-7 text-white/75">Put up to three countries side by side. See what is currently listed in our directory, read each destination guide and follow official sources for visa information.</p>
                    </div>
                    <a href="{{ route('study-guide') }}#destinations" class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">Explore all destination guides</a>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <form id="destination-comparison-form" method="GET" action="{{ route('destinations.compare') }}" class="rounded-3xl border border-[#dce8f1] bg-white p-5 shadow-sm sm:p-7">
                <input type="hidden" name="countries[]" value="">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <label class="text-lg font-bold" for="destination-options">Choose up to three destinations</label>
                        <p class="mt-1 text-sm text-[#71879b]">Select countries to update the comparison below.</p>
                    </div>
                    <div id="comparison-selection-count" class="text-sm font-semibold text-[#0757a6]" aria-live="polite">{{ count($selectedIds) }} of 3 selected</div>
                </div>
                <p id="comparison-limit-message" class="mt-3 text-sm font-semibold text-[#b45d18]" aria-live="polite" hidden>Choose up to three destinations. Uncheck one before adding another.</p>
                <fieldset id="destination-options" class="mt-5 grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    <legend class="sr-only">Available study destinations</legend>
                    @forelse ($countries as $country)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-[#e2ebf2] px-3 py-3 text-sm font-semibold transition hover:border-[#9fc2e0] hover:bg-[#f4f9fd]">
                            <input type="checkbox" name="countries[]" value="{{ $country->id }}" @checked(in_array((int) $country->id, $selectedIds, true)) class="h-4 w-4 rounded border-[#9bb2c5] text-[#0757a6] focus:ring-[#0757a6]">
                            @if ($country->flag_path)<img src="{{ asset('storage/' . ltrim($country->flag_path, '/')) }}" alt="" class="h-5 w-7 rounded object-cover">@endif
                            <span>{{ $country->name }}</span>
                        </label>
                    @empty
                        <p class="text-sm text-[#71879b]">Destination options are being added.</p>
                    @endforelse
                </fieldset>
                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#0757a6] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Compare selected destinations</button>
                    <p class="text-xs leading-5 text-[#71879b]">Directory totals and tuition ranges reflect active listings and can change as programs are added or updated.</p>
                </div>
            </form>
        </section>

        @if ($comparisons->isNotEmpty())
            <section class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8" aria-labelledby="comparison-heading">
                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div><p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">Your shortlist</p><h2 id="comparison-heading" class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Destination details side by side</h2></div>
                    <p class="text-xs text-[#71879b]">Swipe horizontally to compare every column on a small screen.</p>
                </div>
                <div class="overflow-x-auto rounded-2xl border border-[#dce8f1] bg-white shadow-sm" tabindex="0" aria-label="Scrollable destination comparison table">
                    <table class="min-w-[48rem] w-full border-collapse text-left text-sm">
                        <caption class="sr-only">Comparison of selected study destinations, directory information and country guidance</caption>
                        <thead>
                            <tr class="bg-[#102d48] text-white">
                                <th scope="col" class="sticky left-0 z-10 w-48 border-r border-white/10 bg-[#102d48] px-4 py-4 text-xs font-bold uppercase tracking-wide">Compare</th>
                                @foreach ($comparisons as $comparison)
                                    <th scope="col" class="min-w-64 px-4 py-4 align-top">
                                        <div class="flex items-center gap-3">
                                            @if ($comparison['country']->flag_path)<img src="{{ asset('storage/' . ltrim($comparison['country']->flag_path, '/')) }}" alt="" class="h-7 w-10 rounded object-cover">@endif
                                            <span class="text-base font-bold">{{ $comparison['country']->name }}</span>
                                        </div>
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            <a href="{{ route('public.destinations.show', $comparison['country']->slug) }}" class="rounded-lg bg-white px-3 py-2 text-xs font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">Country guide</a>
                                            <a href="{{ route('public.programs.index', ['country_id' => $comparison['country']->id]) }}" class="rounded-lg border border-white/30 px-3 py-2 text-xs font-bold text-white transition hover:bg-white/10">Find programs</a>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#e7eff6]">
                            <tr>
                                <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">Listed options</th>
                                @foreach ($comparisons as $comparison)
                                    <td class="px-4 py-4 leading-6"><strong>{{ number_format($comparison['universities']) }}</strong> {{ Str::plural('university', $comparison['universities']) }}<br><strong>{{ number_format($comparison['programs']) }}</strong> {{ Str::plural('program', $comparison['programs']) }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">Study levels listed</th>
                                @foreach ($comparisons as $comparison)
                                    <td class="px-4 py-4 leading-6">{{ $comparison['levels']->isNotEmpty() ? $comparison['levels']->join(', ') : 'Not listed yet' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">Subjects listed</th>
                                @foreach ($comparisons as $comparison)
                                    <td class="px-4 py-4 leading-6">{{ $comparison['fields']->isNotEmpty() ? $comparison['fields']->join(', ') : 'Not listed yet' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">Annual tuition range</th>
                                @foreach ($comparisons as $comparison)
                                    <td class="px-4 py-4 leading-6">
                                        @if ($comparison['tuition_min'] !== null || $comparison['tuition_max'] !== null)
                                            <strong>{{ $comparison['country']->currency ? $comparison['country']->currency . ' ' : '' }}{{ $comparison['tuition_min'] !== null ? number_format($comparison['tuition_min']) : 'Ask university' }} – {{ $comparison['tuition_max'] !== null ? number_format($comparison['tuition_max']) : 'Ask university' }}</strong>
                                            <span class="mt-1 block text-xs text-[#71879b]">Range from active program listings; individual fees may differ.</span>
                                        @else
                                            Not listed yet. Check current fees with each institution.
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                            <tr>
                                <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">Listed intakes</th>
                                @foreach ($comparisons as $comparison)
                                    <td class="px-4 py-4 leading-6">{{ $comparison['intakes']->isNotEmpty() ? $comparison['intakes']->join(', ') : 'Not listed yet; check each program page.' }}</td>
                                @endforeach
                            </tr>
                            @foreach ([
                                ['english_requirements', 'English language requirements'],
                                ['costs', 'Costs and budgeting'],
                                ['scholarships', 'Scholarships and funding'],
                                ['visa', 'Student visa overview'],
                                ['student_work', 'Work during study'],
                                ['post_study', 'After graduation'],
                            ] as [$key, $label])
                                <tr>
                                    <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">{{ $label }}</th>
                                    @foreach ($comparisons as $comparison)
                                        <td class="whitespace-pre-line px-4 py-4 leading-6">{{ $comparison['guide'][$key] ?? 'Not published yet. Check the official source or ask the institution.' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr>
                                <th scope="row" class="sticky left-0 z-[1] border-r border-[#e7eff6] bg-[#f4f9fd] px-4 py-4 font-bold">Official sources</th>
                                @foreach ($comparisons as $comparison)
                                    <td class="px-4 py-4">
                                        @if ($comparison['sources']->isNotEmpty())
                                            <ul class="space-y-2">@foreach ($comparison['sources'] as $source)<li><a href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#0757a6] underline decoration-[#a9c8e2] underline-offset-4 hover:text-[#b45d18]">{{ $source['label'] }} <span aria-hidden="true">↗</span></a></li>@endforeach</ul>
                                        @else
                                            No verified official link published yet.
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="mt-4 text-xs leading-5 text-[#71879b]">Visa, work, post-study and admission rules can change and may depend on your course and circumstances. Use the official links and confirm details with the university before making plans.</p>
            </section>
        @else
            <section class="mx-auto max-w-3xl px-4 pb-14 text-center sm:px-6 lg:px-8" aria-live="polite">
                <div class="rounded-3xl border border-dashed border-[#b9d1e6] bg-white p-8 sm:p-12">
                    <h2 class="text-2xl font-semibold">Choose destinations to compare</h2>
                    <p class="mt-3 text-sm leading-6 text-[#71879b]">Select one, two or three countries above, then press “Compare selected destinations” to see their details together.</p>
                </div>
            </section>
        @endif

        <section class="border-y border-[#dce8f1] bg-[#eef7ff] px-4 py-10 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl flex-col gap-5 rounded-3xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-8">
                <div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#d96a18]">Need help narrowing it down?</p><h2 class="mt-2 text-2xl font-semibold">Talk through your shortlist with our team</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[#58718a]">Share your subject, study level and budget to get help exploring programs and the next steps.</p></div>
                <a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#ef8b22] px-5 py-3 text-sm font-bold text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a>
            </div>
        </section>
    </main>

    <script>
        (() => {
            const checkboxes = Array.from(document.querySelectorAll('#destination-options input[type="checkbox"]'));
            const counter = document.getElementById('comparison-selection-count');
            const limitMessage = document.getElementById('comparison-limit-message');
            const updateCount = () => {
                const checked = checkboxes.filter((checkbox) => checkbox.checked).length;
                counter.textContent = `${checked} of 3 selected`;
            };

            checkboxes.forEach((checkbox) => checkbox.addEventListener('change', () => {
                const checked = checkboxes.filter((item) => item.checked);
                if (checked.length > 3) {
                    checkbox.checked = false;
                    limitMessage.hidden = false;
                } else {
                    limitMessage.hidden = true;
                }
                updateCount();
            }));
        })();
    </script>
</body>
</html>
