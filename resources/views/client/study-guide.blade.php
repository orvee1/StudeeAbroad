<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/exfreelance-logo-mark.png') }}?v=1">
    <meta name="description" content="A practical study abroad guide for students in Bangladesh: compare destinations and programs, plan costs, prepare applications and organise your next steps.">
    <title>Study abroad guide | {{ config('app.name', 'EXFREELANCE') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="brand-theme bg-[#fffaf5] font-sans text-[#142b4a] antialiased">
    <header class="sticky top-0 z-40 border-b border-[#dce8f1] bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name', 'EXFREELANCE') }} home"><x-brand-mark size="h-14 w-56" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex flex-wrap items-center justify-end gap-x-4 gap-y-1 text-sm font-semibold text-[#365d7e]" aria-label="Main navigation">
                <a href="#journey" class="hover:text-[#0757a6]">Journey</a>
                <a href="#destinations" class="hover:text-[#0757a6]">Destinations</a>
                <a href="#budget" class="hover:text-[#0757a6]">Budget planner</a>
                <a href="#faq" class="hover:text-[#0757a6]">FAQs</a>
                <a href="{{ route('contact') }}" class="rounded-xl bg-[#0757a6] px-4 py-2.5 text-white transition hover:bg-[#06346e]">Ask a question</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="relative isolate overflow-hidden bg-[#102d48] text-white">
            <div class="pointer-events-none absolute -right-24 -top-36 h-[34rem] w-[34rem] rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-10 top-8 h-[23rem] w-[23rem] rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-[1.1fr_.9fr] lg:items-center lg:px-8 lg:py-24">
                <div>
                    <nav class="text-sm text-white/65" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><span>Study abroad guide</span></nav>
                    <p class="mt-8 text-xs font-bold uppercase tracking-[.2em] text-[#ffb15e]">A practical guide for students in Bangladesh</p>
                    <h1 class="mt-3 max-w-3xl text-4xl font-semibold leading-tight tracking-tight sm:text-5xl lg:text-6xl">Your study abroad plan, one clear step at a time.</h1>
                    <p class="mt-5 max-w-2xl text-base leading-7 text-white/75 sm:text-lg">Understand the journey, compare your options and make a checklist that works for you. Use the directory and tools here to keep exploring as your plans take shape.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#journey" class="rounded-xl bg-[#ef8b22] px-5 py-3 text-sm font-bold text-[#142b4a] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#ffa54e]">See the journey</a>
                        <a href="{{ route('destinations.compare') }}" class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">Compare destinations</a>
                        <a href="{{ route('public.programs.index') }}" class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">Explore programs</a>
                    </div>
                </div>
                <div class="guide-orbit relative mx-auto aspect-square w-full max-w-[27rem]" role="img" aria-label="Animated five-step study journey: explore, compare, apply, prepare and arrive">
                    <div class="absolute inset-[10%] rounded-full border border-dashed border-white/25"></div>
                    <div class="absolute inset-[25%] rounded-full bg-[#0757a6]/45 shadow-[0_0_80px_rgba(10,169,207,.25)]"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <svg class="h-14 w-14 text-[#ffb15e]" viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M7 38h34M12 38V22l12-9 12 9v16M19 38V27h10v11M8 22l16-12 16 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M21 19h6M21 23h6" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                        <p class="mt-3 text-xs font-bold uppercase tracking-[.18em] text-white/60">Your next chapter</p>
                        <p class="mt-1 text-xl font-bold">Starts with a plan</p>
                    </div>
                    <span class="guide-orbit-marker guide-orbit-marker--one absolute left-1/2 top-[3%] -translate-x-1/2">01 Explore</span>
                    <span class="guide-orbit-marker guide-orbit-marker--two absolute right-[-1%] top-[27%]">02 Compare</span>
                    <span class="guide-orbit-marker guide-orbit-marker--three absolute bottom-[13%] right-[1%]">03 Apply</span>
                    <span class="guide-orbit-marker guide-orbit-marker--four absolute bottom-[13%] left-[1%]">04 Prepare</span>
                    <span class="guide-orbit-marker guide-orbit-marker--five absolute left-[-1%] top-[27%]">05 Arrive</span>
                </div>
            </div>
        </section>

        <nav class="border-b border-[#dce8f1] bg-white" aria-label="Study guide sections">
            <div class="mx-auto flex max-w-7xl gap-2 overflow-x-auto px-4 py-3 text-sm font-semibold sm:px-6 lg:px-8">
                <a href="#journey" class="shrink-0 rounded-full bg-[#eef7ff] px-4 py-2 text-[#0757a6]">The journey</a>
                <a href="#destinations" class="shrink-0 rounded-full px-4 py-2 text-[#58718a] hover:bg-[#eef7ff]">Choose a destination</a>
                <a href="#programs" class="shrink-0 rounded-full px-4 py-2 text-[#58718a] hover:bg-[#eef7ff]">Choose a program</a>
                <a href="#scholarships" class="shrink-0 rounded-full px-4 py-2 text-[#58718a] hover:bg-[#eef7ff]">Scholarships</a>
                <a href="#application" class="shrink-0 rounded-full px-4 py-2 text-[#58718a] hover:bg-[#eef7ff]">Application checklist</a>
                <a href="#budget" class="shrink-0 rounded-full px-4 py-2 text-[#58718a] hover:bg-[#eef7ff]">Budget planner</a>
                <a href="#faq" class="shrink-0 rounded-full px-4 py-2 text-[#58718a] hover:bg-[#eef7ff]">FAQs</a>
            </div>
        </nav>

        <section id="journey" class="scroll-mt-24 px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-7xl">
                <div class="max-w-3xl">
                    <p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">A visual overview</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">The study abroad journey</h2>
                    <p class="mt-4 text-base leading-7 text-[#58718a]">Every destination and institution has its own requirements. This overview helps you see how the main decisions connect before you dive into the details.</p>
                </div>
                <ol class="journey-track mt-9 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    @foreach ([
                        ['01', 'Explore', 'Think about your subject, goals, preferred places and the kind of student experience you want.'],
                        ['02', 'Compare', 'Review programs, entry requirements, costs, intakes and the information available for each institution.'],
                        ['03', 'Prepare', 'Gather academic records, references, test results and application materials requested by your choices.'],
                        ['04', 'Apply', 'Submit applications by each institution’s deadline and keep track of messages and decisions.'],
                        ['05', 'Get ready', 'After an offer, follow official visa instructions and plan accommodation, travel and arrival.'],
                    ] as $step)
                        <li class="journey-step rounded-2xl border border-[#dce8f1] bg-white p-5 shadow-sm">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eef7ff] text-sm font-extrabold text-[#0757a6]">{{ $step[0] }}</span>
                            <h3 class="mt-4 text-lg font-bold">{{ $step[1] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-[#58718a]">{{ $step[2] }}</p>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-4 text-xs leading-5 text-[#71879b]">Timing, documents and visa steps depend on the institution and destination. Check current instructions with the relevant university and official government sources.</p>
            </div>
        </section>

        <section id="destinations" class="scroll-mt-24 border-y border-[#dce8f1] bg-[#eef7ff] px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-[.18em] text-[#0757a6]">Start with what matters to you</p><h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Choose a destination with a full picture</h2><p class="mt-4 text-base leading-7 text-[#58718a]">Look beyond a country’s name. Compare course availability, total cost, entry requirements, language, location, support and the options that matter to your own plans.</p></div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('destinations.compare') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-[#0757a6]/20 bg-white px-5 py-3 text-sm font-bold text-[#0757a6] shadow-sm transition hover:bg-[#f4f9fd]">Compare destinations <span aria-hidden="true">→</span></a>
                        <a href="{{ route('search') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#0757a6] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#06346e]">Browse universities <span aria-hidden="true">→</span></a>
                    </div>
                </div>
                <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($destinations as $destination)
                        <a href="{{ route('public.destinations.show', $destination->slug) }}" class="group rounded-2xl border border-[#d6e5f0] bg-white p-5 transition hover:-translate-y-0.5 hover:border-[#0aa9cf]/60 hover:shadow-lg">
                            @if ($destination->flag_path)<img src="{{ asset('storage/' . ltrim($destination->flag_path, '/')) }}" alt="" class="mb-3 h-6 w-9 rounded object-cover">@endif
                            <span class="flex items-center justify-between gap-3"><span class="text-base font-bold">{{ $destination->name }}</span><span class="text-xl" aria-hidden="true">{{ $destination->flag_path ? '' : '✦' }}</span></span>
                            <span class="mt-2 block text-sm text-[#58718a]">{{ number_format($destination->universities_count) }} {{ Str::plural('university', $destination->universities_count) }} listed</span>
                            <span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-[#0757a6]">Explore destination <span class="transition group-hover:translate-x-1" aria-hidden="true">→</span></span>
                        </a>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-[#b9d8e9] bg-white p-7 text-sm text-[#58718a]">Destination profiles are being updated. You can still browse the university directory.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <section id="programs" class="scroll-mt-24 px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[.8fr_1.2fr] lg:items-start">
                <div class="lg:sticky lg:top-28">
                    <p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">Find the right fit</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Choose a program for your future</h2>
                    <p class="mt-4 text-base leading-7 text-[#58718a]">A well-matched program should make sense for your academic background, interests, career direction and budget. Compare the details before you apply.</p>
                    <a href="{{ route('public.programs.index') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#142b4a] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0757a6]">Search listed programs <span aria-hidden="true">→</span></a>
                </div>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['Study level', 'Check whether the course is a foundation, undergraduate, postgraduate or research route, and confirm you meet its entry criteria.'],
                        ['Subject and outcomes', 'Review modules, practical learning, placements and likely career paths. Course titles can hide meaningful differences.'],
                        ['Total cost', 'Compare tuition and living costs for the full period. Check what is included and what is listed separately.'],
                        ['Intakes and duration', 'Check available start dates, application deadlines, course length and any placement or break periods.'],
                        ['Language and support', 'Review language requirements, academic support, student services and support for international students.'],
                        ['Evidence and accreditation', 'Confirm the institution and qualification are recognised for your goals using reliable, current sources.'],
                    ] as $index => $item)
                        <article class="rounded-2xl border border-[#dce8f1] bg-white p-5 shadow-sm">
                            <p class="text-xs font-extrabold uppercase tracking-[.15em] text-[#0757a6]">{{ sprintf('%02d', $index + 1) }}</p>
                            <h3 class="mt-2 font-bold">{{ $item[0] }}</h3>
                            <p class="mt-2 text-sm leading-6 text-[#58718a]">{{ $item[1] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="scholarships" class="scroll-mt-24 border-y border-[#dce8f1] bg-[#fffdf9] px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl"><p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">Funding your study</p><h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Research scholarships carefully</h2><p class="mt-4 text-base leading-7 text-[#58718a]">Scholarship availability, eligibility and value vary by institution and course. Keep a shortlist and check the original award page for every detail.</p></div>
                    <div class="flex flex-wrap gap-3"><a href="{{ route('scholarships.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#0757a6] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Find scholarship universities <span aria-hidden="true">→</span></a><a href="{{ route('public.programs.index') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-[#b9d8e9] bg-white px-5 py-3 text-sm font-bold text-[#0757a6] hover:bg-[#eef7ff]">Browse programs <span aria-hidden="true">→</span></a></div>
                </div>
                <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['Merit awards', 'May consider academic results, achievements or other evidence of excellence.'],
                        ['Need-based funding', 'May ask for financial information and have specific eligibility rules.'],
                        ['Subject or research awards', 'Can be tied to a particular faculty, field, project or study level.'],
                        ['University or external awards', 'May be offered by an institution, government, foundation or other sponsor.'],
                    ] as $award)
                        <article class="rounded-2xl border border-[#dce8f1] bg-white p-5"><h3 class="font-bold">{{ $award[0] }}</h3><p class="mt-2 text-sm leading-6 text-[#58718a]">{{ $award[1] }}</p></article>
                    @endforeach
                </div>
                <div class="mt-5 grid gap-3 rounded-2xl bg-[#eef7ff] p-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach (['Who can apply?', 'What costs are covered?', 'When is the deadline?', 'Can it be renewed or combined?'] as $question)
                        <p class="flex items-start gap-2 text-sm font-semibold text-[#365d7e]"><span class="mt-0.5 text-[#0757a6]" aria-hidden="true">✓</span>{{ $question }}</p>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="application" class="scroll-mt-24 border-y border-[#dce8f1] bg-[#fffdf9] px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-10 lg:grid-cols-[.8fr_1.2fr]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">Make progress at your pace</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Your application checklist</h2>
                    <p class="mt-4 text-base leading-7 text-[#58718a]">Use this as a starting point. Save each university’s exact checklist and deadlines, since requirements vary by course and destination.</p>
                    <div class="mt-6 rounded-2xl bg-[#eef7ff] p-5" x-data="{
                        destinationId: '', destinationName: '', checked: [false, false, false, false, false, false], status: '',
                        get done() { return this.checked.filter(Boolean).length; },
                        storageKey() { return `study-abroad-application-v1:${this.destinationId || 'general'}`; },
                        loadChecklist() {
                            try {
                                const saved = JSON.parse(localStorage.getItem(this.storageKey()) || 'null');
                                this.checked = saved && Array.isArray(saved.checked) ? this.checked.map((_, index) => Boolean(saved.checked[index])) : [false, false, false, false, false, false];
                                this.status = saved ? 'Saved progress restored on this device.' : 'No saved progress for this destination yet.';
                            } catch (error) {
                                this.status = 'This browser could not load the saved checklist.';
                            }
                        },
                        saveChecklist(showStatus = true) {
                            try {
                                localStorage.setItem(this.storageKey(), JSON.stringify({ version: 1, checked: this.checked }));
                                if (showStatus) this.status = 'Progress saved on this device.';
                            } catch (error) {
                                this.status = 'This browser could not save the checklist.';
                            }
                        },
                        syncDestination(detail) {
                            const nextId = detail.destination || '';
                            if (nextId === this.destinationId) {
                                this.destinationName = detail.destinationName || '';
                                if (this.$refs.checklistDestination) this.$refs.checklistDestination.value = nextId;
                                return;
                            }
                            this.saveChecklist(false);
                            this.destinationId = nextId;
                            this.destinationName = detail.destinationName || '';
                            if (this.$refs.checklistDestination) this.$refs.checklistDestination.value = nextId;
                            this.loadChecklist();
                        },
                        selectDestination(option) {
                            const detail = { destination: option.value, destinationName: option.dataset.countryName || '' };
                            this.syncDestination(detail);
                            window.dispatchEvent(new CustomEvent('application-destination-selected', { detail }));
                        },
                        clearChecklist() {
                            this.checked = [false, false, false, false, false, false];
                            try { localStorage.removeItem(this.storageKey()); } catch (error) { }
                            this.status = 'Checklist progress cleared for this destination.';
                        }
                    }" x-init="loadChecklist()" @budget-planner-updated.window="syncDestination($event.detail)">
                        <div class="flex flex-wrap items-center justify-between gap-3"><div><p class="text-sm font-bold">Your planning progress</p><p class="mt-1 text-xs text-[#58718a]" x-text="destinationName || 'General plan'"></p></div><p class="text-sm font-bold text-[#0757a6]" x-text="`${done} of 6`"></p></div>
                        <label class="mt-4 block text-xs font-semibold text-[#58718a]">Destination<select x-ref="checklistDestination" x-on:change="selectDestination($event.target.selectedOptions[0])" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] bg-white text-sm font-semibold text-[#142b4a] focus:border-[#0757a6] focus:ring-[#0757a6]"><option value="" data-country-name="">General plan</option>@foreach ($destinations as $destination)<option value="{{ $destination->id }}" data-country-name="{{ $destination->name }}">{{ $destination->name }}</option>@endforeach</select></label>
                        <progress class="mt-3 h-2 w-full overflow-hidden rounded-full accent-[#0757a6]" max="6" :value="done" :aria-label="`Application checklist: ${done} of 6 complete`"></progress>
                        <p class="mt-2 text-xs text-[#58718a]">This checklist saves in your browser on this device, separately for each destination.</p>
                        <ul class="mt-5 space-y-3">
                            <template x-for="(task, index) in ['Choose a target intake and work backwards from deadlines', 'Shortlist destinations, universities and programs', 'Check entry requirements and prepare missing records', 'Write requested statements and arrange references', 'Submit applications and track messages or decisions', 'After an offer, review official visa and arrival guidance']" :key="task">
                                <li><label class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-[#365d7e]"><input type="checkbox" class="mt-1 rounded border-[#a9c8dc] text-[#0757a6] focus:ring-[#0aa9cf]" :checked="checked[index]" @change="checked[index] = $event.target.checked; saveChecklist()"><span x-text="task"></span></label></li>
                            </template>
                        </ul>
                        <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-[#d5e5f0] pt-4"><button type="button" @click="saveChecklist()" class="rounded-lg bg-[#0757a6] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102d48]">Save progress</button><button type="button" @click="clearChecklist()" class="rounded-lg border border-[#b9d8e9] bg-white px-4 py-2.5 text-xs font-bold text-[#365d7e] transition hover:bg-[#f8fbff]">Clear this checklist</button><p x-text="status" aria-live="polite" class="text-xs leading-5 text-[#58718a]"></p></div>
                    </div>
                </div>
                <div class="rounded-[1.75rem] bg-[#102d48] p-6 text-white shadow-xl sm:p-8">
                    <h3 class="text-xl font-bold">Documents students are often asked to prepare</h3>
                    <p class="mt-2 text-sm leading-6 text-white/70">Use the institution’s checklist as the source of truth. This overview is a planning aid, not a destination-specific requirement list.</p>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ([['Academic records', 'Transcripts, certificates and grading details'], ['Identity documents', 'A valid passport and any requested identification'], ['English-language evidence', 'Test results or another accepted proof, if required'], ['Written materials', 'Personal statement, study plan, CV or portfolio, when requested'], ['References', 'Academic or professional references if the course asks for them'], ['Financial planning', 'Evidence and funding documents requested at the relevant stage'] ] as $item)
                            <div class="rounded-xl border border-white/10 bg-white/[.06] p-4"><h4 class="text-sm font-bold">{{ $item[0] }}</h4><p class="mt-1 text-xs leading-5 text-white/65">{{ $item[1] }}</p></div>
                        @endforeach
                    </div>
                    <p class="mt-5 rounded-xl border border-[#ffb15e]/25 bg-[#ffb15e]/10 p-4 text-xs leading-5 text-white/75">Never rely on an old checklist for a visa application. Follow the latest instructions published by the destination’s official immigration authority.</p>
                </div>
            </div>
        </section>

        <x-study-explainer topic="application" />

        <section id="budget" class="scroll-mt-24 px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[.8fr_1.2fr] lg:items-start">
                <div x-data="{
                    destination: '', destinationName: '', currency: '', listedCurrency: '', tuition: 0,
                    get canFilterTuition() { return Boolean(this.destination && this.listedCurrency && this.currency === this.listedCurrency && Number(this.tuition) > 0); },
                    programSearchUrl() {
                        const url = new URL('{{ route('public.programs.index', [], false) }}', window.location.origin);
                        if (this.destination) url.searchParams.set('country_id', this.destination);
                        if (this.canFilterTuition) url.searchParams.set('tuition_max', Math.floor(Number(this.tuition)));
                        return url.href;
                    }
                }" @budget-planner-updated.window="destination = $event.detail.destination; destinationName = $event.detail.destinationName; currency = $event.detail.currency; listedCurrency = $event.detail.listedCurrency; tuition = $event.detail.tuition">
                    <p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">Plan beyond tuition</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Build a first-year budget</h2>
                    <p class="mt-4 text-base leading-7 text-[#58718a]">Choose a destination to see the tuition range currently listed in our program directory. Add living and setup costs to make a personal first-year estimate, then keep it on this device or share a summary.</p>
                    <div class="mt-5 rounded-2xl border border-[#f1d5aa] bg-[#fff3df] p-4 text-sm leading-6 text-[#714715]">Directory tuition is an indicative range, not a quote. Open a program listing to see its source and review date when recorded. Living and setup amounts are entered by you; this planner does not provide official living costs or exchange rates. Confirm every amount with the institution and use one currency throughout.</div>
                    <a x-bind:href="programSearchUrl()" class="mt-6 inline-flex w-full flex-wrap items-center justify-center gap-x-1 gap-y-1 rounded-xl bg-[#0757a6] px-5 py-3.5 text-center text-sm font-bold text-white shadow-sm transition hover:bg-[#102d48]">
                        <span>Compare listed tuition estimates</span>
                        <span x-text="destination ? 'in ' + destinationName : 'across destinations'"></span>
                        <span x-show="canFilterTuition">starting at or under <span x-text="currency + ' ' + new Intl.NumberFormat('en-BD', { maximumFractionDigits: 0 }).format(tuition)"></span> per year</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
                <div x-data="{
                    currency: 'BDT',
                    destination: '',
                    destinationName: '',
                    listedCurrency: '',
                    listedMin: 0,
                    listedMax: 0,
                    saved: false,
                    status: '',
                    costs: { tuition: 0, accommodation: 0, living: 0, insurance: 0, applications: 0, travel: 0, funding: 0 },
                    categories: [
                        { key: 'tuition', label: 'Tuition', color: '#0757a6' },
                        { key: 'accommodation', label: 'Accommodation', color: '#0aa9cf' },
                        { key: 'living', label: 'Living and transport', color: '#ef8b22' },
                        { key: 'insurance', label: 'Health cover', color: '#8c72c7' },
                        { key: 'applications', label: 'Applications and tests', color: '#36a27b' },
                        { key: 'travel', label: 'Visa, flights and arrival', color: '#d96545' }
                    ],
                    get totalExpenses() { return this.categories.reduce((sum, category) => sum + (Number(this.costs[category.key]) || 0), 0); },
                    get netTotal() { return Math.max(0, this.totalExpenses - (Number(this.costs.funding) || 0)); },
                    get chartSegments() { return this.categories.map((category) => ({ ...category, value: Number(this.costs[category.key]) || 0, percent: this.totalExpenses ? ((Number(this.costs[category.key]) || 0) / this.totalExpenses) * 100 : 0 })); },
                    format(value) { return new Intl.NumberFormat('en-BD', { maximumFractionDigits: 0 }).format(Math.max(0, Number(value) || 0)); },
                    syncDestination(option) {
                        this.destination = option.value;
                        this.destinationName = option.dataset.countryName || '';
                        this.listedCurrency = option.dataset.currency || '';
                        this.listedMin = Number(option.dataset.tuitionMin) || 0;
                        this.listedMax = Number(option.dataset.tuitionMax) || 0;
                        if (option.dataset.currency) this.currency = option.dataset.currency;
                    },
                    syncPlannerDestination(detail) {
                        const option = Array.from(this.$refs.destination.options).find((item) => item.value === (detail.destination || ''));
                        if (!option) return;
                        this.$refs.destination.value = option.value;
                        this.syncDestination(option);
                    },
                    useListedTuition(value) {
                        if (this.listedCurrency) this.currency = this.listedCurrency;
                        this.costs.tuition = value;
                        this.status = 'Listed tuition estimate added. You can edit it below.';
                    },
                    restoreEstimate() {
                        try {
                            const saved = JSON.parse(localStorage.getItem('study-abroad-budget-v1') || 'null');
                            if (!saved || saved.version !== 1) return;
                            this.costs = { ...this.costs, ...(saved.costs || {}) };
                            this.destination = saved.destination || '';
                            this.destinationName = saved.destinationName || '';
                            this.currency = saved.currency || this.currency;
                            const option = Array.from(this.$refs.destination.options).find((item) => item.value === this.destination);
                            if (option) {
                                this.$refs.destination.value = option.value;
                                this.syncDestination(option);
                            }
                            this.currency = saved.currency || this.currency;
                            this.saved = true;
                            this.status = 'Saved estimate restored from this device.';
                        } catch (error) {
                            this.status = 'This browser could not open the saved estimate.';
                        }
                    },
                    saveEstimate() {
                        try {
                            localStorage.setItem('study-abroad-budget-v1', JSON.stringify({ version: 1, destination: this.destination, destinationName: this.destinationName, currency: this.currency, costs: this.costs }));
                            this.saved = true;
                            this.status = 'Estimate saved in this browser on this device.';
                        } catch (error) {
                            this.status = 'This browser could not save the estimate. You can still use the numbers on this page.';
                        }
                    },
                    estimateSummary() {
                        const lineItems = this.categories
                            .filter((category) => (Number(this.costs[category.key]) || 0) > 0)
                            .map((category) => `${category.label}: ${this.currency} ${this.format(this.costs[category.key])}`)
                            .join('\n');
                        return `Study abroad first-year estimate${this.destinationName ? ' — ' + this.destinationName : ''}\n${lineItems}\nFunding entered: ${this.currency} ${this.format(this.costs.funding)}\nEstimated expenses: ${this.currency} ${this.format(this.totalExpenses)}\nEstimated amount after funding: ${this.currency} ${this.format(this.netTotal)}\nCheck all figures with the institution; this is a personal estimate.`;
                    },
                    async shareEstimate() {
                        const text = this.estimateSummary();
                        try {
                            if (navigator.share) {
                                await navigator.share({ title: 'Study abroad budget estimate', text });
                                this.status = 'Share options opened.';
                            } else if (navigator.clipboard) {
                                await navigator.clipboard.writeText(text);
                                this.status = 'Budget summary copied. Paste it wherever you want to share it.';
                            } else {
                                this.status = text;
                            }
                        } catch (error) {
                            this.status = error.name === 'AbortError' ? 'Sharing cancelled.' : 'Sharing is not available in this browser.';
                        }
                    },
                    clearEstimate() {
                        this.costs = { tuition: 0, accommodation: 0, living: 0, insurance: 0, applications: 0, travel: 0, funding: 0 };
                        this.saved = false;
                        try { localStorage.removeItem('study-abroad-budget-v1'); } catch (error) { }
                        this.status = 'Your estimate and saved copy were cleared from this device.';
                    }
                }" x-init="restoreEstimate()" @application-destination-selected.window="syncPlannerDestination($event.detail)" x-effect="window.dispatchEvent(new CustomEvent('budget-planner-updated', { detail: { destination, destinationName, currency, listedCurrency, tuition: Number(costs.tuition) || 0 } }))" class="rounded-[1.75rem] border border-[#dce8f1] bg-white p-5 shadow-lg shadow-[#0757a6]/5 sm:p-7">
                    <div class="flex flex-col gap-4 border-b border-[#dce8f1] pb-5 sm:flex-row sm:items-end sm:justify-between">
                        <div><p class="text-xs font-bold uppercase tracking-[.15em] text-[#0757a6]">Interactive planner</p><h3 class="mt-1 text-xl font-bold">Your estimated first-year costs</h3></div>
                        <label class="text-xs font-semibold text-[#58718a]">Currency<select x-model="currency" class="mt-1 block rounded-lg border-[#c9dce8] bg-white py-2 text-sm font-bold text-[#142b4a] focus:border-[#0aa9cf] focus:ring-[#0aa9cf]"><option value="BDT">BDT</option><option value="USD">USD</option><option value="GBP">GBP</option><option value="EUR">EUR</option><option value="AUD">AUD</option><option value="CAD">CAD</option>@foreach ($destinations->pluck('currency')->filter()->unique() as $destinationCurrency)<option value="{{ $destinationCurrency }}">{{ $destinationCurrency }}</option>@endforeach</select></label>
                    </div>
                    <label class="mt-5 block text-sm font-semibold text-[#365d7e]">Destination<select x-ref="destination" x-on:change="syncDestination($event.target.selectedOptions[0])" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] bg-white text-sm focus:border-[#0aa9cf] focus:ring-[#0aa9cf]"><option value="" data-country-name="">Choose a destination</option>@foreach ($destinations as $destination)<option value="{{ $destination->id }}" data-country-name="{{ $destination->name }}" data-currency="{{ $destination->currency }}" data-tuition-min="{{ $destination->tuition_min ?? '' }}" data-tuition-max="{{ $destination->tuition_max ?? '' }}">{{ $destination->name }}</option>@endforeach</select><span class="mt-1 block text-xs font-normal leading-5 text-[#71879b]">Changing currency changes the label only; this planner does not convert amounts.</span></label>
                    <div x-show="listedMin || listedMax" x-cloak class="mt-3 rounded-xl border border-[#cfe0f3] bg-[#f4f9fd] p-4">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#58718a]">Current annual tuition range in listed programs</p>
                        <p class="mt-1 font-bold text-[#142b4a]"><span x-text="listedCurrency || currency"></span> <span x-text="listedMin ? format(listedMin) : 'Ask university'"></span> – <span x-text="listedMax ? format(listedMax) : 'Ask university'"></span></p>
                        <div class="mt-3 flex flex-wrap gap-2"><button type="button" x-show="listedMin" @click="useListedTuition(listedMin)" class="rounded-lg border border-[#b9d8e9] bg-white px-3 py-2 text-xs font-bold text-[#0757a6] hover:bg-[#eef7ff]">Use listed low</button><button type="button" x-show="listedMax" @click="useListedTuition(listedMax)" class="rounded-lg border border-[#b9d8e9] bg-white px-3 py-2 text-xs font-bold text-[#0757a6] hover:bg-[#eef7ff]">Use listed high</button></div>
                    </div>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach ([['tuition', 'Tuition for first year'], ['accommodation', 'Accommodation for first year'], ['living', 'Living and transport'], ['insurance', 'Health cover or insurance'], ['applications', 'Applications, tests and documents'], ['travel', 'Visa, flights and arrival costs']] as $cost)
                            <label class="text-sm font-semibold text-[#365d7e]">{{ $cost[1] }}<input type="number" min="0" step="any" inputmode="decimal" x-model.number="costs.{{ $cost[0] }}" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] text-sm focus:border-[#0aa9cf] focus:ring-[#0aa9cf]" placeholder="Enter estimate"></label>
                        @endforeach
                        <label class="text-sm font-semibold text-[#365d7e]">Scholarships or other funding<input type="number" min="0" step="any" inputmode="decimal" x-model.number="costs.funding" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] text-sm focus:border-[#0aa9cf] focus:ring-[#0aa9cf]" placeholder="Enter funding estimate"><span class="mt-1 block text-xs font-normal leading-5 text-[#71879b]">Include only funding you want reflected in your own estimate; awards are not guaranteed.</span></label>
                    </div>
                    <div class="mt-6" x-show="totalExpenses > 0" x-cloak>
                        <div class="flex items-end justify-between gap-3"><p class="text-xs font-bold uppercase tracking-[.15em] text-[#58718a]">Where your costs go</p><p class="text-xs text-[#71879b]">Expense breakdown</p></div>
                        <div class="mt-2 flex h-3 overflow-hidden rounded-full bg-[#e8eff5]" role="img" :aria-label="'Estimated expense breakdown, total ' + currency + ' ' + format(totalExpenses)"><template x-for="segment in chartSegments" :key="segment.key"><span x-show="segment.value > 0" :style="{ width: segment.percent + '%', backgroundColor: segment.color }" class="h-full transition-all duration-300"></span></template></div>
                        <div class="mt-3 grid gap-x-4 gap-y-2 sm:grid-cols-2"><template x-for="segment in chartSegments" :key="segment.key"><div x-show="segment.value > 0" class="flex items-center justify-between gap-3 text-xs"><span class="flex items-center gap-2 text-[#58718a]"><span class="h-2.5 w-2.5 rounded-full" :style="{ backgroundColor: segment.color }" aria-hidden="true"></span><span x-text="segment.label"></span></span><strong class="text-[#142b4a]"><span x-text="currency"></span> <span x-text="format(segment.value)"></span></strong></div></template></div>
                    </div>
                    <div class="mt-6 flex flex-col gap-3 rounded-2xl bg-[#eef7ff] p-5 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.15em] text-[#58718a]">Estimated amount after entered funding</p><p class="mt-1 text-3xl font-extrabold tracking-tight text-[#0757a6]"><span x-text="currency"></span> <span x-text="format(netTotal)"></span></p><p class="mt-1 text-xs text-[#71879b]">Estimated expenses: <span x-text="currency"></span> <span x-text="format(totalExpenses)"></span></p></div><button type="button" @click="clearEstimate()" class="self-start rounded-lg border border-[#b9d8e9] bg-white px-3 py-2 text-xs font-bold text-[#365d7e] hover:bg-[#f8fbff] sm:self-auto">Clear estimates</button></div>
                    <div class="mt-4 flex flex-wrap gap-2"><button type="button" @click="saveEstimate()" class="rounded-lg bg-[#0757a6] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#102d48]" x-text="saved ? 'Update saved estimate' : 'Save on this device'"></button><button type="button" @click="shareEstimate()" class="rounded-lg border border-[#b9d8e9] bg-white px-4 py-2.5 text-xs font-bold text-[#0757a6] transition hover:bg-[#f4f9fd]">Share estimate</button></div>
                    <p class="mt-3 text-xs leading-5 text-[#71879b]">Saved estimates stay in this browser on this device. They are not sent to our website. Sharing uses your browser’s share or copy feature.</p>
                    <p x-show="status" x-text="status" aria-live="polite" class="mt-2 whitespace-pre-line text-sm font-semibold leading-6 text-[#365d7e]"></p>
                </div>
            </div>
        </section>

        <x-study-explainer topic="budget" />

        <section id="faq" class="scroll-mt-24 border-y border-[#dce8f1] bg-[#eef7ff] px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[.7fr_1.3fr]">
                <div><p class="text-xs font-bold uppercase tracking-[.18em] text-[#0757a6]">Quick answers</p><h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">Study abroad questions</h2><p class="mt-4 text-base leading-7 text-[#58718a]">Requirements differ. Use these answers to plan your research, then confirm specifics with the university and official authorities.</p></div>
                <div class="space-y-3">
                    @foreach ([
                        ['How early should I start planning?', 'Start early enough to compare programs, prepare documents, meet language or entry requirements and apply before each deadline. The timeline depends on the destination, institution and intake, so begin with the dates published for your course.'],
                        ['What documents will I need?', 'Requirements vary. Universities may request academic records, identity documents, language evidence, references and written materials. Visa applications have their own current requirements; follow the official immigration checklist for your destination.'],
                        ['How do I look for scholarships?', 'Check each university and program’s scholarship pages. Compare eligibility, award value, deadlines, required documents and whether the award can be combined with other funding. Do not assume a scholarship is guaranteed.'],
                        ['How should I compare the cost of destinations?', 'Compare the whole study period, not tuition alone. Include accommodation, food, transport, insurance or health costs, application expenses, travel and initial setup. Use current estimates and keep the currency clear.'],
                        ['Can I apply to more than one university?', 'Many students compare and apply to multiple options, but application rules, fees and deadlines differ. Check each institution’s policies and keep a record of what you submitted.'],
                        ['Where should I check visa rules?', 'Use the official immigration or government website for the destination. Rules, financial evidence, processing and appointment steps can change, and university guidance may not replace official instructions.'],
                    ] as $faq)
                        <details class="group rounded-2xl border border-[#d6e5f0] bg-white p-5 open:shadow-sm">
                            <summary class="flex cursor-pointer list-none items-start justify-between gap-4 font-bold text-[#142b4a] marker:content-none"><span>{{ $faq[0] }}</span><span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#eef7ff] text-[#0757a6] transition group-open:rotate-45" aria-hidden="true">+</span></summary>
                            <p class="mt-3 max-w-3xl text-sm leading-6 text-[#58718a]">{{ $faq[1] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
            <div class="mx-auto max-w-7xl"><x-enquiry-form source="study-guide" /></div>
        </section>
    </main>

    <x-site-footer />
</body>
</html>
