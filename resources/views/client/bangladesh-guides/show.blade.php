<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $article['excerpt'] }} প্রতিটি admission ও visa শর্ত official source থেকে যাচাই করুন।">
    <title>{{ $article['title'] }} | {{ config('app.name', 'EXFREELANCE') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="brand-theme bg-[#fffaf5] font-sans text-[#142b4a] antialiased">
    <header class="border-b border-[#e8e5dc] bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name', 'EXFREELANCE') }} home"><x-brand-mark size="h-14 w-56" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex flex-wrap items-center gap-3 text-sm font-semibold" aria-label="Article navigation"><a href="{{ route('bd-guides.index') }}" class="text-[#365d7e] hover:text-[#0757a6]">সব গাইড</a><a href="{{ route('public.programs.index') }}" class="text-[#365d7e] hover:text-[#0757a6]">Programs</a><a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-2.5 text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a></nav>
        </div>
    </header>

    <main>
        <section class="bg-[#102d48] text-white">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
                <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><a href="{{ route('bd-guides.index') }}" class="hover:text-white">Bangladesh student guides</a><span class="mx-2">/</span><span>{{ $article['title'] }}</span></nav>
                <div class="mt-8 max-w-4xl">
                    <div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold text-[#ffb15e]">{{ $article['category_name'] }}</span><span class="text-xs text-white/60">{{ $article['reading_time'] }} মিনিট পড়া</span><span class="text-xs text-white/40" aria-hidden="true">·</span><span class="text-xs text-white/60">বাংলাদেশি শিক্ষার্থী ও পরিবারের জন্য</span></div>
                    <h1 class="mt-4 text-3xl font-semibold leading-tight tracking-tight sm:text-4xl lg:text-5xl">{{ $article['title'] }}</h1>
                    <p class="mt-5 max-w-3xl text-base leading-7 text-white/75 sm:text-lg">{{ $article['excerpt'] }}</p>
                    <x-content-provenance :review="$article['content_review'] ?? null" :source-url="$article['source_url'] ?? data_get($article, 'sources.0.url')" :reviewed-at="$article['last_reviewed'] ?? null" class="mt-4 max-w-xl rounded-xl border border-white/15 bg-white/10 p-4 text-xs leading-5 text-white/75" label="Article source" />
                </div>
            </div>
        </section>

        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_19rem] lg:px-8 lg:py-14">
            <article class="min-w-0">
                <section class="rounded-3xl border border-[#f2d6a8] bg-[#fff4df] p-5 sm:p-7" aria-labelledby="short-answer-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[.16em] text-[#a65e41]">সোজা উত্তর</p>
                    <h2 id="short-answer-heading" class="mt-2 text-xl font-bold leading-8 text-[#142b4a]">{{ $article['question'] }}</h2>
                    <p class="mt-3 text-sm leading-7 text-[#526b7e] sm:text-base">{{ $article['answer'] }}</p>
                </section>

                <div class="mt-8 space-y-9">
                    @foreach($article['sections'] as $index => $section)
                        <section id="section-{{ $index + 1 }}" class="scroll-mt-24">
                            <p class="text-xs font-extrabold uppercase tracking-[.16em] text-[#d96a18]">ধাপ {{ sprintf('%02d', $index + 1) }}</p>
                            <h2 class="mt-2 text-2xl font-semibold leading-9 tracking-tight text-[#142b4a]">{{ $section['heading'] }}</h2>
                            @foreach($section['paragraphs'] as $paragraph)<p class="mt-4 text-base leading-8 text-[#526b7e]">{{ $paragraph }}</p>@endforeach
                            @if(!empty($section['bullets']))
                                <ul class="mt-4 space-y-2.5 rounded-2xl border border-[#dce8f1] bg-white p-5 text-sm leading-6 text-[#365d7e] sm:p-6">
                                    @foreach($section['bullets'] as $bullet)<li class="flex gap-3"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-[#0aa9cf]" aria-hidden="true"></span><span>{{ $bullet }}</span></li>@endforeach
                                </ul>
                            @endif
                        </section>
                    @endforeach
                </div>

                <section class="mt-10 rounded-3xl bg-[#e8f4ec] p-5 sm:p-7" aria-labelledby="takeaways-heading">
                    <p class="text-xs font-extrabold uppercase tracking-[.16em] text-[#2b776b]">মনে রাখুন</p>
                    <h2 id="takeaways-heading" class="mt-2 text-2xl font-semibold">পরের সিদ্ধান্তের আগে এই বিষয়গুলো দেখুন</h2>
                    <ul class="mt-4 space-y-3 text-sm leading-6 text-[#365d56]">@foreach($article['takeaways'] as $takeaway)<li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white text-xs font-extrabold text-[#2b776b]" aria-hidden="true">✓</span><span>{{ $takeaway }}</span></li>@endforeach</ul>
                    <p class="mt-5 border-t border-[#cce1d2] pt-4 text-xs leading-5 text-[#526b62]">Admission, scholarship, English-test এবং visa শর্ত সময় ও institution অনুযায়ী বদলাতে পারে। আবেদন বা payment-এর আগে current official instructions যাচাই করুন।</p>
                </section>

                <section class="mt-10" aria-labelledby="related-guides-heading">
                    <div class="flex items-end justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">এরপর পড়ুন</p><h2 id="related-guides-heading" class="mt-2 text-2xl font-semibold">সম্পর্কিত গাইড</h2></div><a href="{{ route('bd-guides.index') }}" class="text-sm font-bold text-[#0757a6] hover:underline">সব গাইড</a></div>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach($relatedArticles as $related)<a href="{{ route('bd-guides.show', $related['slug']) }}" class="group rounded-2xl border border-[#dce8f1] bg-white p-5 transition hover:border-[#8ab9da] hover:shadow-md"><span class="text-xs font-bold text-[#0757a6]">{{ $related['reading_time'] }} মিনিট পড়া</span><h3 class="mt-2 font-bold leading-6 text-[#142b4a] group-hover:text-[#0757a6]">{{ $related['title'] }}</h3><span class="mt-3 inline-flex text-xs font-bold text-[#0757a6]">গাইডটি পড়ুন →</span></a>@endforeach
                    </div>
                </section>
            </article>

            <aside class="space-y-4 lg:sticky lg:top-6 lg:self-start">
                <nav class="rounded-2xl border border-[#dce8f1] bg-white p-5 shadow-sm" aria-label="এই গাইডের বিষয়বস্তু">
                    <h2 class="font-bold">এই গাইডে আছে</h2>
                    <ol class="mt-3 space-y-2.5 text-sm leading-5 text-[#526b7e]">@foreach($article['sections'] as $index => $section)<li><a href="#section-{{ $index + 1 }}" class="hover:text-[#0757a6]">{{ $section['heading'] }}</a></li>@endforeach</ol>
                </nav>
                <div class="rounded-2xl bg-[#102d48] p-5 text-white">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-[#ffb15e]">Next steps</p>
                    <h2 class="mt-2 text-lg font-bold">তথ্যগুলো নিজের plan-এ মিলিয়ে দেখুন</h2>
                    <div class="mt-4 space-y-2"><a href="{{ route('study-guide') }}#destinations" class="block rounded-xl border border-white/15 bg-white/5 px-3.5 py-3 text-sm font-semibold transition hover:bg-white/10">Destination guide দেখুন →</a><a href="{{ route('public.programs.index') }}" class="block rounded-xl border border-white/15 bg-white/5 px-3.5 py-3 text-sm font-semibold transition hover:bg-white/10">Listed programs খুঁজুন →</a><a href="{{ route('study-guide') }}#budget" class="block rounded-xl border border-white/15 bg-white/5 px-3.5 py-3 text-sm font-semibold transition hover:bg-white/10">প্রথম বছরের budget সাজান →</a><a href="{{ route('scholarships.index') }}" class="block rounded-xl border border-white/15 bg-white/5 px-3.5 py-3 text-sm font-semibold transition hover:bg-white/10">Funding option দেখুন →</a></div>
                    <a href="{{ route('contact') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#ef8b22] px-4 py-3 text-sm font-extrabold text-[#142b4a] transition hover:bg-[#ffa54e]">Team-এর সঙ্গে কথা বলুন</a>
                </div>
                <div class="rounded-2xl border border-[#dce8f1] bg-[#eef7ff] p-5">
                    <h2 class="font-bold">দেশের guide</h2><p class="mt-2 text-xs leading-5 text-[#58718a]">প্রতিটি destination-এর course, cost ও requirement আলাদাভাবে দেখুন।</p>
                    <div class="mt-3 flex flex-wrap gap-2">@foreach($destinations as $destination)<a href="{{ route('public.destinations.show', $destination->slug) }}" class="rounded-full border border-[#cfe0f3] bg-white px-3 py-1.5 text-xs font-bold text-[#365d7e] hover:border-[#0757a6] hover:text-[#0757a6]">{{ $destination->name }}</a>@endforeach</div>
                </div>
            </aside>
        </div>
    </main>
    <x-site-footer />
</body>
</html>
