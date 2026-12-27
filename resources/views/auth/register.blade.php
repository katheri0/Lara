<x-layout>
    <x-slot:heading>
        <h1>register</h1>
    </x-slot:heading>

    <div class="min-h-screen flex items-center justify-center bg-gray-50 p-6">
        <form method="POST" action="/register"
            class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf

            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-900">register to Lara !</h2>
                <p class="mt-1 text-sm text-gray-500">We just need some details.</p>
            </div>

            <!-- Job Title -->
            <div class="mb-6">
                <x-form-label for="first_name">First name</x-form-label>
                <x-form-input id="first_name" name="first_name" required></x-form-input>
            </div>
            <!-- Salary -->

            <div class="mb-6">
                <x-form-label for="last_name">last name</x-form-label>
                <x-form-input id="last_name" name="last_name" required></x-form-input>
            </div>
            <div class="mb-4">
                <x-form-label for="email">email</x-form-label>
                <x-form-input id="email" type="email" name="email" required></x-form-input>
            </div>
            <div class="mb-4">
                <x-form-label for="password">password</x-form-label>
                <x-form-input id="password" type="password" name="password" required></x-form-input>

            </div>
            <div class="mb-4">
                <x-form-label for="password_confirmation">conform password</x-form-label>
                <x-form-input id="password_confirmation" type="password" name="password_confirmation"
                    required></x-form-input>

            </div>
            <!-- Actions -->
            <div class="flex justify-end gap-3 border-t border-gray-100 pt-4">
                <a href="/" type="a"
                    class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100">
                    Cancel
                </a>
                <x-form-btn>Register</x-form-btn>
            </div>
            <x-form-error></x-form-error>
        </form>

    </div>
</x-layout>
