<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Laporan & Analisa Penilaian') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Selection Section -->
            <div class="mb-8 bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-6">Pilih Data untuk Analisa</h3>

                <form method="GET" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Pilih Karyawan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Karyawan</label>
                            <select name="employee_id" id="employeeSelect" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }} - {{ $emp->position }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tanggal Mulai -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Mulai (Opsional)</label>
                            <input type="date" name="start_date" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                        </div>

                        <!-- Tanggal Akhir -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Akhir (Opsional)</label>
                            <input type="date" name="end_date" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            Tampilkan Analisa
                        </button>
                    </div>
                </form>

                <p class="text-sm text-gray-600 dark:text-gray-400 mt-4">
                    Jika tanggal tidak dipilih, akan menampilkan semua data penilaian karyawan sejak awal.
                </p>
            </div>

            <!-- Results Section -->
            <div id="resultsSection" style="display: {{ request()->filled('employee_id') && isset($stats) ? 'block' : 'none' }};">
                @if(request()->filled('employee_id') && isset($stats))
                    <!-- Employee Header -->
                    <div class="mb-8 p-6 bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-lg shadow-lg">
                        <h2 class="text-3xl font-bold">{{ $employee->name }}</h2>
                        <p class="text-blue-100 mt-2">{{ $employee->position }} | {{ $employee->department }}</p>
                        @if(request('start_date') && request('end_date'))
                            <p class="text-blue-100 mt-2">Periode: {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}</p>
                        @else
                            <p class="text-blue-100 mt-2">Periode: Semua Data (Sejak Awal)</p>
                        @endif
                    </div>

                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Penilaian</p>
                            <p class="text-4xl font-bold text-blue-600 dark:text-blue-400 mt-2">{{ $stats['total'] }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">kali dievaluasi</p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-green-500">
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Rata-rata Skor</p>
                            <p class="text-4xl font-bold text-green-600 dark:text-green-400 mt-2">{{ number_format($stats['average'], 2) }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">dari 100</p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-orange-500">
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Nilai Tertinggi</p>
                            <p class="text-4xl font-bold text-orange-600 dark:text-orange-400 mt-2">{{ number_format($stats['highest'], 2) }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">pencapaian terbaik</p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-red-500">
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Nilai Terendah</p>
                            <p class="text-4xl font-bold text-red-600 dark:text-red-400 mt-2">{{ number_format($stats['lowest'], 2) }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-3">pencapaian terendah</p>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    @if($stats['total'] > 0)
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                            <!-- Trend Chart -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Tren Penilaian</h3>
                                <canvas id="trendChart" height="80"></canvas>
                            </div>

                            <!-- Criteria Average Chart -->
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Rata-rata Skor per Kriteria</h3>
                                <canvas id="criteriaChart" height="80"></canvas>
                            </div>
                        </div>

                        <!-- Evaluation Details Table -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Detail Penilaian</h3>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Periode</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Skor</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Kategori</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
                                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($evaluations as $key => $eval)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $key + 1 }}</td>
                                                <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $eval->period }}</td>
                                                <td class="px-6 py-4 text-center text-sm font-bold text-gray-900 dark:text-gray-100">{{ number_format($eval->total_score, 2) }}</td>
                                                <td class="px-6 py-4 text-center text-sm">
                                                    @if($eval->total_score >= 80)
                                                        <span class="inline-block px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 rounded-full text-xs font-bold">Sangat Baik</span>
                                                    @elseif($eval->total_score >= 70)
                                                        <span class="inline-block px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-bold">Baik</span>
                                                    @elseif($eval->total_score >= 60)
                                                        <span class="inline-block px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 rounded-full text-xs font-bold">Cukup</span>
                                                    @else
                                                        <span class="inline-block px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 rounded-full text-xs font-bold">Kurang</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-400">{{ $eval->created_at->format('d M Y') }}</td>
                                                <td class="px-6 py-4 text-center text-sm">
                                                    <a href="{{ route('evaluations.show', $eval->id) }}" class="text-blue-600 dark:text-blue-400 hover:underline">Lihat</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-6 text-yellow-800 dark:text-yellow-200">
                            <p class="font-medium">Belum ada data penilaian untuk karyawan ini dalam rentang yang dipilih.</p>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Chart.js Library -->
    @if(request()->filled('employee_id') && isset($stats) && $stats['total'] > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Trend Chart
            const trendCtx = document.getElementById('trendChart').getContext('2d');
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: {!! json_encode($chartData['labels']) !!},
                    datasets: [{
                        label: 'Skor Penilaian',
                        data: {!! json_encode($chartData['scores']) !!},
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 6,
                        pointBackgroundColor: '#3b82f6',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#374151',
                                font: { size: 12, weight: 'bold' }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#6b7280'
                            },
                            grid: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#4b5563' : '#e5e7eb'
                            }
                        },
                        x: {
                            ticks: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#6b7280'
                            },
                            grid: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#4b5563' : '#e5e7eb'
                            }
                        }
                    }
                }
            });

            // Criteria Average Chart
            const criteriaCtx = document.getElementById('criteriaChart').getContext('2d');
            new Chart(criteriaCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($criteriaAverage)) !!},
                    datasets: [{
                        label: 'Rata-rata Skor',
                        data: {!! json_encode(array_values($criteriaAverage)) !!},
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(249, 115, 22, 0.8)',
                            'rgba(168, 85, 247, 0.8)',
                            'rgba(236, 72, 153, 0.8)',
                            'rgba(14, 165, 233, 0.8)'
                        ],
                        borderColor: [
                            '#3b82f6',
                            '#22c55e',
                            '#f97316',
                            '#a855f7',
                            '#ec4899',
                            '#0ea5e9'
                        ],
                        borderWidth: 2,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#374151',
                                font: { size: 12, weight: 'bold' }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#6b7280'
                            },
                            grid: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#4b5563' : '#e5e7eb'
                            }
                        },
                        x: {
                            ticks: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#d1d5db' : '#6b7280'
                            },
                            grid: {
                                color: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? '#4b5563' : '#e5e7eb'
                            }
                        }
                    }
                }
            });
        </script>
    @endif
</x-app-layout>
