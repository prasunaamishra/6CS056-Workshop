<x-layouts.app title="Edit Course">
    <div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Course</h1>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-form-input name="name" label="Course Name" :value="$course->name" required />

            <x-form-textarea name="description" label="Description" :value="$course->description" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" required />
                <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee" required />
            </div>

            <div class="mb-4">
                <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">
                    Difficulty
                </label>
                <select
                    id="difficulty"
                    name="difficulty"
                    required
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-xs focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    @foreach (['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
                @error('difficulty')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <input type="hidden" name="is_active" value="0">
                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', $course->is_active))
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <span>Active Course</span>
                </label>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition cursor-pointer"
                >
                    Update Course
                </button>
                <a
                    href="{{ route('courses.show', $course) }}"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>