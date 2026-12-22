@php
    $v = fn($key, $default = '') => old($key, $country?->{$key} ?? $default);
@endphp

@if ($errors->any())
    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
        <div class="font-semibold mb-1">Please fix the errors:</div>
        <ul class="list-disc pl-5 text-sm">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-medium">Name <span class="text-rose-500">*</span></label>
        <input name="name" value="{{ $v('name') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
            placeholder="United States" />
    </div>

    <div>
        <label class="text-sm font-medium">Slug <span class="text-rose-500">*</span></label>
        <input name="slug" value="{{ $v('slug') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
            placeholder="united-states" />
        <div class="text-xs text-slate-500 mt-1">Unique slug required</div>
    </div>

    <div>
        <label class="text-sm font-medium">ISO2</label>
        <input name="iso2" value="{{ $v('iso2') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
            placeholder="US" />
    </div>

    <div>
        <label class="text-sm font-medium">ISO3</label>
        <input name="iso3" value="{{ $v('iso3') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
            placeholder="USA" />
    </div>

    <div>
        <label class="text-sm font-medium">Currency</label>
        <input name="currency" value="{{ $v('currency') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
            placeholder="USD" />
    </div>

    <div>
        <label class="text-sm font-medium">Phone Code</label>
        <input name="phone_code" value="{{ $v('phone_code') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
            placeholder="+1" />
    </div>

    <div>
        <label class="text-sm font-medium">Sort Order</label>
        <input type="number" name="sort_order" value="{{ $v('sort_order', 0) }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200" />
    </div>

    <div class="flex items-end gap-2">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300"
                @checked((bool) old('is_active', $country?->is_active ?? true))>
            <span class="text-sm font-medium">Active</span>
        </label>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-medium">Flag Image</label>
        <input type="file" name="flag" class="mt-1 block w-full text-sm" />
        <div class="text-xs text-slate-500 mt-1">jpg/png/webp (max 2MB)</div>
    </div>

    <div class="flex items-center gap-3 md:justify-end">
        @if ($country?->flag_path)
            <img class="h-14 w-14 rounded-2xl object-cover border border-slate-200"
                src="{{ asset('storage/' . $country->flag_path) }}" alt="">
            <div class="text-xs text-slate-500 break-all">{{ $country->flag_path }}</div>
        @else
            <div class="text-xs text-slate-500">No flag uploaded yet.</div>
        @endif
    </div>
</div>

<div>
    <label class="text-sm font-medium">Description</label>
    <textarea name="description" rows="4"
        class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200"
        placeholder="Short description...">{{ $v('description') }}</textarea>
</div>

@php
    $countryGuideDefaults = array_replace(
        config('study_destinations.defaults.guide_content', []),
        $country ? config('study_destinations.' . $country->slug . '.guide_content', []) : []
    );
    $guideContent = old('study_guide_content', array_replace($countryGuideDefaults, $country?->study_guide_content ?? []));
    $guideValue = fn ($key) => is_array($guideContent) ? ($guideContent[$key] ?? '') : '';
    $guideFields = [
        'overview' => ['Destination overview', 'A clear introduction for Bangladeshi students.'],
        'study_options' => ['Study options and popular courses', 'Explain study levels, pathways and subjects students commonly consider.'],
        'eligibility' => ['Admission eligibility and documents', 'List academic requirements and documents. Note that requirements vary by institution and program.'],
        'english_requirements' => ['English language requirements', 'Add accepted tests and current score ranges only after verifying institution rules.'],
        'costs' => ['Tuition and living costs', 'Show currency, time period, typical ranges and what is included. Mark estimates clearly.'],
        'scholarships' => ['Scholarships and funding', 'Add named opportunities, eligibility, award, intake and deadline where verified.'],
        'visa' => ['Student visa overview', 'Summarise the process and documents, then link to the official immigration source below.'],
        'student_work' => ['Work during study', 'Explain current work conditions and link to an official source.'],
        'post_study' => ['Options after graduation', 'Describe current graduate routes or explain where students can verify eligibility.'],
        'intake_timeline' => ['Intakes and application timeline', 'List intake months and practical milestones. Use dates only when confirmed.'],
    ];
@endphp

<section class="space-y-4 rounded-2xl border border-emerald-200 bg-emerald-50/60 p-5" aria-labelledby="country-guide-fields">
    <div>
        <h2 id="country-guide-fields" class="text-lg font-semibold text-slate-900">Destination guide content</h2>
        <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-600">These fields build the public “Study in [country]” guide. Add verified, Bangladesh-specific information. Leave a field empty until its details are checked; empty sections will show a short, useful prompt instead of unsupported claims.</p>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($guideFields as $key => [$label, $help])
            <div>
                <label for="guide-{{ $key }}" class="text-sm font-medium text-slate-800">{{ $label }}</label>
                <p class="mt-1 text-xs leading-5 text-slate-500">{{ $help }}</p>
                <textarea id="guide-{{ $key }}" name="study_guide_content[{{ $key }}]" rows="5" maxlength="8000"
                    class="mt-2 w-full rounded-xl border-slate-200 text-sm leading-6 focus:border-emerald-500 focus:ring-emerald-500">{{ $guideValue($key) }}</textarea>
            </div>
        @endforeach
    </div>

    <div class="grid gap-4 md:grid-cols-2">
        <div>
            <label for="guide-faqs" class="text-sm font-medium text-slate-800">Frequently asked questions</label>
            <p class="mt-1 text-xs leading-5 text-slate-500">One FAQ per line, using <code>Question | Answer</code>. Example: “When should I apply? | Start checking deadlines 8–12 months ahead; confirm the university deadline.”</p>
            <textarea id="guide-faqs" name="study_guide_content[faqs]" rows="8" maxlength="20000"
                class="mt-2 w-full rounded-xl border-slate-200 text-sm leading-6 focus:border-emerald-500 focus:ring-emerald-500">{{ $guideValue('faqs') }}</textarea>
        </div>
        <div class="space-y-4">
            <div>
                <label for="guide-sources" class="text-sm font-medium text-slate-800">Official sources</label>
                <p class="mt-1 text-xs leading-5 text-slate-500">One source per line, using <code>Source name | https://...</code>. Only secure HTTPS links are displayed.</p>
                <textarea id="guide-sources" name="study_guide_content[official_sources]" rows="5" maxlength="10000"
                    class="mt-2 w-full rounded-xl border-slate-200 text-sm leading-6 focus:border-emerald-500 focus:ring-emerald-500">{{ $guideValue('official_sources') }}</textarea>
            </div>
            <div>
                <label for="guide-reviewed" class="text-sm font-medium text-slate-800">Last verified date</label>
                <input id="guide-reviewed" type="date" name="study_guide_content[last_reviewed]" value="{{ $guideValue('last_reviewed') }}"
                    class="mt-2 w-full rounded-xl border-slate-200 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <p class="mt-1 text-xs leading-5 text-slate-500">Shown on the public guide so visitors can tell when details were last checked.</p>
            </div>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-medium">Meta Title</label>
        <input name="meta_title" value="{{ $v('meta_title') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200" />
    </div>

    <div>
        <label class="text-sm font-medium">Meta Description</label>
        <input name="meta_description" value="{{ $v('meta_description') }}"
            class="mt-1 w-full rounded-xl border-slate-200 focus:border-slate-400 focus:ring-slate-200" />
    </div>
</div>
