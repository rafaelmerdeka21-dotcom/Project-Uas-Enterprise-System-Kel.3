@props([
    'label',
    'value',
    'detail',
    'icon' => 'chart',
    'tone' => 'blue',
])

@php
    $tones = [
        'blue' => 'bg-blue-100 text-blue-800',
        'orange' => 'bg-orange-100 text-orange-900',
        'soft-blue' => 'bg-ems-sage text-ems-forest',
        'warning' => 'bg-amber-100 text-amber-900',
    ];

    if (!array_key_exists($tone, $tones)) {
        throw new \InvalidArgumentException("Unsupported dashboard stat tone [{$tone}].");
    }
@endphp

<article {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-4 sm:p-5']) }}>
    <div class="flex min-w-0 items-start gap-3">
        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $tones[$tone] }}" aria-hidden="true">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                @switch($icon)
                    @case('cart')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4h2l2.4 11.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6m4 13a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
                        @break
                    @case('box')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 9 4.5v9L12 21l-9-4.5v-9L12 3zm0 9 9-4.5M12 12 3 7.5m9 4.5v9"/>
                        @break
                    @case('receipt')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zm3 5h6m-6 4h6m-6 4h3"/>
                        @break
                    @case('users')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87m-1-12a4 4 0 010 7.75"/>
                        @break
                    @case('alert')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v4m0 4h.01M10.3 4.3 2.7 17.5A1.7 1.7 0 004.2 20h15.6a1.7 1.7 0 001.5-2.5L13.7 4.3a1.9 1.9 0 00-3.4 0z"/>
                        @break
                    @case('chart')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6"/>
                        @break
                    @default
                        @php
                            throw new \InvalidArgumentException("Unsupported dashboard stat icon [{$icon}].");
                        @endphp
                @endswitch
            </svg>
        </span>
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-600">{{ $label }}</p>
            <p class="mt-1 break-words text-xl font-bold tracking-tight text-ems-ink sm:text-2xl">{{ $value }}</p>
            <p class="mt-1 text-xs leading-5 text-slate-500">{{ $detail }}</p>
        </div>
    </div>
</article>
