<x-layouts.app title="Courses">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="text-sm text-gray-600 mt-1">Manage available training courses, fees, and difficulty levels.</p>
        </div>

        <a
            href="{{ route('courses.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition"
        >
            Add Course
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <input
                type="search"
                id="course-search"
                placeholder="Search courses by name..."
                class="w-full sm:w-72 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-gray-100 border-b border-gray-200 text-gray-700 font-semibold">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                    @forelse ($courses as $course)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $course->duration }} weeks</td>
                            <td class="px-4 py-3 text-gray-600">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResultsBody = document.querySelector('#course-results');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        let courseSearchTimeout = null;
        let courseController = null;

        courseSearchInput.addEventListener('input', () => {
            clearTimeout(courseSearchTimeout);

            courseSearchTimeout = setTimeout(() => {
                fetchCourses(courseSearchInput.value.trim());
            }, 300);
        });

        async function fetchCourses(search) {
            if (courseController) {
                courseController.abort();
            }
            courseController = new AbortController();

            const params = new URLSearchParams({ search });

            try {
                const response = await fetch(`/courses/search?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResultsBody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
                    return;
                }

                courseResultsBody.innerHTML = courses.map(course => buildCourseRow(course)).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                console.error('Error searching courses:', error);
                courseResultsBody.innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-red-600">Failed to load courses.</td></tr>';
            }
        }

        function buildCourseRow(course) {
            const isActive = Boolean(course.is_active);
            const badgeClass = isActive ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700';

            return `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3 text-gray-600">${course.duration} weeks</td>
                    <td class="px-4 py-3 text-gray-600">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 text-gray-600">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ${badgeClass}">
                            ${isActive ? 'Active' : 'Inactive'}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="/courses/${course.id}" class="text-blue-600 hover:text-blue-800 font-medium">View</a>
                            <a href="/courses/${course.id}/edit" class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                            <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="inline-flex items-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }
    </script>
</x-layouts.app>