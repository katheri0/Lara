<x-layout>
    <x-slot:heading>
        <h1 class="text-3xl font-bold tracking-tight text-gray-100 sm:text-4xl">Contact page</h1>
    </x-slot:heading>
    <h1>job</h1>
    <h2>{{$job['title']}}</h2>
    <p>
        this job pays : {{$job['salary']}} per year
        company : {{$job['company']}}
     </p>
</x-layout>
