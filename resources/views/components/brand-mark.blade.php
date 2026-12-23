@props(['size' => 'h-10 w-10', 'imageClass' => 'object-contain', 'wrapperClass' => 'rounded-2xl bg-white ring-1 ring-black/5', 'markOnly' => false])

@php($logoAsset = $markOnly ? 'images/exfreelance-logo-mark.webp' : 'images/exfreelance-logo-transparent.webp')

<span {{ $attributes->merge(['class' => "flex {$size} shrink-0 items-center justify-center overflow-hidden {$wrapperClass}"]) }}>
    <img src="{{ asset($logoAsset) }}" alt="{{ config('app.name', 'EXFREELANCE') }} logo" class="h-full w-full {{ $imageClass }}">
</span>
