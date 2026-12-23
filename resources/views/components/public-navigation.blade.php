@php
    $homeUrl = route('home');
    $studyGuideUrl = route('study-guide');
    $destinationActive = request()->routeIs('public.destinations.show', 'destinations.compare');
    $universitiesActive = request()->routeIs('search', 'public.universities.show');
    $programsActive = request()->routeIs('public.programs.*');
    $scholarshipsActive = request()->routeIs('scholarships.*');
    $guideActive = request()->routeIs('study-guide', 'bd-guides.*');
    $exploreActive = request()->routeIs('events.*', 'public.success_stories.*', 'bd-guides.*', 'destinations.compare');
@endphp

<header
    x-data="{ mobileOpen: false, exploreOpen: false }"
    @keydown.escape.window="mobileOpen = false; exploreOpen = false"
    class="sticky top-0 z-50 border-b border-[#dce8f1] bg-white/95 shadow-sm shadow-[#142b4a]/5 backdrop-blur-xl"
>
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2.5 sm:px-6 lg:px-8">
        <a href="{{ $homeUrl }}" class="flex min-w-0 shrink-0 items-center rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0757a6] focus-visible:ring-offset-4" aria-label="{{ config('app.name', 'EXFREELANCE') }} home">
            <x-brand-mark size="h-12 w-48" wrapper-class="rounded-lg ring-0 bg-transparent" />
        </a>

        <nav class="hidden items-center gap-1 text-sm font-semibold xl:flex" aria-label="Main navigation">
            <a href="{{ $homeUrl }}#destinations" @class(['rounded-xl px-3 py-2.5 transition hover:bg-[#eef7ff] hover:text-[#0757a6]', 'bg-[#eef7ff] text-[#0757a6]' => $destinationActive, 'text-[#365d7e]' => ! $destinationActive])>Destinations</a>
            <a href="{{ route('search') }}" @class(['rounded-xl px-3 py-2.5 transition hover:bg-[#eef7ff] hover:text-[#0757a6]', 'bg-[#eef7ff] text-[#0757a6]' => $universitiesActive, 'text-[#365d7e]' => ! $universitiesActive])>Universities</a>
            <a href="{{ route('public.programs.index') }}" @class(['rounded-xl px-3 py-2.5 transition hover:bg-[#eef7ff] hover:text-[#0757a6]', 'bg-[#eef7ff] text-[#0757a6]' => $programsActive, 'text-[#365d7e]' => ! $programsActive])>Programs</a>
            <a href="{{ route('scholarships.index') }}" @class(['rounded-xl px-3 py-2.5 transition hover:bg-[#eef7ff] hover:text-[#0757a6]', 'bg-[#eef7ff] text-[#0757a6]' => $scholarshipsActive, 'text-[#365d7e]' => ! $scholarshipsActive])>Scholarships</a>
            <a href="{{ $studyGuideUrl }}" @class(['rounded-xl px-3 py-2.5 transition hover:bg-[#eef7ff] hover:text-[#0757a6]', 'bg-[#eef7ff] text-[#0757a6]' => $guideActive, 'text-[#365d7e]' => ! $guideActive])>Study guide</a>

            <div
                class="relative"
                @mouseenter="exploreOpen = true"
                @mouseleave="exploreOpen = false"
                @focusout="if (!$el.contains($event.relatedTarget)) exploreOpen = false"
                @click.outside="exploreOpen = false"
                @keydown.escape.stop.prevent="exploreOpen = false; $refs.exploreTrigger.focus()"
            >
                <button
                    type="button"
                    x-ref="exploreTrigger"
                    @click="exploreOpen = true"
                    :aria-expanded="exploreOpen.toString()"
                    aria-haspopup="true"
                    aria-controls="public-explore-menu"
                    @class(['inline-flex items-center gap-1 rounded-xl px-3 py-2.5 transition hover:bg-[#eef7ff] hover:text-[#0757a6]', 'bg-[#eef7ff] text-[#0757a6]' => $exploreActive, 'text-[#365d7e]' => ! $exploreActive])
                >
                    Explore
                    <svg class="h-3.5 w-3.5 transition-transform" :class="exploreOpen && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 0 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </button>

                <div id="public-explore-menu" x-cloak x-show="exploreOpen" x-transition.origin.top.right class="absolute right-0 top-full z-50 w-[36rem] max-w-[calc(100vw-2rem)] rounded-3xl border border-[#dce8f1] bg-white p-5 shadow-2xl shadow-[#142b4a]/15">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-[#8196a7]">Plan your next step</p>
                            <a href="{{ $studyGuideUrl }}#journey" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Study journey <span class="mt-0.5 block text-xs font-medium leading-5 text-[#71879b]">See the process from choosing a course to arrival.</span></a>
                            <a href="{{ $studyGuideUrl }}#application" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">How to apply <span class="mt-0.5 block text-xs font-medium leading-5 text-[#71879b]">Organise documents, deadlines and next steps.</span></a>
                            <a href="{{ $studyGuideUrl }}#budget" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Budget planner <span class="mt-0.5 block text-xs font-medium leading-5 text-[#71879b]">Estimate tuition and first-year expenses.</span></a>
                            <a href="{{ $studyGuideUrl }}#faq" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">FAQs <span class="mt-0.5 block text-xs font-medium leading-5 text-[#71879b]">Get clear answers to common questions.</span></a>
                        </div>
                        <div>
                            <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-[#8196a7]">More to explore</p>
                            <a href="{{ route('destinations.compare') }}" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Compare destinations</a>
                            <a href="{{ route('public.programs.compare') }}" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Compare programs</a>
                            <a href="{{ route('bd-guides.index') }}" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Bangladesh student guides</a>
                            <a href="{{ route('events.index') }}" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Events &amp; community</a>
                            <a href="{{ $homeUrl }}#stories" @click="exploreOpen = false" class="block rounded-2xl px-3 py-2.5 text-sm font-bold text-[#142b4a] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Student stories</a>
                        </div>
                    </div>
                </div>
            </div>

            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('student.dashboard') }}" class="rounded-xl px-3 py-2.5 text-sm font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">My dashboard</a>
            @else
                <a href="{{ route('login') }}" class="rounded-xl px-3 py-2.5 text-sm font-bold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Log in</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-gradient-to-r from-[#142b4a] via-[#0757a6] to-[#0aa9cf] px-4 py-2.5 text-sm font-extrabold text-white shadow-sm transition hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0757a6] focus-visible:ring-offset-2">Create account</a>
            @endauth

            <a href="{{ route('contact') }}" class="ml-2 inline-flex items-center gap-2 rounded-xl bg-[#ef8b22] px-4 py-2.5 text-sm font-extrabold text-[#142b4a] shadow-sm transition hover:-translate-y-0.5 hover:bg-[#ffa54e] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ef8b22] focus-visible:ring-offset-2">
                Talk to our team
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-8 8 2.7-3H17a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7a3 3 0 0 0-3 3v7a3 3 0 0 0 1 2.3V20Z"/></svg>
            </a>
        </nav>

        <button type="button" x-ref="mobileToggle" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-controls="public-mobile-navigation" :aria-label="mobileOpen ? 'Close navigation menu' : 'Open navigation menu'" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#dce8f1] bg-white text-[#142b4a] shadow-sm transition hover:border-[#9fc2e0] hover:bg-[#f4f9ff] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0757a6] focus-visible:ring-offset-2 xl:hidden">
            <svg x-cloak x-show="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-cloak x-show="mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <div id="public-mobile-navigation" x-cloak x-show="mobileOpen" x-transition @keydown.escape.stop.prevent="mobileOpen = false; $refs.mobileToggle.focus()" class="border-t border-[#e7eef4] bg-white xl:hidden">
        <nav class="mx-auto max-h-[calc(100vh-4rem)] max-w-7xl overflow-y-auto px-4 py-4 sm:px-6 lg:px-8" aria-label="Mobile navigation">
            <div class="grid gap-1 sm:grid-cols-2">
                <a href="{{ $homeUrl }}#destinations" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-bold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Destinations</a>
                <a href="{{ route('search') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-bold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Universities</a>
                <a href="{{ route('public.programs.index') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-bold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Programs</a>
                <a href="{{ route('scholarships.index') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-bold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Scholarships</a>
                <a href="{{ $studyGuideUrl }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-bold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Study guide</a>
            </div>

            <div class="mt-4 border-t border-[#e7eef4] pt-4">
                <p class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-[.16em] text-[#8196a7]">Explore more</p>
                <div class="grid gap-1 sm:grid-cols-2">
                    <a href="{{ $studyGuideUrl }}#journey" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Study journey</a>
                    <a href="{{ $studyGuideUrl }}#application" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">How to apply</a>
                    <a href="{{ $studyGuideUrl }}#budget" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Budget planner</a>
                    <a href="{{ $studyGuideUrl }}#faq" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">FAQs</a>
                    <a href="{{ route('destinations.compare') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Compare destinations</a>
                    <a href="{{ route('public.programs.compare') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Compare programs</a>
                    <a href="{{ route('bd-guides.index') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Bangladesh student guides</a>
                    <a href="{{ route('events.index') }}" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Events &amp; community</a>
                    <a href="{{ $homeUrl }}#stories" @click="mobileOpen = false" class="rounded-xl px-3 py-3 text-sm font-semibold text-[#365d7e] transition hover:bg-[#eef7ff] hover:text-[#0757a6]">Student stories</a>
                </div>
            </div>

            <div class="mt-4 grid gap-2 border-t border-[#e7eef4] pt-4 sm:grid-cols-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('student.dashboard') }}" @click="mobileOpen = false" class="inline-flex items-center justify-center rounded-xl border border-[#dce8f1] px-4 py-3 text-sm font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">My dashboard</a>
                @else
                    <a href="{{ route('login') }}" @click="mobileOpen = false" class="inline-flex items-center justify-center rounded-xl border border-[#dce8f1] px-4 py-3 text-sm font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">Log in</a>
                    <a href="{{ route('register') }}" @click="mobileOpen = false" class="inline-flex items-center justify-center rounded-xl border border-[#dce8f1] px-4 py-3 text-sm font-bold text-[#0757a6] transition hover:bg-[#eef7ff]">Create account</a>
                @endauth
                <a href="{{ route('contact') }}" @click="mobileOpen = false" class="inline-flex items-center justify-center rounded-xl bg-[#ef8b22] px-4 py-3 text-sm font-extrabold text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a>
            </div>
        </nav>
    </div>
</header>
