<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ Str::limit(strip_tags($event->summary), 155) }}">
    <title>{{ $event->title }} — {{ config('app.name', 'EXFREELANCE') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body id="top" class="brand-theme bg-[#fffaf5] font-sans text-[#142b4a] antialiased">
    <header class="border-b border-[#dce8f1] bg-white/95">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name', 'EXFREELANCE') }} home"><x-brand-mark size="h-12 w-48" wrapper-class="rounded-lg ring-0 bg-transparent" /></a>
            <nav class="flex items-center gap-3 text-sm font-semibold text-[#365d7e] sm:gap-5" aria-label="Main navigation"><a href="{{ route('events.index') }}" class="hover:text-[#0757a6]">Events &amp; community</a><a href="{{ route('study-guide') }}" class="hidden hover:text-[#0757a6] sm:inline">Study guide</a><a href="{{ route('contact') }}" class="rounded-xl bg-[#ef8b22] px-4 py-2.5 text-[#142b4a] transition hover:bg-[#ffa54e]">Talk to our team</a></nav>
        </div>
    </header>

    <main>
        <section class="bg-[#102d48] text-white">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
                <nav class="text-sm text-white/65" aria-label="Breadcrumb"><a href="{{ route('home') }}" class="hover:text-white">Home</a><span class="mx-2">/</span><a href="{{ route('events.index') }}" class="hover:text-white">Events &amp; community</a><span class="mx-2">/</span><span>{{ $event->title }}</span></nav>
                <div class="mt-7 grid gap-8 lg:grid-cols-[1fr_20rem] lg:items-end">
                    <div><span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold text-[#ffcf91]">{{ $event->event_type_label }}</span><h1 class="mt-4 max-w-4xl text-3xl font-semibold tracking-tight sm:text-5xl">{{ $event->title }}</h1><p class="mt-4 max-w-3xl text-base leading-7 text-white/75">{{ $event->summary }}</p></div>
                    <dl class="grid grid-cols-2 gap-3 rounded-2xl border border-white/10 bg-white/[.06] p-4 text-sm">
                        <div><dt class="text-xs font-semibold text-white/50">Date</dt><dd class="mt-1 font-bold">{{ $event->starts_at->timezone('Asia/Dhaka')->format('D, d M Y') }}</dd></div>
                        <div><dt class="text-xs font-semibold text-white/50">Time · Bangladesh</dt><dd class="mt-1 font-bold">{{ $event->starts_at->timezone('Asia/Dhaka')->format('g:i A') }}@if ($event->ends_at)–{{ $event->ends_at->timezone('Asia/Dhaka')->format('g:i A') }}@endif</dd></div>
                        <div class="col-span-2 border-t border-white/10 pt-3"><dt class="text-xs font-semibold text-white/50">Location or format</dt><dd class="mt-1 font-bold">{{ $event->venue ?: 'Details will be shared after registration' }}</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_21rem] lg:px-8 lg:py-14">
            <div>
                @if ($event->image_path)<img src="{{ asset('storage/' . ltrim($event->image_path, '/')) }}" alt="" class="mb-7 max-h-[28rem] w-full rounded-3xl object-cover">@endif
                <article class="rounded-3xl border border-[#dce8f1] bg-white p-5 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">About this event</p>
                    <h2 class="mt-2 text-2xl font-bold">What to expect</h2>
                    @if ($event->description)<div class="mt-4 whitespace-pre-line text-sm leading-7 text-[#58718a]">{{ $event->description }}</div>@else<p class="mt-4 text-sm leading-7 text-[#58718a]">{{ $event->summary }}</p>@endif
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-[#eef7ff] p-4"><p class="text-xs font-bold uppercase tracking-wide text-[#0757a6]">Who it may help</p><p class="mt-2 text-sm leading-6 text-[#365d7e]">Students and families comparing study options or preparing their next application steps.</p></div>
                        <div class="rounded-2xl bg-[#fff3e8] p-4"><p class="text-xs font-bold uppercase tracking-wide text-[#b45d18]">Before you join</p><p class="mt-2 text-sm leading-6 text-[#6b594c]">Bring your questions and note the course, destination or budget details you want to discuss.</p></div>
                    </div>
                </article>

                @if ($event->starts_at->isPast() && ($event->recap_url || $event->recording_url))
                    <section class="mt-6 rounded-3xl border border-[#dce8f1] bg-[#eef7ff] p-5 sm:p-7" aria-labelledby="event-replay-heading">
                        <p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Catch up</p><h2 id="event-replay-heading" class="mt-2 text-2xl font-bold">Event recap &amp; recording</h2>
                        <div class="mt-5 flex flex-wrap gap-3">@if ($event->recap_url)<a href="{{ $event->recap_url }}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-[#0757a6] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#102d48]">Read the recap ↗</a>@endif @if ($event->recording_url)<a href="{{ $event->recording_url }}" target="_blank" rel="noopener noreferrer" class="rounded-xl border border-[#cfe0f3] bg-white px-4 py-3 text-sm font-bold text-[#0757a6] transition hover:bg-white/70">Watch the recording ↗</a>@endif</div>
                    </section>
                @endif

                @if ($relatedEvents->isNotEmpty())
                    <section class="mt-8" aria-labelledby="related-events-heading"><p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Keep learning</p><h2 id="related-events-heading" class="mt-2 text-2xl font-bold">More upcoming events</h2><div class="mt-4 grid gap-3 sm:grid-cols-2">@foreach ($relatedEvents as $related)<a href="{{ route('events.show', $related->slug) }}" class="rounded-2xl border border-[#dce8f1] bg-white p-4 transition hover:border-[#9fc2e0] hover:shadow-md"><span class="text-xs font-bold text-[#0757a6]">{{ $related->starts_at->timezone('Asia/Dhaka')->format('d M Y · g:i A') }} Bangladesh time</span><strong class="mt-2 block">{{ $related->title }}</strong><span class="mt-3 inline-flex text-xs font-bold text-[#0757a6]">View details →</span></a>@endforeach</div></section>
                @endif
            </div>

            <aside id="event-registration" class="scroll-mt-24 self-start rounded-3xl border border-[#dce8f1] bg-white p-5 shadow-xl shadow-[#142b4a]/[.06] lg:sticky lg:top-6 sm:p-6">
                <p class="text-xs font-bold uppercase tracking-[.16em] text-[#0757a6]">Save your place</p>
                <h2 class="mt-2 text-xl font-bold">Event registration</h2>
                <p class="mt-2 text-sm leading-6 text-[#71879b]">{{ $event->registrationCount() }} registered@if ($event->capacity) · {{ max(0, $event->capacity - $event->registrationCount()) }} places left @endif</p>

                @if (session('success'))<div role="status" class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-5 text-emerald-800">{{ session('success') }}</div>@endif
                @if (session('registration_closed'))<div role="alert" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-5 text-amber-800">{{ session('registration_closed') }}</div>@endif
                @if ($errors->any())<div role="alert" class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><p class="font-semibold">Please check the form:</p><ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

                @if ($event->registrationIsOpen())
                    <form method="POST" action="{{ route('events.register', $event->slug) }}" class="mt-5 space-y-4">
                        @csrf
                        <div><label for="registration-name" class="text-sm font-semibold text-[#365d7e]">Full name</label><input id="registration-name" name="name" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" required maxlength="255" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"></div>
                        <div><label for="registration-email" class="text-sm font-semibold text-[#365d7e]">Email</label><input id="registration-email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" required maxlength="255" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"></div>
                        <div><label for="registration-phone" class="text-sm font-semibold text-[#365d7e]">Phone <span class="font-normal text-[#71879b]">(optional)</span></label><input id="registration-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] text-sm focus:border-[#0757a6] focus:ring-[#0757a6]"></div>
                        <div><label for="registration-message" class="text-sm font-semibold text-[#365d7e]">Question for the team <span class="font-normal text-[#71879b]">(optional)</span></label><textarea id="registration-message" name="message" rows="3" maxlength="1000" class="mt-1.5 block w-full rounded-xl border-[#c9dce8] text-sm focus:border-[#0757a6] focus:ring-[#0757a6]">{{ old('message') }}</textarea></div>
                        <label class="flex items-start gap-2.5 text-xs leading-5 text-[#58718a]"><input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 rounded border-[#a9c8dc] text-[#0757a6] focus:ring-[#0aa9cf]"><span>I agree that the team may use these details to manage my registration and share information about this event.</span></label>
                        <button type="submit" class="w-full rounded-xl bg-[#0757a6] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#102d48] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0aa9cf] focus-visible:ring-offset-2">Register for this event</button>
                    </form>
                @else
                    <div class="mt-5 rounded-2xl bg-[#f4f8fb] p-4"><p class="text-sm font-bold text-[#142b4a]">Registration is closed</p><p class="mt-1 text-xs leading-5 text-[#71879b]">This event has started, reached its registration deadline or filled its available places. Browse another event or contact our team for guidance.</p><a href="{{ route('events.index') }}" class="mt-4 inline-flex text-sm font-bold text-[#0757a6]">Browse events →</a></div>
                @endif
                <p class="mt-4 text-[11px] leading-5 text-[#8297aa]">Your registration details are visible to the event team for coordination. Do not include passport, financial or other sensitive documents here.</p>
            </aside>
        </section>
    </main>
    <x-site-footer />
</body>
</html>
