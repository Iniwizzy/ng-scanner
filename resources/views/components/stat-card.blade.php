@props(['title', 'value', 'color'])

@php
    $borderColorClass = [
        'red' => 'border-t-red-500',
        'yellow' => 'border-t-yellow-500',
        'green' => 'border-t-green-500',
        'blue' => 'border-t-blue-500',
        'purple' => 'border-t-purple-500',
    ][$color] ?? 'border-t-gray-500';
@endphp

<div class="bg-white p-4 rounded-lg shadow-sm border-t-4 {{ $borderColorClass }}">
    <p class="text-sm text-gray-500">{{ $title }}</p>
    <p class="text-2xl font-bold text-gray-800">{{ $value }}</p>
</div>