@props(['active'])

<a {{ $attributes }}
    aria-current="{{ $active ? 'page' : 'false' }}" class="{{ $active ? 'bg-gray-900 text-white' : 'text-grat-300 hover-700 hover:text-white rounded-md px-3 py-2 text-sm font-medium' }}"> {{ $slot }}</a>