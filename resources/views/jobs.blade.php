<x-layout>
    <x-slot:heading>
        <h1 class="text-3xl font-bold tracking-tight text-gray-100 sm:text-4xl">Contact page</h1>
    </x-slot:heading>
    <h1>jobs page content </h1>
  <div class="gap-4">
    @foreach ($jobs as $job)
        <a href="/jobs/{{$job['id']}}" class="block px-4 px-6 border border-gray-600 rounded-lg hover:bg-gray-200 hover:border-gray-500 transition-colors duration-300">
            <div class="font-bold text-blue-500">{{$job->employer->name}}</div>
            <span class="text-gray-400">Company: {{$job['company']}}</span>
            <br>
            <span class="text-gray-400">Location: {{$job['location']}}</span>
            <br>
            <span class="text-gray-400">Tags:
            <span class="inline-block bg-gray-600 text-gray-200 px-2 py-1 rounded-full text-xs font-semibold mr-2">{{$job->tags->pluck('name')->implode(', ')}}</span>
            </span>
            <br>
        <strong> {{$job['title']}}</strong>, pays: {{$job['salary']}}
        </a>
    @endforeach
    </div>
</x-layout>
