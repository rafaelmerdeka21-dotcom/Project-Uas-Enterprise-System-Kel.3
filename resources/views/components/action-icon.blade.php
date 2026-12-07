@props(['name'])

<svg {{ $attributes->merge(['class' => 'h-4 w-4 shrink-0']) }}
     fill="none"
     stroke="currentColor"
     viewBox="0 0 24 24"
     aria-hidden="true"
     focusable="false">
    @switch($name)
        @case('add')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m7-7H5"/>
            @break
        @case('edit')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.651-1.651a2.1 2.1 0 013 3L9.1 18.249a4 4 0 01-1.684 1.006l-3.1.93.93-3.1a4 4 0 011.006-1.684L16.862 4.487zM15 6l3 3"/>
            @break
        @case('delete')
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18m-2 0-.867 12.142A2 2 0 0116.138 20H7.862a2 2 0 01-1.995-1.858L5 6m4 0V4a1 1 0 011-1h4a1 1 0 011 1v2m-6 4v6m4-6v6"/>
            @break
        @default
            @php
                throw new \InvalidArgumentException("Unsupported action icon [{$name}].");
            @endphp
    @endswitch
</svg>