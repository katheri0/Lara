<x-layout>
    <x-slot:heading>
    </x-slot:heading>
    <div class="py-6 px-6 bg-gray-200 font-semibold sm:flex sm:justify-between">
            <h1 class="text-3xl just  px-6" >Create a Job</h1>
            <x-btn href="/jobs/create ">Create job</x-btn>
    </div>
  <div class="gap-4 px-4 py-8 ">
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
    <div>
        {{$jobs->links()}}
    </div>
    </div>
</x-layout>
