<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Penilaian Karyawan') }}
            </h2>
            <a href="{{ route('evaluations.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition text-sm">
                {{ __('← Kembali') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Card -->
            <div class="bg-gradient-to-r from-purple-500 to-blue-500 rounded-lg shadow-lg p-6 text-white mb-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm opacity-90">Nama Karyawan</p>
                        <p class="text-lg font-bold">{{ $evaluation->employee->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm opacity-90">Posisi</p>
                        <p class="text-lg font-bold">{{ $evaluation->employee->position }}</p>
                    </div>
                    <div>
                        <p class="text-sm opacity-90">Departemen</p>
                        <p class="text-lg font-bold">{{ $evaluation->employee->department }}</p>
                    </div>
                    <div>
                        <p class="text-sm opacity-90">Periode</p>
                        <p class="text-lg font-bold">{{ $evaluation->period }}</p>
                    </div>
                </div>
            </div>

            <!-- Score Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-purple-500">
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Total Skor</p>
                    <p class="text-4xl font-bold text-purple-600 dark:text-purple-400 mt-2">
                        {{ number_format($evaluation->total_score, 2) }}
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Jumlah Kriteria</p>
                    <p class="text-4xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                        {{ $evaluation->details->count() }}
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-green-500">
                    <p class="text-gray-600 dark:text-gray-400 text-sm">Kategori</p>
                    <p class="text-2xl font-bold mt-2">
                        @if($evaluation->total_score >= 80)
                            <span class="text-green-600 dark:text-green-400">Sangat Baik</span>
                        @elseif($evaluation->total_score >= 70)
                            <span class="text-blue-600 dark:text-blue-400">Baik</span>
                        @elseif($evaluation->total_score >= 60)
                            <span class="text-yellow-600 dark:text-yellow-400">Cukup</span>
                        @else
                            <span class="text-red-600 dark:text-red-400">Kurang</span>
                        @endif
                    </p>
                </div>
            </div>

            <!-- Detail Penilaian -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Detail Penilaian Berdasarkan Kriteria</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kriteria</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Bobot</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Skor</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nilai Terbobot</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @php
                                $totalWeighted = 0;
                            @endphp
                            @foreach($evaluation->details as $key => $detail)
                                @php
                                    $weighted = $detail->score * ($detail->criteria->weight / 100);
                                    $totalWeighted += $weighted;
                                @endphp
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $key + 1 }}</td>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $detail->criteria->name }}</td>
                                    <td class="px-6 py-4 text-center text-sm">
                                        <span class="bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200 px-3 py-1 rounded-full text-xs font-bold">
                                            {{ $detail->criteria->weight }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm font-semibold text-gray-900 dark:text-gray-100">
                                        <div class="flex items-center justify-center gap-2">
                                            <div class="w-48 h-2 bg-gradient-to-r from-red-400 to-green-500 rounded-full">
                                                <div class="h-full bg-white dark:bg-gray-800 rounded-full" style="width: {{ (100 - $detail->score) }}%"></div>
                                            </div>
                                            {{ $detail->score }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm font-bold text-blue-600 dark:text-blue-400">
                                        {{ number_format($weighted, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-blue-50 dark:bg-blue-900/20 font-bold">
                                <td colspan="4" class="px-6 py-4 text-right text-sm text-gray-900 dark:text-gray-100">
                                    Total Skor Terbobot:
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-blue-600 dark:text-blue-400">
                                    {{ number_format($totalWeighted, 2) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="p-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Evaluator</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ optional($evaluation->evaluator)->name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Tanggal Penilaian</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $evaluation->created_at->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Jam Penilaian</p>
                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $evaluation->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="mt-6 flex justify-between">
                <div class="space-x-2">
                    <a href="{{ route('evaluations.edit', $evaluation->id) }}" class="px-6 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition">
                        {{ __('Edit Penilaian') }}
                    </a>
                    <form action="{{ route('evaluations.destroy', $evaluation->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition" onclick="return confirm('Yakin ingin menghapus penilaian ini?')">
                            {{ __('Hapus Penilaian') }}
                        </button>
                    </form>
                </div>
                <a href="{{ route('evaluations.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition">
                    {{ __('Kembali ke Daftar') }}
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
