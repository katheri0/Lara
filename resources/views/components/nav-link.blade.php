@props(['active' => false])

<a class="rounded-full px-4 py-2 text-sm font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-300 {{ $active ? 'bg-violet-500 text-white shadow-md shadow-violet-950/30 hover:bg-violet-400' : 'text-indigo-100/80 hover:bg-white/10 hover:text-white' }}" {{$attributes}} >
    {{$slot}}</a>

