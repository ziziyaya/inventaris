<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Dashboard Inventaris
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row gap-6">
                

                <main class="flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div class="bg-blue-500 text-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-bold">Total Barang</h3>
                            <p class="text-3xl font-bold">{{ $totalBarang }}</p>
                        </div>
                        <div class="bg-yellow-500 text-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-bold">Sedang Dipinjam</h3>
                            <p class="text-3xl font-bold">{{ $sedangDipinjam }}</p>
                        </div>
                        <div class="bg-green-500 text-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-bold">Stok Tersedia</h3>
                            <p class="text-3xl font-bold">{{ $stokTersedia }}</p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Aksi Cepat</h3>
                            <div class="flex flex-col sm:flex-row gap-4">
                                <a href="{{ route('barangs.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Tambah Barang</a>
                                <a href="{{ route('peminjamans.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Data Peminjaman</a>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
