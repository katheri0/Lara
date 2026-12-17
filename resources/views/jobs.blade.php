<x-layout>
    <x-slot:heading>
        <h1 class="text-3xl font-bold tracking-tight text-gray-100 sm:text-4xl">Contact page</h1>
    </x-slot:heading>
    <h1>jobs page content </h1>
  <ul>
    @foreach ($jobs as $job)
    <li>
        <a href="/jobs/{{$job['id']}}">
        <strong> {{$job['title']}}</strong>, pays: {{$job['salary']}}
        </a>
    </li>
    @endforeach
    </ul>
</x-layout>
