@php($isEditing = (bool) $resource)
@php($defaultSteps = array_fill(0, 4, ['title' => '', 'caption' => '', 'detail' => '']))
@php($stepValues = old('steps', $resource?->steps ?? $defaultSteps))

<section x-data="{ kind: @js(old('kind', $resource?->kind ?? 'infographic')), hasExistingImage: @js((bool) $resource?->image_path) }" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
    @if (session('error'))<div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-900">{{ session('error') }}</div>@endif
    <div><h2 class="text-lg font-extrabold text-slate-950">Resource details</h2><p class="mt-1 text-sm leading-6 text-slate-600">Infographic files are uploaded to the site. Short videos are embedded from YouTube or Vimeo.</p></div>

    <div class="grid gap-4 sm:grid-cols-2">
        <label class="text-sm font-bold text-slate-700">Guide topic
            <select name="topic" required class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">@foreach ($topics as $key => $label)<option value="{{ $key }}" @selected(old('topic', $resource?->topic) === $key)>{{ $label }}</option>@endforeach</select>
            @error('topic')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
        <label class="text-sm font-bold text-slate-700">Media type
            @if ($resource?->kind === 'animation')
                <input type="hidden" name="kind" value="animation"><div class="mt-1.5 rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-sm text-slate-700">Animated explainer <span class="ml-1 text-xs text-slate-500">(edit its four scenes below)</span></div>
            @else
                <select name="kind" x-model="kind" required class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">@foreach (\App\Models\StudyResource::KINDS as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select>
            @endif
            @error('kind')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
    </div>

    <label class="block text-sm font-bold text-slate-700">Title
        <input type="text" name="title" maxlength="255" value="{{ old('title', $resource?->title) }}" required class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
        @error('title')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
    </label>

    <label class="block text-sm font-bold text-slate-700">Caption or video description
        <textarea name="caption" rows="3" maxlength="2000" required class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">{{ old('caption', $resource?->caption) }}</textarea>
        <span class="mt-1 block text-xs font-normal text-slate-500">Write meaningful image alt text or the video caption students should read.</span>
        @error('caption')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
    </label>

    <div x-show="kind === 'infographic'" x-cloak>
        <label class="block text-sm font-bold text-slate-700">Infographic image <span class="font-normal text-slate-500">(PNG, JPG or WebP; max 10 MB)</span>
            <input type="file" name="image" accept="image/png,image/jpeg,image/webp" :required="kind === 'infographic' && !hasExistingImage" :disabled="kind !== 'infographic'" class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white text-sm file:mr-4 file:border-0 file:bg-slate-100 file:px-4 file:py-2.5 file:font-bold file:text-slate-700">
            @error('image')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
        @if ($resource?->image_path)<img src="{{ asset('storage/' . ltrim($resource->image_path, '/')) }}" alt="Current infographic: {{ $resource->title }}" class="mt-3 max-h-64 rounded-xl border border-slate-200 object-contain">@endif
    </div>

    <div x-show="kind === 'video'" x-cloak>
        <label class="block text-sm font-bold text-slate-700">YouTube or Vimeo URL
            <input type="url" name="video_url" value="{{ old('video_url', $resource?->video_url) }}" placeholder="https://youtu.be/..." :required="kind === 'video'" :disabled="kind !== 'video'" class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            <span class="mt-1 block text-xs font-normal text-slate-500">Video is embedded from its public or unlisted YouTube/Vimeo page; video files are not uploaded to this server.</span>
            @error('video_url')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
        @if ($resource?->videoEmbedUrl())<div class="mt-3 aspect-video max-w-2xl overflow-hidden rounded-xl bg-slate-950"><iframe src="{{ $resource->videoEmbedUrl() }}" title="Preview: {{ $resource->title }}" class="h-full w-full" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>@endif
    </div>

    <div x-show="kind === 'animation'" x-cloak class="space-y-4 rounded-2xl border border-blue-100 bg-blue-50/50 p-4 sm:p-5">
        <div><h3 class="font-extrabold text-slate-900">Four animated scenes</h3><p class="mt-1 text-xs leading-5 text-slate-600">These titles and captions power the existing animated explainer on the selected guide.</p></div>
        @foreach (range(0, 3) as $stepIndex)
            <fieldset class="grid gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
                <legend class="px-1 text-xs font-extrabold uppercase tracking-wide text-blue-800">Scene {{ $stepIndex + 1 }}</legend>
                <label class="text-xs font-bold text-slate-700">Scene title
                    <input type="text" name="steps[{{ $stepIndex }}][title]" value="{{ $stepValues[$stepIndex]['title'] ?? '' }}" maxlength="100" :required="kind === 'animation'" :disabled="kind !== 'animation'" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    @error('steps.' . $stepIndex . '.title')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
                </label>
                <label class="text-xs font-bold text-slate-700">Visible caption
                    <input type="text" name="steps[{{ $stepIndex }}][caption]" value="{{ $stepValues[$stepIndex]['caption'] ?? '' }}" maxlength="255" :required="kind === 'animation'" :disabled="kind !== 'animation'" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">
                    @error('steps.' . $stepIndex . '.caption')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
                </label>
                <label class="text-xs font-bold text-slate-700">Full text shown in “Read all captions”
                    <textarea name="steps[{{ $stepIndex }}][detail]" rows="2" maxlength="500" :required="kind === 'animation'" :disabled="kind !== 'animation'" class="mt-1 block w-full rounded-lg border-slate-300 text-sm">{{ $stepValues[$stepIndex]['detail'] ?? '' }}</textarea>
                    @error('steps.' . $stepIndex . '.detail')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
                </label>
            </fieldset>
        @endforeach
        @error('steps')<p class="text-xs font-semibold text-rose-700">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
        <label class="text-sm font-bold text-slate-700">CTA button label
            <input type="text" name="cta_label" maxlength="80" value="{{ old('cta_label', $resource?->cta_label) }}" placeholder="Explore scholarships" class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            @error('cta_label')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
        <label class="text-sm font-bold text-slate-700">CTA destination
            <input type="text" name="cta_url" maxlength="2048" value="{{ old('cta_url', $resource?->cta_url) }}" placeholder="/scholarships or https://..." class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            <span class="mt-1 block text-xs font-normal text-slate-500">Use a site path, section fragment or HTTPS link.</span>
            @error('cta_url')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
    </div>

    <div class="grid gap-4 border-t border-slate-100 pt-5 sm:grid-cols-2">
        <label class="text-sm font-bold text-slate-700">Display order
            <input type="number" name="sort_order" min="0" step="1" value="{{ old('sort_order', $resource?->sort_order ?? 0) }}" class="mt-1.5 block w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
            @error('sort_order')<span class="mt-1 block text-xs font-semibold text-rose-700">{{ $message }}</span>@enderror
        </label>
        <div class="sm:pt-7"><input type="hidden" name="is_active" value="0"><label class="flex min-h-[42px] items-center gap-3 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $resource?->is_active ?? true)) class="rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">Publish on the selected guide</label></div>
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">
        <a href="{{ route('study_resources.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100">Cancel</a>
        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-700">{{ $isEditing ? 'Save changes' : 'Add to guide' }}</button>
    </div>
</section>
