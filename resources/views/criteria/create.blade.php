<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Kriteria Penilaian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('criteria.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Nama Kriteria -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Kriteria')" />
                        <input id="name" type="text" name="name" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-100 @error('name') border-red-500 @enderror" placeholder="Contoh: Kecepatan Kerja, Kualitas Hasil, dll" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Bobot (Persentase) -->
                    <div>
                        <x-input-label for="weight" :value="__('Bobot (%)')" />
                        <div class="flex items-center mt-1">
                            <input id="weight" type="number" name="weight" min="1" max="100" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-100 @error('weight') border-red-500 @enderror" placeholder="Masukkan persentase bobot (1-100)" required>
                            <span class="ml-3 text-gray-600 dark:text-gray-400 text-sm">%</span>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">💡 Total bobot semua kriteria harus 100%</p>
                        <x-input-error :messages="$errors->get('weight')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4">
                        <a href="{{ route('criteria.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition">
                            {{ __('Batal') }}
                        </a>
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                            {{ __('Simpan Kriteria') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
