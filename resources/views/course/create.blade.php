@extends('layouts.app')
@section('title', 'Create Course')
@section('content')
<div class="w-full max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST" class="space-y-4">
        @csrf
        @include('course._form')

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition">
                Cancel
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition cursor-pointer">
                Create Course
            </button>
        </div>
    </form>
</div>
@endsection
