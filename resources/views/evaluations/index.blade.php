<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Data Penilaian Karyawan') }}
            </h2>
            <a href="{{ route('evaluations.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 active:bg-purple-900 focus:outline-none focus:border-purple-900 focus:ring focus:ring-purple-300 disabled:opacity-25 transition">
                {{ __('+ Buat Penilaian Baru') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert Success -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button onclick="this.parentElement.style.display='none'" class="float-right">&times;</button>
                </div>
            @endif

            <!-- Filter Section -->
            <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Filter Data</h3>
                
                <form method="GET" action="{{ route('evaluations.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- Nama Karyawan -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Karyawan</label>
                            <input type="text" name="employee_name" value="{{ request('employee_name') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Cari nama...">
                        </div>

                        <!-- Departemen -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Departemen</label>
                            <select name="department" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">
                                <option value="">- Semua Departemen -</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->department }}" {{ request('department') == $dept->department ? 'selected' : '' }}>
                                        {{ $dept->department }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Periode -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Periode</label>
                            <input type="text" name="period" value="{{ request('period') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100" placeholder="Cari periode...">
                        </div>

                        <!-- Tampilkan Per Halaman -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Per Halaman</label>
                            <select name="per_page" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100" onchange="this.form.submit()">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>

                    <!-- Date Range -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Mulai</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Akhir</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 dark:bg-gray-700 dark:text-gray-100">
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-medium">
                            Terapkan Filter
                        </button>
                        <a href="{{ route('evaluations.index') }}" class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 transition font-medium">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Cards View -->
            @if($evaluations->count() > 0)
                <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                    Menampilkan <strong>{{ $evaluations->count() }}</strong> dari <strong>{{ $evaluations->total() }}</strong> data
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 mb-8">
                    @foreach($evaluations as $evaluation)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-t-4 border-purple-500 hover:shadow-lg transition">
                            <div class="mb-4">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $evaluation->employee->name }}
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $evaluation->employee->position }} - {{ $evaluation->employee->department }}
                                </p>
                            </div>

                            <div class="mb-4 p-3 bg-gradient-to-r from-purple-50 to-blue-50 dark:from-purple-900/20 dark:to-blue-900/20 rounded">
                                <div class="text-center">
                                    <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Skor Total</p>
                                    <p class="text-3xl font-bold text-purple-600 dark:text-purple-400">
                                        {{ number_format($evaluation->total_score, 2) }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-2 mb-4 text-sm">
                                <p class="text-gray-600 dark:text-gray-400">
                                    <strong>Periode:</strong> {{ $evaluation->period }}
                                </p>
                                <p class="text-gray-600 dark:text-gray-400">
                                    <strong>Evaluator:</strong> {{ optional($evaluation->evaluator)->name ?? 'N/A' }}
                                </p>
                                <p class="text-gray-600 dark:text-gray-400">
                                    <strong>Tgl Penilaian:</strong> {{ $evaluation->created_at->format('d M Y') }}
                                </p>
                            </div>

                            <div class="flex justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                                <a href="{{ route('evaluations.show', $evaluation->id) }}" class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition">
                                    Lihat Detail
                                </a>
                                <form action="{{ route('evaluations.destroy', $evaluation->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700 transition" onclick="return confirm('Yakin ingin menghapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $evaluations->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-8 text-center">
                    <p class="text-lg text-gray-600 dark:text-gray-400">
                        Belum ada data penilaian. <a href="{{ route('evaluations.create') }}" class="text-blue-600 hover:underline">Buat penilaian yang pertama</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

