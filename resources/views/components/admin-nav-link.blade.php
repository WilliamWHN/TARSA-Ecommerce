@props(['active'])

@php
    $classes = ($active ?? false)
                ? 'flex items-center p-2 :acr text-base font-normal bg-gray-200 dark:bg-gray-900 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700'
                : 'flex items-center p-2 :acr text-base font-normal text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
