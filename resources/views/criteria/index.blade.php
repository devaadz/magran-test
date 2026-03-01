<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Kriteria Penilaian') }}
            </h2>
            <a href="{{ route('criteria.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring focus:ring-green-300 disabled:opacity-25 transition">
                {{ __('+ Tambah Kriteria') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Alert Success -->
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    <strong>Berhasil!</strong> {{ session('success') }}
                    <button onclick="this.parentElement.style.display='none'" class="float-right text-xl">&times;</button>
                </div>
            @endif

            <!-- Grid Cards View -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse($criteria as $item)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $item->name }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    <strong>Bobot:</strong> <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-xs font-bold">{{ $item->weight }}%</span>
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('criteria.edit', $item->id) }}" class="px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 transition">
                                Edit
                            </a>
                            <form action="{{ route('criteria.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700 transition" onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full p-8 text-center text-gray-600 dark:text-gray-400">
                        <p class="text-lg">Belum ada kriteria. <a href="{{ route('criteria.create') }}" class="text-blue-600 hover:underline">Buat yang pertama</a></p>
                    </div>
                @endforelse
            </div>

            <!-- Table View -->
            @if($criteria->count() > 0)
                <div class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <h4 class="font-semibold text-gray-900 dark:text-gray-100">Daftar Lengkap Kriteria</h4>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Kriteria</th>
                                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Bobot (%)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach($criteria as $key => $item)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $key + 1 }}</td>
                                        <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $item->name }}</td>
                                        <td class="px-6 py-4 text-center text-sm text-gray-900 dark:text-gray-100"><strong>{{ $item->weight }}%</strong></td>
                                    </tr>
                                @endforeach
                                <tr class="bg-blue-50 dark:bg-blue-900/20 font-semibold">
                                    <td colspan="2" class="px-6 py-4 text-right text-sm">Total Bobot:</td>
                                    <td class="px-6 py-4 text-center text-sm text-blue-600 dark:text-blue-400">{{ $criteria->sum('weight') }}%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
