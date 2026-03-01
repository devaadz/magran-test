<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Penilaian Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('evaluations.update', $evaluation->id) }}" method="POST" id="evaluationForm" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Pilih Karyawan -->
                    <div>
                        <x-input-label for="employee_id" :value="__('Pilih Karyawan')" />
                        <select id="employee_id" name="employee_id" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100 @error('employee_id') border-red-500 @enderror" required>
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ (old('employee_id', $evaluation->employee_id) == $employee->id) ? 'selected' : '' }}>
                                    {{ $employee->name }} - {{ $employee->position }} ({{ $employee->department }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
                    </div>

                    <!-- Periode -->
                    <div>
                        <x-input-label for="period" :value="__('Periode Penilaian')" />
                        <input id="period" type="text" name="period" value="{{ old('period', $evaluation->period) }}" class="mt-1 block w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100 @error('period') border-red-500 @enderror" placeholder="Contoh: Januari 2024, Q1 2024, etc" required>
                        <x-input-error :messages="$errors->get('period')" class="mt-2" />
                    </div>

                    <!-- Kriteria Penilaian -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">{{ __('Masukkan Skor Kriteria') }}</h3>
                        @if($criteria->count() > 0)
                            <div class="space-y-4">
                                @foreach($criteria as $item)
                                    <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ $item->name }}
                                                </label>
                                                <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Bobot: <strong>{{ $item->weight }}%</strong></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <input type="range" name="scores[{{ $item->id }}]" min="0" max="100" step="1" value="{{ old('scores.'.$item->id, $scores[$item->id] ?? 50) }}" class="flex-1 h-2 bg-gradient-to-r from-red-400 to-green-500 rounded-lg appearance-none cursor-pointer" oninput="updateScore({{ $item->id }}, this.value)">
                                            <input type="number" id="score_{{ $item->id }}" name="score_display[{{ $item->id }}]" min="0" max="100" value="{{ old('scores.'.$item->id, $scores[$item->id] ?? 50) }}" class="w-16 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded text-center dark:bg-gray-600 dark:text-gray-100 font-semibold" readonly>
                                            <span class="text-gray-600 dark:text-gray-400">/100</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg text-yellow-800 dark:text-yellow-200">
                                ⚠️ Belum ada kriteria. <a href="{{ route('criteria.create') }}" class="underline font-semibold">Buat kriteria terlebih dahulu</a>
                            </div>
                        @endif
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('evaluations.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition">
                            {{ __('Batal') }}
                        </a>
                        <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition" {{ $criteria->count() == 0 ? 'disabled' : '' }}>
                            {{ __('Perbarui Penilaian') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateScore(criteriaId, value) {
            document.getElementById('score_' + criteriaId).value = value;
            document.querySelector(`input[name="scores[${criteriaId}]"]`).value = value;
        }
    </script>
</x-app-layout>