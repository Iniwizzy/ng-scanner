@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Upload Log Audit</h2>
        </div>

        <div class="px-6 py-4">
            <form action="{{ route('audit.upload.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Tahun Audit --}}
                <div class="mb-4">
                    <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Tahun Audit
                    </label>
                    <select name="year" id="year"
                        class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-200 @error('year') border-red-500 @enderror"
                        required>
                        @for ($i = date('Y') - 5; $i <= date('Y') + 1; $i++)
                            <option value="{{ $i }}" {{ old('year', date('Y')) == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Periode --}}
                <div class="mb-4">
                    <label for="period" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Periode/Semester
                    </label>
                    <select name="period" id="period"
                        class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-200 @error('period') border-red-500 @enderror"
                        required>
                        <option value="1" {{ old('period') == 1 ? 'selected' : '' }}>Semester 1 (Jan-Jun)</option>
                        <option value="2" {{ old('period') == 2 ? 'selected' : '' }}>Semester 2 (Jul-Des)</option>
                    </select>
                    @error('period')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- File Log XML --}}
                <div class="mb-6">
                    <label for="audit_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        File Log (XML)
                    </label>
                    <input type="file" name="audit_file" id="audit_file"
                        accept=".xml,text/xml"
                        class="block w-full text-sm text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 rounded-md shadow-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 focus:border-indigo-500 focus:ring-indigo-500 @error('audit_file') border-red-500 @enderror"
                        required>
                    @error('audit_file')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('audit.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
