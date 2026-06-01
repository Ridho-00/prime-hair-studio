@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#a5d0b9] text-start text-base font-medium text-white bg-[#1b4332]/20 focus:outline-none focus:text-[#e5e2e1] focus:bg-[#1b4332]/30 focus:border-[#a5d0b9] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#8b938d] hover:text-[#e5e2e1] hover:bg-[#1c1b1b] hover:border-[#2D2D2D] focus:outline-none focus:text-[#e5e2e1] focus:bg-[#1c1b1b] focus:border-[#2D2D2D] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
