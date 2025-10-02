@props(['route'])

@php
    // Handle both specific routes and route patterns
    if (str_contains($route, 'students')) {
        $active = request()->routeIs('students.*');
    } elseif (str_contains($route, 'guardians')) {
        $active = request()->routeIs('guardians.*');
    } else {
        $active = request()->routeIs($route);
    }
@endphp

<a href="{{ route($route) }}" 
   class="rounded-md px-3 py-2 text-sm font-medium {{ $active ? 'bg-indigo-100 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
    {{ $slot }}
</a>