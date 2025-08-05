@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    {{-- Header --}}
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
            Ringkasan Audit: {{ $upload->original_filename }}
        </h3>
        <p class="text-gray-600 dark:text-gray-400">
            Tahun: {{ $upload->year }} | Periode: Semester {{ $upload->period }}
        </p>
    </div>

    {{-- Ringkasan Tabel --}}
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Ringkasan Tabel</h4>
        </div>
        <div class="px-6 py-4">
            @forelse ($summary as $tableName => $count)
                <div class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700 last:border-0">
                    <span class="text-gray-800 dark:text-gray-300">{{ $tableName }}</span>
                    <div class="flex items-center space-x-3">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-700 dark:text-blue-100">
                            {{ $count }} records
                        </span>
                        <a href="{{ route('audit.details', ['upload' => $upload->id, 'tableName' => $tableName]) }}"
                           class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium py-1 px-3 rounded-lg">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 dark:text-gray-400 italic">Tidak ada data tabel yang ditemukan.</p>
            @endforelse
        </div>
    </div>

    {{-- Kirim Persetujuan --}}
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h4 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Kirim untuk Persetujuan</h4>
        </div>
        <div class="px-6 py-4">
            @if (session('approval_success'))
                <div class="mb-4 rounded-md bg-green-50 p-4 border border-green-300">
                    <p class="text-green-700 text-sm">{{ session('approval_success') }}</p>
                </div>
            @endif

            <form action="{{ route('audit.request.approval', $upload->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="approver_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Email Approver
                    </label>
                    <input type="email" name="approver_email" id="approver_email"
                           placeholder="manager@example.com" required
                           class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-200">
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg">
                        Kirim Link Persetujuan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
