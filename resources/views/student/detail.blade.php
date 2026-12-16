<x-layouts.app title="Student Details">
    <div class="w-full max-w-2xl mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('students.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Back
                </a>
                <a
                    href="{{ route('students.edit', $student) }}"
                    class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 transition"
                >
                    Edit
                </a>
                <x-delete-form :action="route('students.destroy', $student)" />
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Full Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Email Address</p>
                    <p class="mt-1 text-base font-medium text-gray-900">{{ $student->email }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone Number</p>
                    <p class="mt-1 text-base font-medium text-gray-900">{{ $student->phone }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of Birth</p>
                    <p class="mt-1 text-base font-medium text-gray-900">
                        {{ $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : 'Not provided' }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</p>
                    <p class="mt-1 text-sm text-gray-900 leading-relaxed">{{ $student->address ?: 'No address provided.' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>