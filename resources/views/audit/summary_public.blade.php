<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tinjauan Audit</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
        {{-- Header --}}
        <div class="mb-6 text-center">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                Tinjauan Log Audit untuk Persetujuan
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                File: {{ $upload->original_filename }} (Tahun: {{ $upload->year }} | Semester: {{ $upload->period }})
            </p>
        </div>

        {{-- Ringkasan Tabel --}}
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg mb-6 max-w-4xl mx-auto">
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
                            {{-- Catatan: Rute ini harusnya juga terproteksi 'signed' di dunia nyata --}}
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

        <div class="text-center mt-6">
            <p class="text-sm text-gray-500 dark:text-gray-400">Ini adalah halaman tinjauan. Silakan periksa detail yang tersedia.</p>
        </div>
    </div>
</body>
</html>