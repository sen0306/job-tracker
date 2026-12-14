@props(['status'])

@php
    $classes = match ($status) {
        'Applied'   => 'bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300',
        'Interview' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-300',
        'Offer'     => 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-300',
        'Rejected'  => 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300',
        default     => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300',
    };
@endphp

<span {{ $attributes->merge(['class' => "text-sm px-3 py-1 rounded-full font-medium $classes"]) }}>
    {{ $status }}
</span>