<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Join study abroad seminars, university visits, webinars and fairs. Explore student stories and take part in the community.">
    <title>Events &amp; student community — {{ config('app.name', 'EXFREELANCE') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="brand-theme bg-[#fffaf5] font-sans text-[#142b4a] antialiased">
    <header class="border-b border-[#dce8f1] bg-white/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name', 'EXFREELANCE') }} home"><x-brand-mark size="h-12 w-48" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex items-center gap-3 text-sm font-semibold text-[#365d7e] sm:gap-5" aria-label="Main navigation">
                <a href="{{ route('study-guide') }}" class="hidden hover:text-[#0757a6] sm:inline">Study guide</a>
                <a href="{{ route('public.programs.index') }}" class="hidden hover:text-[#0757a6] sm:inline">Programs</a>
                <a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-2.5 text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="relative isolate overflow-hidden bg-[#102d48] text-white">
            <div class="pointer-events-none absolute -right-20 -top-28 h-80 w-80 rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
                <nav class="text-sm text-white/65" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><span>Events &amp; community</span></nav>
                <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="max-w-3xl">
                        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#ffb15e]">Learn together, move forward</p>
                        <h1 class="mt-3 text-4xl font-semibold tracking-tight sm:text-5xl">Events &amp; student community</h1>
                        <p class="mt-4 text-base leading-7 text-white/75">Meet university representatives, get practical answers at a seminar or webinar, and learn from students who have already taken the next step.</p>
                    </div>
                    <a href="#upcoming-events" class="inline-flex items-center justify-center rounded-xl bg-[#ef8b22] px-5 py-3 text-sm font-bold text-[#142b4a] transition hover:bg-[#ffa54e]">Find an upcoming event <span class="ml-2" aria-hidden="true">↓</span></a>
                </div>
                <div class="mt-9 flex flex-wrap gap-2 text-xs font-bold text-white/80">
                    @foreach (['Seminars', 'University visits', 'Webinars', 'Study fairs'] as $type)
                        <span class="rounded-full border border-white/15 bg-white/[.06] px-3 py-2">{{ $type }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="upcoming-events" class="scroll-mt-20 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Meet us in person or online</p><h2 class="mt-2 text-3xl font-semibold tracking-tight">Upcoming events</h2><p class="mt-3 max-w-2xl text-sm leading-6 text-[#58718a]">See the format, time and location before you register. Dates and available seats are shown on each event.</p></div>
                <a href="{{ route('study-guide') }}#application" class="text-sm font-bold text-[#0757a6] hover:underline">Prepare your application first →</a>
            </div>

            @if ($upcomingEvents->isNotEmpty())
                <div class="mt-7 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($upcomingEvents as $event)
                        <article class="group flex overflow-hidden rounded-2xl border border-[#dce8f1] bg-white shadow-sm transition hover:-translate-y-1 hover:border-[#9fc2e0] hover:shadow-lg">
                            <a href="{{ route('events.show', $event->slug) }}" class="flex w-full flex-col">
                                @if ($event->image_path)
                                    <img src="{{ asset('storage/' . ltrim($event->image_path, '/')) }}" alt="" class="h-44 w-full object-cover" loading="lazy">
                                @else
                                    <div class="flex h-36 items-end bg-[radial-gradient(ellipse_at_85%_20%,rgba(10,169,207,.4),transparent_40%),linear-gradient(125deg,#102d48,#0757a6)] p-5 text-white"><span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold">{{ $event->event_type_label }}</span></div>
                                @endif
                                <div class="flex flex-1 flex-col p-5">
                                    <div class="flex items-center justify-between gap-3 text-xs font-bold"><span class="text-[#0757a6]">{{ $event->starts_at->timezone('Asia/Dhaka')->format('D, d M Y') }}</span><span class="text-right text-[#71879b]">{{ $event->starts_at->timezone('Asia/Dhaka')->format('g:i A') }}<span class="block text-[9px] font-medium">Bangladesh time</span></span></div>
                                    <h3 class="mt-3 text-lg font-bold leading-6 text-[#142b4a] group-hover:text-[#0757a6]">{{ $event->title }}</h3>
                                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-[#58718a]">{{ $event->summary }}</p>
                                    <div class="mt-5 flex items-center justify-between gap-3 border-t border-[#e7eff6] pt-4 text-xs text-[#71879b]">
                                        <span class="truncate">{{ $event->venue ?: 'Location details on event page' }}</span>
                                        <span class="shrink-0 font-bold text-[#0757a6]">Event details →</span>
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-7 rounded-3xl border border-dashed border-[#b9d1e6] bg-white px-6 py-10 text-center sm:px-10">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eef7ff] text-2xl text-[#0757a6]" aria-hidden="true">✦</span>
                    <h3 class="mt-4 text-xl font-bold">No upcoming events are listed yet</h3>
                    <p class="mx-auto mt-2 max-w-xl text-sm leading-6 text-[#71879b]">We are preparing the next seminar, university visit or online session. While you wait, explore the study guide or tell us what event would help you most.</p>
                    <div class="mt-5 flex flex-wrap justify-center gap-3"><a href="{{ route('study-guide') }}" class="rounded-xl bg-[#0757a6] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Explore the study guide</a><a href="{{ route('contact') }}" class="rounded-xl border border-[#cfe0f3] bg-white px-5 py-3 text-sm font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">Suggest an event topic</a></div>
                </div>
            @endif
        </section>

        @if ($pastEvents->isNotEmpty())
            <section id="past-events" class="border-y border-[#dce8f1] bg-[#eef7ff] px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="mx-auto max-w-7xl">
                    <div class="max-w-2xl"><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Catch up any time</p><h2 class="mt-2 text-3xl font-semibold tracking-tight">Past events &amp; recordings</h2><p class="mt-3 text-sm leading-6 text-[#58718a]">Open an event recap or watch its recording when the host has shared one.</p></div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($pastEvents as $event)
                            <article class="rounded-2xl border border-[#d3e2ee] bg-white p-5">
                                <p class="text-xs font-bold uppercase tracking-wide text-[#0757a6]">{{ $event->event_type_label }} · {{ $event->starts_at->timezone('Asia/Dhaka')->format('d M Y') }}</p>
                                <h3 class="mt-2 text-lg font-bold">{{ $event->title }}</h3>
                                <p class="mt-2 text-sm leading-6 text-[#58718a]">{{ $event->summary }}</p>
                                <div class="mt-4 flex flex-wrap gap-3 border-t border-[#e7eff6] pt-4 text-xs font-bold">
                                    @if ($event->recap_url)<a href="{{ $event->recap_url }}" target="_blank" rel="noopener noreferrer" class="text-[#0757a6] underline underline-offset-4">Read the recap ↗</a>@endif
                                    @if ($event->recording_url)<a href="{{ $event->recording_url }}" target="_blank" rel="noopener noreferrer" class="text-[#b45d18] underline underline-offset-4">Watch recording ↗</a>@endif
                                    @if (!$event->recap_url && !$event->recording_url)<a href="{{ route('events.show', $event->slug) }}" class="text-[#0757a6]">View event notes →</a>@endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section id="community" class="scroll-mt-20 mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid gap-8 lg:grid-cols-[.85fr_1.15fr] lg:items-start">
                <div class="rounded-[1.75rem] bg-[#102d48] p-6 text-white sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-[#ffb15e]">Student community</p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">Your experience can help someone else</h2>
                    <p class="mt-3 text-sm leading-6 text-white/70">Share what you learned while choosing a course, applying to a university or preparing to travel. Stories are reviewed before they appear publicly.</p>
                    <div class="mt-6 flex flex-col gap-3">
                        <a href="{{ route('student.success_stories.create') }}" class="inline-flex items-center justify-center rounded-xl bg-[#ef8b22] px-4 py-3 text-sm font-bold text-[#142b4a] transition hover:bg-[#ffa54e]">Share your student story</a>
                        <a href="{{ route('contact', ['topic' => 'student-ambassador']) }}" class="inline-flex items-center justify-center rounded-xl border border-white/20 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Ask about student ambassador opportunities</a>
                    </div>
                    <p class="mt-4 text-xs leading-5 text-white/55">Story submissions are available through a student account. Ambassador opportunities can be discussed with our team.</p>
                </div>

                <div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Learn from real journeys</p><h2 class="mt-2 text-2xl font-semibold tracking-tight">Student stories</h2></div><a href="{{ route('home') }}#stories" class="text-sm font-bold text-[#0757a6]">Explore all stories →</a></div>
                    @if ($stories->isNotEmpty())
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($stories as $story)
                                @php($storyPhoto = $story->photo_path ?: ($story->user?->role === 'student' ? $story->user?->profile_photo_path : null))
                                <a href="{{ route('public.success_stories.show', $story) }}" class="group rounded-2xl border border-[#dce8f1] bg-white p-5 transition hover:-translate-y-1 hover:shadow-lg">
                                    <div class="flex items-center gap-3"><span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#eaf3ff] font-bold text-[#0757a6]">@if ($storyPhoto)<img src="{{ asset('storage/' . ltrim($storyPhoto, '/')) }}" alt="" class="h-full w-full object-cover">@else{{ mb_substr($story->name, 0, 1) }}@endif</span><span><strong class="block text-sm">{{ $story->name }}</strong><span class="mt-1 block text-xs text-[#71879b]">{{ $story->badge ?: 'Student story' }}</span></span></div>
                                    <p class="mt-4 text-sm leading-6 text-[#58718a]">{{ Str::limit(strip_tags($story->story), 115) }}</p>
                                    <span class="mt-4 inline-flex text-xs font-bold text-[#0757a6] group-hover:text-[#b45d18]">Read the story →</span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="mt-5 rounded-2xl border border-dashed border-[#b9d1e6] bg-white p-6 text-sm leading-6 text-[#71879b]">Student stories will appear here as students share their journeys and the team approves them.</div>
                    @endif
                </div>
            </div>
        </section>

        <section class="border-t border-[#dce8f1] bg-[#f5f9fc] px-4 py-10 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Keep your plan moving</p><h2 class="mt-1 text-xl font-bold">Explore programs and prepare your next step</h2></div><div class="flex flex-wrap gap-3"><a href="{{ route('public.programs.index') }}" class="rounded-xl bg-[#0757a6] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Find programs</a><a href="{{ route('study-guide') }}#application" class="rounded-xl border border-[#cfe0f3] bg-white px-4 py-3 text-sm font-bold text-[#0757a6] hover:bg-[#eef7ff]">Application guide</a></div></div>
        </section>
    </main>
    <x-site-footer />
</body>
</html>
