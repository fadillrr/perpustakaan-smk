@extends('layouts.member')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-700">Katalog Buku</h1>
        <form action="{{ route('member.books.index') }}" method="GET">
            <div class="flex">
                <input type="text" name="search" placeholder="Cari judul atau pengarang..." class="px-4 py-2 border rounded-l-md focus:outline-none" value="{{ request('search') }}">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-r-md hover:bg-indigo-700">Cari</button>
            </div>
        </form>
    </div>

    @if($books->isEmpty())
        <p class="text-center text-gray-500 mt-12">Tidak ada buku yang ditemukan.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Cover Buku {{ $book->title }}" class="w-full h-56 object-cover">
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 truncate">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $book->author }}</p>
                        <div class="mt-4">
                            @if($book->stock > 0)
                                <span class="px-3 py-1 text-xs font-semibold text-green-800 bg-green-200 rounded-full">Tersedia ({{ $book->stock }})</span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold text-red-800 bg-red-200 rounded-full">Stok Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $books->appends(request()->query())->links() }}
        </div>
    @endif
@endsection