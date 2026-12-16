<x-layouts.app title="Course Details">
    <div class="w-full max-w-2xl mx-auto">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Back
                </a>
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700 transition"
                >
                    Edit
                </a>
                <x-delete-form :action="route('courses.destroy', $course)" />
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Course Name</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Status</p>
                    <div class="mt-1">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Duration</p>
                    <p class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Fee</p>
                    <p class="mt-1 text-base font-medium text-gray-900">Rs. {{ number_format($course->fee, 2) }}</p>
                </div>

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Difficulty</p>
                    <p class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Description</p>
                    <p class="mt-1 text-sm text-gray-900 leading-relaxed">{{ $course->description ?: 'No description provided.' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>