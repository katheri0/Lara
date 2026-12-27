<x-layout>
    <x-slot:heading>
    </x-slot:heading>
    <div class="gap-4 px-4 py-6">
    <h2 class="text-2xl font-bold text-gray-900">{{$job->title}}</h2>
    <p class="text-gray-400">
        this job pays : {{$job->salary}} per year
        company : {{$job->company}}
     </p>

     @can('edit',$job)
     <p class="mt-6">
        <x-btn href="/jobs/{{$job->id}}/edit">
            Edit
        </x-btn>
     </p>
    @endcan
</div>
</x-layout>
