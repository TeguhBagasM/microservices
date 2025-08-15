@extends('layouts.app')

@section('title', 'All Quotes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">All Quotes</h1>
    <a href="{{ route('quotes.create') }}"
       class="bg-blue-500 hover:bg-blue-700 text-white px-6 py-2 rounded transition duration-200">
        Add New Quote
    </a>
</div>

<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    @forelse($quotes as $quote)
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-200">
            <div class="mb-4">
                <p class="text-gray-600 italic text-lg">{{ $quote['text'] }}</p>
            </div>

            <div class="flex justify-between items-center">
                <div>
                    <p class="font-semibold text-gray-800">— {{ $quote['author'] }}</p>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm text-gray-600 mt-2">
                        {{ $quote['category'] }}
                    </span>
                </div>
            </div>

            <div class="mt-4 flex space-x-2">
                <a href="{{ route('quotes.show', $quote['id']) }}"
                   class="bg-gray-500 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm transition duration-200">
                    View
                </a>
                <a href="{{ route('quotes.edit', $quote['id']) }}"
                   class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-1 rounded text-sm transition duration-200">
                    Edit
                </a>
                <form action="{{ route('quotes.destroy', $quote['id']) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-sm transition duration-200"
                            onclick="return confirm('Are you sure you want to delete this quote?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-8">
            <p class="text-gray-500 text-lg">No quotes found.</p>
            <a href="{{ route('quotes.create') }}"
               class="text-blue-500 hover:text-blue-700 mt-2 inline-block">
                Create your first quote
            </a>
        </div>
    @endforelse
</div>
@endsection
