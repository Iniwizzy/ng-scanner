@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">

    {{-- Header & Tombol Kembali --}}
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                    Detail Log untuk Tabel: <span class="text-indigo-600 dark:text-indigo-400">{{ $tableName }}</span>
                </h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Dari file: {{ $upload->original_filename }} (Tahun: {{ $upload->year }} | Semester: {{ $upload->period }})
                </p>
            </div>
            <a href="{{ route('audit.summary', $upload->id) }}"
               class="bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium py-2 px-4 rounded-lg">
                &larr; Kembali ke Ringkasan
            </a>
        </div>
    </div>

    {{-- Daftar Event --}}
    <div class="space-y-6">
        @forelse ($events as $event)
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700/50 border-b border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                        User: <span class="font-normal">{{ $event->user_name }}</span>
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ \Carbon\Carbon::parse($event->event_datetime)->format('d M Y, H:i:s') }}
                    </p>
                </div>
            </div>

            <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kolom Kriteria --}}
                <div>
                    <h5 class="font-semibold mb-2 text-gray-700 dark:text-gray-300">Kriteria Identifikasi</h5>
                    <div class="text-sm space-y-1">
                        @forelse ($event->criteria as $criterion)
                        <p class="text-gray-600 dark:text-gray-400">
                            <span class="font-medium text-gray-800 dark:text-gray-200">{{ $criterion->key_name }}:</span> {{ $criterion->key_value }}
                        </p>
                        @empty
                        <p class="text-gray-500 italic">Tidak ada kriteria.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Kolom Perubahan Data --}}
                <div>
                    <h5 class="font-semibold mb-2 text-gray-700 dark:text-gray-300">Perubahan Data</h5>
                    <div class="text-sm space-y-2">
                        @forelse ($event->changes as $change)
                        <div>
                            <p class="font-medium text-gray-800 dark:text-gray-200">{{ $change->field_name }}</p>
                            <div class="pl-2">
                                <p class="text-red-600 dark:text-red-400"><strong>Lama:</strong> {{ $change->old_value ?: 'N/A' }}</p>
                                <p class="text-green-600 dark:text-green-400"><strong>Baru:</strong> {{ $change->new_value ?: 'N/A' }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500 italic">Tidak ada perubahan data.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
            <p class="text-center text-gray-500 dark:text-gray-400">Tidak ada event yang tercatat untuk tabel ini.</p>
        </div>
        @endforelse
    </div>

    {{-- Link Paginasi --}}
    <div class="mt-8">
        {{ $events->links() }}
    </div>

</div>
@endsection