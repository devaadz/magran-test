<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Kriteria Penilaian') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('criteria.update', $criteria->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nama Kriteria -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Kriteria')" />
                        <input id="name" type="text" name="name" value="{{ old('name', $criteria->name) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-100 @error('name') border-red-500 @enderror" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Bobot (Persentase) -->
                    <div>
                        <x-input-label for="weight" :value="__('Bobot (%)')" />
                        <div class="flex items-center mt-1">
                            <input id="weight" type="number" name="weight" value="{{ old('weight', $criteria->weight) }}" min="1" max="100" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 dark:bg-gray-700 dark:text-gray-100 @error('weight') border-red-500 @enderror" required>
                            <span class="ml-3 text-gray-600 dark:text-gray-400 text-sm">%</span>
                        </div>
                        <x-input-error :messages="$errors->get('weight')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4">
                        <a href="{{ route('criteria.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition">
                            {{ __('Batal') }}
                        </a>
                        <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                            {{ __('Update Kriteria') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
