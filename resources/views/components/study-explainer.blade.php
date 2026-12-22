@props([
    'topic' => 'destination',
    'context' => null,
    'href' => null,
])

@php
    $explainerContent = [
        'destination' => [
            'eyebrow' => 'Destination guide · 16-second explainer',
            'title' => $context ? "Plan your {$context} study route" : 'Choose a destination with the full picture',
            'description' => 'Check course fit, total costs, funding and the application route before you make a shortlist.',
            'cta' => 'Explore listed programs',
            'steps' => [
                ['title' => 'Study fit', 'caption' => 'Start with a subject and study level that fit your goals.', 'detail' => 'Match your subject, study level and entry profile.'],
                ['title' => 'Real costs', 'caption' => 'Look beyond tuition to housing, travel and setup costs.', 'detail' => 'Compare tuition with housing, travel and everyday costs.'],
                ['title' => 'Funding', 'caption' => 'Check scholarship terms with the institution offering them.', 'detail' => 'Review award eligibility, value and deadlines.'],
                ['title' => 'Next steps', 'caption' => 'Map application timing and verify current official requirements.', 'detail' => 'Plan deadlines and verify current official requirements.'],
            ],
        ],
        'scholarship' => [
            'eyebrow' => 'Funding guide · 16-second explainer',
            'title' => 'Check a scholarship before you count on it',
            'description' => 'A listing is a starting point. Use these four checks to understand whether an award may fit your plan.',
            'cta' => 'Plan costs after funding',
            'steps' => [
                ['title' => 'Find awards', 'caption' => 'Look at university and program funding pages for current awards.', 'detail' => 'Search the university and program funding pages.'],
                ['title' => 'Check fit', 'caption' => 'Compare academic, subject and applicant eligibility rules.', 'detail' => 'Check grades, subject and applicant eligibility.'],
                ['title' => 'Read terms', 'caption' => 'Confirm value, deadline, renewal and any separate application.', 'detail' => 'Confirm value, deadline and renewal conditions.'],
                ['title' => 'Plan backup', 'caption' => 'Build a budget that still works if an award is not granted.', 'detail' => 'Keep a realistic budget if funding is not granted.'],
            ],
        ],
        'budget' => [
            'eyebrow' => 'Budget guide · 16-second explainer',
            'title' => 'See where your first-year budget goes',
            'description' => 'Bring the main expense groups into one estimate, then subtract only funding you can reasonably plan around.',
            'cta' => 'Explore scholarship options',
            'steps' => [
                ['title' => 'Tuition', 'caption' => 'Start with the listed tuition estimate for your chosen program.', 'detail' => 'Use the current program listing as a starting estimate.'],
                ['title' => 'Living', 'caption' => 'Add accommodation, food, transport and health cover.', 'detail' => 'Include housing, food, transport and health cover.'],
                ['title' => 'Setup', 'caption' => 'Include application, test, visa, flight and arrival costs.', 'detail' => 'Add tests, documents, visa, flights and arrival costs.'],
                ['title' => 'Funding', 'caption' => 'Subtract only funding you want reflected in your estimate.', 'detail' => 'Enter funding separately; awards are not guaranteed.'],
            ],
        ],
        'application' => [
            'eyebrow' => 'Application guide · 16-second explainer',
            'title' => 'Turn your application into clear next steps',
            'description' => 'Move from an early course shortlist to an organised application, then check the latest destination instructions.',
            'cta' => 'Search listed programs',
            'steps' => [
                ['title' => 'Plan', 'caption' => 'Choose an intake and work backwards from published deadlines.', 'detail' => 'Select an intake and note each real deadline.'],
                ['title' => 'Shortlist', 'caption' => 'Compare courses, entry requirements, costs and support.', 'detail' => 'Compare course fit, entry rules and total costs.'],
                ['title' => 'Prepare', 'caption' => 'Gather records and arrange any requested test or reference.', 'detail' => 'Prepare records, language evidence and references.'],
                ['title' => 'Apply', 'caption' => 'Submit each application and track messages and decisions.', 'detail' => 'Submit, track decisions and check official visa guidance.'],
            ],
        ],
    ];

    $content = $explainerContent[$topic] ?? $explainerContent['destination'];
    $allResources = \App\Models\StudyResource::query()
        ->where('topic', $topic)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
    $managedAnimation = $allResources->firstWhere('kind', 'animation');
    $steps = $managedAnimation?->steps ?: $content['steps'];
    $resources = $allResources
        ->where('is_active', true)
        ->whereIn('kind', ['infographic', 'video'])
        ->values();
    if ($managedAnimation?->is_active) {
        $content['title'] = $managedAnimation->title;
        $content['description'] = $managedAnimation->caption;
        $content['cta'] = $managedAnimation->cta_label ?: $content['cta'];
    }
    $href ??= match ($topic) {
        'scholarship' => route('study-guide') . '#budget',
        'budget' => route('scholarships.index'),
        'application' => route('public.programs.index'),
        default => route('destinations.compare'),
    };
    if ($managedAnimation?->is_active && $managedAnimation->cta_url) {
        $href = $managedAnimation->cta_url;
    }
@endphp

@if (! $managedAnimation || $managedAnimation->is_active || $resources->isNotEmpty())
<section class="study-explainer border-y border-[#dce8f1] bg-[#f5f9fc] px-4 py-12 sm:px-6 lg:px-8 lg:py-16" @if ($managedAnimation && ! $managedAnimation->is_active) aria-label="Study resources" @else aria-labelledby="study-explainer-{{ $topic }}-heading" @endif>
    @if (! $managedAnimation || $managedAnimation->is_active)
    <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[1fr_.92fr] lg:items-center lg:gap-12">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.17em] text-[#0757a6]">{{ $content['eyebrow'] }}</p>
            <h2 id="study-explainer-{{ $topic }}-heading" class="mt-2 text-3xl font-semibold tracking-tight text-[#142b4a] sm:text-4xl">{{ $content['title'] }}</h2>
            <p class="mt-4 max-w-2xl text-sm leading-7 text-[#58718a] sm:text-base">{{ $content['description'] }}</p>

            <ol class="mt-7 grid gap-3 sm:grid-cols-2" aria-label="Four steps">
                @foreach ($steps as $index => $step)
                    <li class="study-explainer-step rounded-2xl border border-[#dce8f1] bg-white p-4 sm:p-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#eaf3ff] text-xs font-extrabold text-[#0757a6]">{{ sprintf('%02d', $index + 1) }}</span>
                            <div>
                                <h3 class="text-sm font-bold text-[#142b4a]">{{ $step['title'] }}</h3>
                                <p class="mt-1.5 text-xs leading-5 text-[#58718a] sm:text-sm">{{ $step['detail'] }}</p>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ol>

            <a href="{{ $href }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#0757a6] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#102d48] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0aa9cf] focus-visible:ring-offset-2">
                {{ $content['cta'] }} <span aria-hidden="true">→</span>
            </a>
        </div>

        <div
            x-data="{
                steps: @js($steps),
                active: 0,
                playing: false,
                timer: null,
                stop() {
                    if (this.timer) window.clearInterval(this.timer);
                    this.timer = null;
                    this.playing = false;
                },
                play() {
                    this.stop();
                    this.active = 0;
                    this.playing = true;
                    this.timer = window.setInterval(() => {
                        if (this.active >= this.steps.length - 1) {
                            this.stop();
                            return;
                        }
                        this.active += 1;
                    }, 4000);
                },
                toggle() {
                    if (this.playing) {
                        this.stop();
                        return;
                    }
                    if (this.active >= this.steps.length - 1) {
                        this.play();
                        return;
                    }
                    this.playing = true;
                    this.timer = window.setInterval(() => {
                        if (this.active >= this.steps.length - 1) {
                            this.stop();
                            return;
                        }
                        this.active += 1;
                    }, 4000);
                },
                progress() { return ((this.active + 1) / this.steps.length) * 100; }
            }"
            @keydown.escape.window="stop()"
            class="rounded-[1.75rem] border border-[#d7e5f0] bg-white p-4 shadow-xl shadow-[#142b4a]/[.07] sm:p-6"
        >
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#e5edf4] pb-4">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[.18em] text-[#d87828]">Watch the steps</p>
                    <p class="mt-1 text-sm font-bold text-[#142b4a]">A short, captioned explainer</p>
                </div>
                <span class="rounded-full bg-[#eef7ff] px-3 py-1.5 text-[11px] font-bold text-[#365d7e]">16 sec · 4 scenes</span>
            </div>

            <div class="relative mt-4 overflow-hidden rounded-2xl bg-[#102d48] p-5 text-white sm:p-7" role="group" aria-label="Animated study planning explainer">
                <div class="absolute -right-12 -top-16 h-44 w-44 rounded-full border border-white/10"></div>
                <div class="absolute -right-4 -top-8 h-28 w-28 rounded-full border border-white/10"></div>
                <div class="relative">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-[10px] font-bold uppercase tracking-[.18em] text-[#ffb15e]">Scene <span x-text="String(active + 1).padStart(2, '0')"></span> / 04</span>
                        <span class="text-[10px] font-semibold text-white/55">Captions on</span>
                    </div>

                    <div class="mt-5 flex min-h-32 items-center gap-4 sm:min-h-36">
                        <div class="study-explainer-orbit relative flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/15 bg-white/[.08] sm:h-24 sm:w-24" :class="playing ? 'study-explainer-orbit--playing' : ''">
                            <span class="study-explainer-orbit-ring absolute inset-2 rounded-full border border-[#ffb15e]/50"></span>
                            <span class="relative text-3xl font-extrabold text-[#ffb15e]" x-text="String(active + 1).padStart(2, '0')"></span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-xl font-bold tracking-tight sm:text-2xl" x-text="steps[active].title"></h3>
                            <p class="mt-2 max-w-md text-sm leading-6 text-white/75" aria-live="polite" x-text="steps[active].caption"></p>
                        </div>
                    </div>

                    <ol class="mt-2 grid grid-cols-4 gap-1.5" aria-label="Explainer scenes">
                        <template x-for="(step, index) in steps" :key="step.title">
                            <li class="rounded-lg border px-2 py-2 text-center text-[9px] font-bold leading-4 transition-colors sm:text-[10px]" :class="active === index ? 'border-[#ffb15e]/60 bg-[#ffb15e]/15 text-[#ffcf91]' : 'border-white/10 bg-white/[.04] text-white/45'">
                                <span x-text="step.title"></span>
                            </li>
                        </template>
                    </ol>

                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-white/15" role="progressbar" aria-label="Explainer progress" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="Math.round(progress())">
                        <div class="h-full rounded-full bg-[#ff9a42] transition-[width] duration-500" :style="`width: ${progress()}%`"></div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" @click="toggle()" class="inline-flex min-h-10 items-center gap-2 rounded-xl bg-white px-4 py-2 text-xs font-extrabold text-[#142b4a] transition hover:bg-[#fff0df] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#ffb15e] focus-visible:ring-offset-2 focus-visible:ring-offset-[#102d48]" :aria-label="playing ? 'Pause animated explainer' : 'Play or replay animated explainer'">
                            <svg x-show="!playing" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.2 3.8a1 1 0 0 1 1.52-.85l9.12 5.7a1.6 1.6 0 0 1 0 2.7l-9.12 5.7a1 1 0 0 1-1.52-.85V3.8Z"/></svg>
                            <svg x-cloak x-show="playing" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 4.5A1.5 1.5 0 0 1 6.5 3h.25A1.25 1.25 0 0 1 8 4.25v11.5A1.25 1.25 0 0 1 6.75 17H6.5A1.5 1.5 0 0 1 5 15.5v-11Zm7 0A1.5 1.5 0 0 1 13.5 3h.25A1.25 1.25 0 0 1 15 4.25v11.5A1.25 1.25 0 0 1 13.75 17h-.25A1.5 1.5 0 0 1 12 15.5v-11Z"/></svg>
                            <span x-text="playing ? 'Pause explainer' : (active === steps.length - 1 ? 'Replay explainer' : 'Play 16-second explainer')"></span>
                        </button>
                        <span class="text-[11px] font-medium text-white/55">Each scene includes its caption</span>
                    </div>
                </div>
            </div>

            <details class="group mt-4 rounded-xl border border-[#e5edf4] bg-[#f8fbfd] px-4 py-3">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 text-xs font-bold text-[#365d7e] marker:content-none">
                    <span>Read all captions</span><span class="text-base text-[#0757a6] transition group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <ol class="mt-3 space-y-2 border-t border-[#e5edf4] pt-3">
                    @foreach ($steps as $index => $step)
                        <li class="flex gap-2 text-xs leading-5 text-[#58718a]"><span class="font-extrabold text-[#0757a6]">{{ sprintf('%02d', $index + 1) }}</span><span>{{ $step['caption'] }}</span></li>
                    @endforeach
                </ol>
            </details>
        </div>
    </div>
    @endif

    @if ($resources->isNotEmpty())
        <div class="mx-auto mt-8 grid max-w-7xl gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($resources as $resource)
                <article class="overflow-hidden rounded-2xl border border-[#dce8f1] bg-white shadow-sm">
                    @if ($resource->kind === 'infographic' && $resource->image_path)
                        <img src="{{ asset('storage/' . ltrim($resource->image_path, '/')) }}" alt="{{ $resource->title }}" class="max-h-[34rem] w-full bg-[#f8fbfd] object-contain">
                    @elseif ($resource->kind === 'video' && $resource->videoEmbedUrl())
                        <div class="aspect-video bg-[#102d48]"><iframe src="{{ $resource->videoEmbedUrl() }}" title="{{ $resource->title }}" class="h-full w-full" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
                    @endif
                    <div class="p-5">
                        <p class="text-[10px] font-extrabold uppercase tracking-[.16em] text-[#0757a6]">{{ $resource->kind === 'video' ? 'Short video' : 'Infographic' }}</p>
                        <h3 class="mt-2 text-lg font-bold text-[#142b4a]">{{ $resource->title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-[#58718a]">{{ $resource->caption }}</p>
                        @if ($resource->cta_label && $resource->cta_url)
                            <a href="{{ $resource->cta_url }}" @if (str_starts_with($resource->cta_url, 'https://')) target="_blank" rel="noopener noreferrer" @endif class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#0757a6] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#102d48]">{{ $resource->cta_label }} <span aria-hidden="true">→</span></a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endif
