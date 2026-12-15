@props(['active' => false, 'href'])

<a class="{{ $active ? 'text-blue-300 underline' : 'text-gray-200 hover:underline' }}" href="{{ $href }}">{{ $slot }}</a>