@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#a5d0b9] text-sm font-medium leading-5 text-white focus:outline-none focus:border-[#a5d0b9] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#8b938d] hover:text-[#e5e2e1] hover:border-[#2D2D2D] focus:outline-none focus:text-[#e5e2e1] focus:border-[#2D2D2D] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
