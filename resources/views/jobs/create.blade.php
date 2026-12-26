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
        <x-form-label>Title</x-form-label>
        <x-form-input
            id="title"
            name="title"
            placeholder="Shift Leader"
            required
        ></x-form-input>

        <!-- Salary -->
        <div class="mb-6">
            <x-form-label for="salary">Salary</x-form-label>
            <x-form-input
            id="salary"
            name="salary"
            placeholder="50,000"
            type="number"
            required
            ></x-form-input>
        </div>
        <div class="mb-4">
            <x-form-label for="company">Company</x-form-label>
            <x-form-input
            id="company"
            name="company"
            placeholder="Shift Leaders Inc."
            required
            ></x-form-input>

        </div>
        <!-- Actions -->
        <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
            <button
                type="button"
                class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100"
            >
                Cancel
            </button>
            <x-form-btn>Save</x-form-btn>
        </div>
        <x-form-error ></x-form-error>
    </form>

</div>
</x-layout>
