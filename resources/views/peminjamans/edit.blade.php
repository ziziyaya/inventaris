<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto">
        <form action="{{ route('peminjamans.store') }}" method="POST" class="bg-white p-6 rounded shadow">
            @csrf
            <div class="mb-4">
                <label>Peminjam</label>
                <select name="peminjam_id" class="w-full border rounded">
                    @foreach($peminjams as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_peminjam }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label>Barang</label>
                <select name="barang_id" class="w-full border rounded">
                    @foreach($barangs as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_barang }} (Sisa: {{ $b->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-4">
                <label>Jumlah</label>
                <input type="number" name="jumlah_pinjam" class="w-full border rounded" required>
            </div>
            <input type="hidden" name="status_peminjaman" value="Dipinjam">
            <input type="date" name="tanggal_pinjam" class="hidden" value="{{ date('Y-m-d') }}">

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Simpan Peminjaman</button>
        </form>
    </div>
</x-app-layout>
