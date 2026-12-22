@props([
    'review' => null,
    'sourceUrl' => null,
    'reviewedAt' => null,
    'compact' => false,
    'linkable' => true,
    'label' => 'Information source',
])

@php
    $source = $review?->source_url ?: $sourceUrl;
    $date = $review?->reviewed_at ?: $reviewedAt;
    $hasSecureSource = is_string($source) && str_starts_with(strtolower($source), 'https://') && filter_var($source, FILTER_VALIDATE_URL);
    $formattedDate = $date ? \Illuminate\Support\Carbon::parse($date)->format('F j, Y') : null;
@endphp

<div {{ $attributes->merge(['class' => $compact ? 'text-xs leading-5 text-[#71879b]' : 'rounded-xl border border-[#dce8f1] bg-[#f7fbff] p-4 text-sm leading-6 text-[#526b7e]']) }}>
    @if ($hasSecureSource)
        <span>{{ $label }}:</span>
        @if ($linkable)
            <a href="{{ $source }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#0757a6] underline decoration-[#a7c8e4] underline-offset-2 hover:text-[#102d48]">Open source <span aria-hidden="true">↗</span></a>
        @else
            <span class="font-semibold" title="{{ $source }}">{{ parse_url($source, PHP_URL_HOST) }}</span>
        @endif
    @else
        <span class="font-semibold">Source not recorded.</span>
        @unless ($compact)<span>Confirm current details with the institution or relevant official authority.</span>@endunless
    @endif

    @if ($formattedDate)
        <span @class(['ml-1' => $hasSecureSource, 'block' => ! $compact])>Last reviewed {{ $formattedDate }}.</span>
    @else
        <span @class(['ml-1' => $hasSecureSource, 'block' => ! $compact])>Review date not recorded.</span>
    @endif
</div>
