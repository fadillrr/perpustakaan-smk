@extends('layouts.member')

@section('content')
    {{-- Judul Utama Halaman --}}
    <h1 class="text-3xl font-bold text-gray-800 border-b pb-4 mb-8">Dashboard</h1>

    {{-- Kartu Salam Sambutan --}}
    <div class="bg-white p-6 rounded-lg shadow-md mb-8">
        <h2 class="text-xl font-semibold text-gray-700">Selamat datang, {{ auth()->user()->name }}!</h2>
        <p class="mt-2 text-gray-600">Ini adalah ringkasan aktivitas perpustakaan Anda.</p>
    </div>

    {{-- Kartu Daftar Buku yang Sedang Dipinjam --}}
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">Buku yang Sedang Anda Pinjam</h3>
        
        @if($activeLoans->isEmpty())
            <p class="text-gray-500">Anda tidak sedang meminjam buku.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul Buku</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($activeLoans as $loan)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $loan->book->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium {{ \Carbon\Carbon::parse($loan->due_date)->isPast() ? 'text-red-500' : 'text-green-500' }}">
                                    {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection