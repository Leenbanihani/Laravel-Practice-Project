@props(['active' => false, 'href'])

<a class="{{ $active ? 'text-blue-500' : 'text-gray-500' }}" href="{{ $href }}">{{ $slot }}</a>