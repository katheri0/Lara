<x-layout>
    <x-slot:heading>
        <h1 class="text-3xl font-bold tracking-tight text-gray-100 sm:text-4xl">Contact page</h1>
    </x-slot:heading>
    <div class="gap-4 px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-900">{{$job['title']}}</h2>
    <p class="text-gray-400">
        this job pays : {{$job['salary']}} per year
        company : {{$job['company']}}
     </p>
</div>
</x-layout>
