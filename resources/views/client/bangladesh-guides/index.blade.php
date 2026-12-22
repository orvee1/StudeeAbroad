<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="বাংলাদেশি শিক্ষার্থী ও পরিবারের জন্য HSC-এর পর বিদেশে পড়া, study gap, GPA, বাজেট, subject choice এবং IELTS প্রস্তুতির সহজ গাইড।">
    <title>বাংলাদেশি শিক্ষার্থীদের গাইড | {{ config('app.name', 'EXFREELANCE') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="brand-theme bg-[#fffaf5] font-sans text-[#142b4a] antialiased">
    <header class="border-b border-[#e8e5dc] bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name', 'EXFREELANCE') }} home"><x-brand-mark size="h-14 w-56" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex flex-wrap items-center gap-3 text-sm font-semibold" aria-label="Guide navigation">
                <a href="{{ route('study-guide') }}" class="text-[#365d7e] hover:text-[#0757a6]">Study guide</a>
                <a href="{{ route('public.programs.index') }}" class="text-[#365d7e] hover:text-[#0757a6]">Programs</a>
                <a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-2.5 text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="relative isolate overflow-hidden bg-[#102d48] text-white">
            <div class="pointer-events-none absolute -right-20 -top-32 -z-10 h-[30rem] w-[30rem] rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="pointer-events-none absolute right-16 top-14 -z-10 h-[19rem] w-[19rem] rounded-full border border-white/10" aria-hidden="true"></div>
            <div class="mx-auto grid max-w-7xl gap-9 px-4 py-14 sm:px-6 sm:py-18 lg:grid-cols-[1fr_.72fr] lg:items-center lg:px-8 lg:py-20">
                <div>
                    <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><span>Bangladesh student guides</span></nav>
                    <p class="mt-8 text-xs font-bold uppercase tracking-[.18em] text-[#ffb15e]">বাংলাদেশের শিক্ষার্থী ও পরিবারের জন্য</p>
                    <h1 class="mt-3 max-w-3xl text-4xl font-semibold leading-tight tracking-tight sm:text-5xl lg:text-6xl">বিদেশে পড়ার বড় প্রশ্নগুলো, সহজ ধাপে।</h1>
                    <p class="mt-5 max-w-2xl text-base leading-7 text-white/75 sm:text-lg">HSC-এর পর কোন পথ, study gap কীভাবে ব্যাখ্যা করবেন, GPA বা budget নিয়ে কী ভাববেন—নিজের profile অনুযায়ী তথ্য মিলিয়ে next step ঠিক করুন।</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#articles" class="rounded-xl bg-[#ef8b22] px-5 py-3 text-sm font-bold text-[#142b4a] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#ffa54e]">সব গাইড দেখুন</a>
                        <a href="{{ route('destinations.compare') }}" class="rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/15">দেশগুলো তুলনা করুন</a>
                    </div>
                </div>
                <div class="rounded-[1.75rem] border border-white/15 bg-white/10 p-5 shadow-2xl backdrop-blur-sm sm:p-7">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-[#ffb15e]">একটি ভালো plan-এর ৩টি ভিত্তি</p>
                    <div class="mt-5 space-y-3">
                        @foreach ([['01', 'নিজের profile বুঝুন', 'Result, subject, study gap ও প্রস্তুতি লিখে নিন।'], ['02', 'Official তথ্য মিলিয়ে নিন', 'প্রতিটি course ও institution-এর current requirement পড়ুন।'], ['03', 'পরিবারের সঙ্গে plan করুন', 'সময়, মোট খরচ ও অনিশ্চয়তা একসঙ্গে বিবেচনা করুন।']] as [$number, $title, $copy])
                            <div class="flex gap-4 rounded-2xl border border-white/10 bg-[#0d2740]/65 p-4"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ef8b22] text-xs font-extrabold text-[#142b4a]">{{ $number }}</span><div><h2 class="font-bold">{{ $title }}</h2><p class="mt-1 text-sm leading-6 text-white/70">{{ $copy }}</p></div></div>
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs leading-5 text-white/55">Admission, scholarship ও visa-এর নিয়ম institution এবং destination অনুযায়ী বদলায়। প্রতিটি সিদ্ধান্তের আগে official source যাচাই করুন।</p>
                </div>
            </div>
        </section>

        <section id="articles" class="scroll-mt-20 px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="mx-auto max-w-7xl">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-3xl"><p class="text-xs font-bold uppercase tracking-[.18em] text-[#d96a18]">প্রশ্ন থেকে next step</p><h2 class="mt-2 text-3xl font-semibold tracking-tight sm:text-4xl">কোন বিষয়টি নিয়ে ভাবছেন?</h2><p class="mt-3 text-base leading-7 text-[#58718a]">একটি প্রশ্ন বেছে নিন, মূল বিষয়গুলো পড়ুন, তারপর প্রাসঙ্গিক destination, program বা guidance page-এ যান।</p></div>
                    <p class="shrink-0 rounded-xl bg-[#eef7ff] px-4 py-2.5 text-sm font-bold text-[#0757a6]">{{ $articles->count() }}টি গাইড পাওয়া গেছে</p>
                </div>

                <form method="GET" action="{{ route('bd-guides.index') }}" class="mt-7 grid gap-3 rounded-2xl border border-[#dce8f1] bg-white p-4 shadow-sm sm:grid-cols-[1fr_13rem_auto] sm:items-end">
                    <div><label for="guide-search" class="text-sm font-bold">প্রশ্ন বা বিষয় দিয়ে খুঁজুন</label><input id="guide-search" type="search" name="q" value="{{ $search }}" placeholder="যেমন: study gap, HSC, budget" class="mt-1.5 w-full rounded-xl border-[#cfe0f3] text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"></div>
                    <div><label for="guide-category" class="text-sm font-bold">বিষয়ের ধরন</label><select id="guide-category" name="category" class="mt-1.5 w-full rounded-xl border-[#cfe0f3] bg-white text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"><option value="">সব বিষয়</option>@foreach($categories as $key => $label)<option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>@endforeach</select></div>
                    <div class="flex gap-2"><button type="submit" class="rounded-xl bg-[#0757a6] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#102d48]">খুঁজুন</button><a href="{{ route('bd-guides.index') }}" class="rounded-xl border border-[#cfe0f3] px-4 py-2.5 text-sm font-bold text-[#365d7e]">Reset</a></div>
                </form>

                <div class="mt-7 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @forelse($articles as $article)
                        <article class="group flex flex-col rounded-2xl border border-[#dce8f1] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-[#8ab9da] hover:shadow-lg sm:p-6">
                            <div class="flex items-center justify-between gap-3"><span class="rounded-full bg-[#eef7ff] px-3 py-1.5 text-xs font-bold text-[#0757a6]">{{ $categories[$article['category']] ?? 'Guide' }}</span><span class="text-xs font-semibold text-[#819087]">{{ $article['reading_time'] }} মিনিট পড়া</span></div>
                            <h3 class="mt-5 text-xl font-bold leading-8 text-[#142b4a]">{{ $article['title'] }}</h3>
                            <p class="mt-3 text-sm leading-6 text-[#58718a]">{{ $article['excerpt'] }}</p>
                            <div class="mt-5 rounded-xl bg-[#fff8ed] p-4"><p class="text-[11px] font-extrabold uppercase tracking-[.13em] text-[#a65e41]">সাধারণ প্রশ্ন</p><p class="mt-1.5 text-sm font-semibold leading-6 text-[#365d7e]">{{ $article['question'] }}</p></div>
                            <a href="{{ route('bd-guides.show', $article['slug']) }}" class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-extrabold text-[#0757a6] group-hover:text-[#d96a18]">গাইডটি পড়ুন <span aria-hidden="true">→</span></a>
                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-[#b9d1e6] bg-white p-10 text-center"><h3 class="text-lg font-bold">এই search-এ কোনো গাইড মেলেনি</h3><p class="mt-2 text-sm text-[#58718a]">অন্য শব্দ দিয়ে খুঁজুন অথবা সব গাইড দেখুন।</p><a href="{{ route('bd-guides.index') }}" class="mt-4 inline-flex rounded-xl bg-[#0757a6] px-4 py-2.5 text-sm font-bold text-white">সব গাইড দেখুন</a></div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="border-y border-[#dce8f1] bg-[#eef7ff] px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
            <div class="mx-auto flex max-w-7xl flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">পড়ার পর পরিকল্পনাটা এগিয়ে নিন</p><h2 class="mt-2 text-2xl font-semibold">আপনার profile অনুযায়ী option খুঁজুন</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[#58718a]">Destination compare করুন, listed programs দেখুন, অথবা family budget সাজিয়ে আমাদের team-এর সঙ্গে কথা বলুন।</p></div>
                <div class="flex shrink-0 flex-wrap gap-3"><a href="{{ route('study-guide') }}" class="rounded-xl border border-[#b9d1e6] bg-white px-4 py-3 text-sm font-bold text-[#0757a6]">Study guide</a><a href="{{ route('public.programs.index') }}" class="rounded-xl bg-[#102d48] px-4 py-3 text-sm font-bold text-white">Find programs</a><a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-3 text-sm font-bold text-[#142b4a]">Talk to our team</a></div>
            </div>
        </section>
    </main>
    <x-site-footer />
</body>
</html>
