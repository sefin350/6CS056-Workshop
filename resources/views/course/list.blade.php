@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
        <p class="text-sm text-gray-600 mt-1">Manage available training courses, durations, and fees.</p>
    </div>
    <a href="{{ route('courses.create') }}"
       class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition">
        Create Course
    </a>
</div>

<div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-200">
        <label for="course-search" class="sr-only">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="block w-full sm:max-w-sm rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        >
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-gray-100 border-b border-gray-200 text-xs font-semibold uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration</th>
                    <th class="px-4 py-3">Fee (Rs.)</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Active</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results" class="divide-y divide-gray-200">
                @forelse($courses as $course)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->id }}</td>
                    <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $course->name }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->duration }} weeks</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">Rs. {{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->difficulty }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $course->active ?? $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-3 whitespace-nowrap space-x-3">
                        <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline font-medium">View</a>
                        <a href="{{ route('courses.edit', $course) }}" class="text-amber-600 hover:underline font-medium">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        const params = new URLSearchParams({ search: search });

        try {
            const response = await fetch(`/courses/search?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: courseController.signal
            });

            if (!response.ok) {
                throw new Error(`Server error: ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses.map(course => buildTableRow(course)).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            console.error('Course search failed:', error);
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-red-600">Error loading courses. Please try again.</td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);
        const query = this.value;

        searchTimeout = setTimeout(() => {
            searchCourses(query);
        }, 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const isActive = course.active ?? course.is_active;

        return `
            <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${course.id}</td>
                <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${course.name}</td>
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${course.duration} weeks</td>
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${course.difficulty}</td>
                <td class="px-4 py-3 whitespace-nowrap text-gray-700">${isActive ? 'Yes' : 'No'}</td>
                <td class="px-4 py-3 whitespace-nowrap space-x-3">
                    <a href="/courses/${course.id}" class="text-blue-600 hover:underline font-medium">View</a>
                    <a href="/courses/${course.id}/edit" class="text-amber-600 hover:underline font-medium">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="inline-flex items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 transition cursor-pointer">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
@endsection
