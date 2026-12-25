<x-layout>
    <x-slot:heading>
            <h1>Create Job</h1>
    </x-slot:heading>

<div class="min-h-screen flex items-center justify-center bg-gray-50 p-6">
    <form method="POST" action="/jobs" class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        @csrf

        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Create a job!</h2>
            <p class="mt-1 text-sm text-gray-500">We just need some details.</p>
        </div>

        <!-- Job Title -->
        <div class="mb-4">
            <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                Title
            </label>
            <input
                type="text"
                id="title"
                name="title"
                placeholder="Shift Leader"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >
        </div>

        <!-- Salary -->
        <div class="mb-6">
            <label for="salary" class="mb-2 block text-sm font-medium text-gray-700">
                Salary
            </label>
            <input
                type="number"
                id="salary"
                name="salary"
                placeholder="50,000"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >
        </div>
        <div class="mb-4">
            <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                company
            </label>
            <input
                type="text"
                id="company"
                name="company"
                placeholder="Shift Leaders"
                required
                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >
        </div>
        <!-- Actions -->
        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
            <button
                type="button"
                class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                Save
            </button>
        </div>

        <div  class="flex items-center justify-center text-red-900 font-bold">
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{$error}}</li>
            @endforeach
        </ul>

        @endif
        </div>
    </form>

</div>
</x-layout>
