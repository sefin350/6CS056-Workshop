@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="w-full max-w-3xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 mb-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition">
                Back to Courses
            </a>
            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition">
                Edit Course
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">ID</p>
            <p class="mt-1 text-base font-medium text-gray-900">{{ $course->id }}</p>
        </div>

        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Name</p>
            <p class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</p>
        </div>

        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Duration</p>
            <p class="mt-1 text-base font-medium text-gray-900">{{ $course->duration }} weeks</p>
        </div>

        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Fee</p>
            <p class="mt-1 text-base font-medium text-gray-900">Rs. {{ number_format($course->fee, 2) }}</p>
        </div>

        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Difficulty</p>
            <p class="mt-1 text-base font-medium text-gray-900">{{ $course->difficulty }}</p>
        </div>

        <div>
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Active</p>
            <p class="mt-1 text-base font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p>
        </div>

        <div class="md:col-span-2">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Description</p>
            <p class="mt-1 text-base text-gray-900">{{ $course->description ?: 'No description provided.' }}</p>
        </div>
    </div>
</div>
@endsection
