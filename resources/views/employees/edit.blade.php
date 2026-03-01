<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('employees.update', $employee->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Karyawan')" />
                        <input id="name" type="text" name="name" value="{{ old('name', $employee->name) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 @error('name') border-red-500 @enderror" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Posisi -->
                    <div>
                        <x-input-label for="position" :value="__('Posisi')" />
                        <input id="position" type="text" name="position" value="{{ old('position', $employee->position) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 @error('position') border-red-500 @enderror" required>
                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                    </div>

                    <!-- Departemen -->
                    <div>
                        <x-input-label for="department" :value="__('Departemen')" />

                        @if(isset($departments) && $departments->isNotEmpty())
                            <select id="department" name="department" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 @error('department') border-red-500 @enderror">
                                <option value="">-- Pilih departemen (atau ketik baru di bawah) --</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d }}" {{ (old('department', $employee->department) == $d) ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        @else
                            <input id="department" type="text" name="department" value="{{ old('department', $employee->department) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 @error('department') border-red-500 @enderror" >
                        @endif

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Atau tambahkan departemen baru:</p>
                        <input id="new_department" type="text" name="new_department" value="{{ old('new_department') }}" class="mt-1 block w-full px-4 py-2 border border-dashed border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 @error('new_department') border-red-500 @enderror" placeholder="Masukkan departemen baru (opsional)">

                        <x-input-error :messages="$errors->get('department')" class="mt-2" />
                        <x-input-error :messages="$errors->get('new_department')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4">
                        <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition">
                            {{ __('Batal') }}
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                            {{ __('Update') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
