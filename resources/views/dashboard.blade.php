<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Selamat Datang -->
            <div class="mb-8 p-6 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow-lg">
                <h1 class="text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}</h1>
                <p class="text-blue-100">Sistem Penilaian Karyawan - Kelola evaluasi karyawan dengan mudah</p>
            </div>

            <!-- Statistik Cards -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 mb-8">
                <!-- Total Karyawan -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-t-4 border-blue-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Karyawan</p>
                            <p class="text-4xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                                {{ \App\Models\Employee::count() }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('employees.index') }}" class="mt-4 inline-block text-blue-600 dark:text-blue-400 hover:underline text-sm">
                        Lihat Semua →
                    </a>
                </div>

                <!-- Total Kriteria -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-t-4 border-green-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Kriteria Penilaian</p>
                            <p class="text-4xl font-bold text-green-600 dark:text-green-400 mt-2">
                                {{ \App\Models\Criteria::count() }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('criteria.index') }}" class="mt-4 inline-block text-green-600 dark:text-green-400 hover:underline text-sm">
                        Lihat Semua →
                    </a>
                </div>

                <!-- Total Penilaian -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-t-4 border-purple-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Penilaian</p>
                            <p class="text-4xl font-bold text-purple-600 dark:text-purple-400 mt-2">
                                {{ \App\Models\Evaluation::count() }}
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('evaluations.index') }}" class="mt-4 inline-block text-purple-600 dark:text-purple-400 hover:underline text-sm">
                        Lihat Semua →
                    </a>
                </div>

                <!-- Penilaian Bulan Ini -->
                @php
                    $thisMonthEvaluations = \App\Models\Evaluation::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();
                @endphp
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-t-4 border-orange-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Bulan Ini</p>
                            <p class="text-4xl font-bold text-orange-600 dark:text-orange-400 mt-2">
                                {{ $thisMonthEvaluations }}
                            </p>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                        {{ now()->translatedFormat('F Y') }}
                    </p>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid gap-6 md:grid-cols-2">
                <!-- Penilaian Terbaru -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            ⭐ Penilaian Terbaru
                        </h3>
                    </div>
                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @php
                            $latestEvaluations = \App\Models\Evaluation::with('employee')
                                ->latest()
                                ->limit(5)
                                ->get();
                        @endphp
                        @forelse($latestEvaluations as $evaluation)
                            <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-gray-100">{{ $evaluation->employee->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            {{ $evaluation->period }} • {{ $evaluation->created_at->format('d M Y') }}
                                        </p>
                                    </div>
                                    <span class="text-sm font-bold text-purple-600 dark:text-purple-400">
                                        {{ number_format($evaluation->total_score, 2) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-gray-600 dark:text-gray-400 text-sm">
                                Belum ada penilaian
                            </div>
                        @endforelse
                    </div>
                    @if($latestEvaluations->count() > 0)
                        <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                            <a href="{{ route('evaluations.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">
                                Lihat Semua Penilaian →
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Aksi Cepat</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('employees.create') }}" class="block w-full p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg hover:bg-blue-100 dark:hover:bg-blue-900/30 transition text-center">
                            <p class="font-medium text-blue-900 dark:text-blue-200">+ Tambah Karyawan Baru</p>
                            <p class="text-xs text-blue-700 dark:text-blue-300 mt-1">Daftarkan karyawan baru ke sistem</p>
                        </a>
                        <a href="{{ route('criteria.create') }}" class="block w-full p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/30 transition text-center">
                            <p class="font-medium text-green-900 dark:text-green-200">+ Tambah Kriteria Baru</p>
                            <p class="text-xs text-green-700 dark:text-green-300 mt-1">Buat kriteria penilaian baru</p>
                        </a>
                        <a href="{{ route('evaluations.create') }}" class="block w-full p-4 bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-lg hover:bg-purple-100 dark:hover:bg-purple-900/30 transition text-center">
                            <p class="font-medium text-purple-900 dark:text-purple-200">+ Buat Penilaian Baru</p>
                            <p class="text-xs text-purple-700 dark:text-purple-300 mt-1">Mulai menilai karyawan</p>
                        </a>
                        <a href="{{ route('reports.index') }}" class="block w-full p-4 bg-indigo-50 dark:bg-indigo-900/20 border border-indigo-200 dark:border-indigo-800 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-900/30 transition text-center">
                            <p class="font-medium text-indigo-900 dark:text-indigo-200">Lihat Laporan & Analisa</p>
                            <p class="text-xs text-indigo-700 dark:text-indigo-300 mt-1">Lihat grafik dan analisa penilaian</p>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Section -->
            <div class="mt-8 p-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                <h4 class="font-semibold text-blue-900 dark:text-blue-200 mb-2">💡 Tips Penggunaan Sistem</h4>
                <ul class="text-sm text-blue-800 dark:text-blue-300 space-y-1 ml-4 list-disc">
                    <li>Pastikan semua data karyawan sudah terdaftar di menu "Karyawan"</li>
                    <li>Buat kriteria penilaian dan pastikan total bobot = 100%</li>
                    <li>Lakukan penilaian secara berkala untuk setiap karyawan</li>
                    <li>Lihat detail penilaian untuk analisis lebih lanjut</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
