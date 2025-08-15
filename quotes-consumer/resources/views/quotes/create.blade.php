@extends('layouts.app')

@section('title', 'Create Quote')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Add New Quote</h1>

    <form action="{{ route('quotes.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="author" class="block text-gray-700 text-sm font-bold mb-2">Author</label>
            <input type="text" name="author" id="author"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('author') border-red-500 @enderror"
                   value="{{ old('author') }}" required>
            @error('author')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="text" class="block text-gray-700 text-sm font-bold mb-2">Quote Text</label>
            <textarea name="text" id="text" rows="4"
                      class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 @error('text') border-red-500 @enderror"
                      required>{{ old('text') }}</textarea>
            @error('text')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="category" class="block text-gray-700 text-sm font-bold mb-2">Category</label>
            <input type="text" name="category" id="category"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                   value="{{ old('category', 'general') }}">
        </div>

        <div class="flex space-x-4">
            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded transition duration-200">
                Create Quote
            </button>
            <a href="{{ route('quotes.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white px-4 py-2 rounded transition duration-200">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
