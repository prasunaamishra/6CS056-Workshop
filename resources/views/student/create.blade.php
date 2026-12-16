<x-layouts.app title="Create Student">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Student</h1>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-4">
            @csrf

            <x-form-input name="name" label="Full Name" required />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input name="email" label="Email Address" type="email" required />
                <x-form-input name="phone" label="Phone Number" required />
            </div>

            <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

            <x-form-textarea name="address" label="Address" rows="3" />

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Save Student
                </button>
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>