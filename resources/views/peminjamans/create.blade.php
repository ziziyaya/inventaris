<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h2>Form Peminjaman</h2>
    <form action="{{ route('peminjamans.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Peminjam:</label>
            <select name="peminjam_id" class="form-control" required>
                @foreach($peminjams as $peminjam)
                    <option value="{{ $peminjam->id }}">{{ $peminjam->nama_peminjam }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Barang:</label>
            <select name="barang_id" class="form-control" required>
                @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}">{{ $barang->nama_barang }} (Stok: {{ $barang->stok }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah:</label>
            <input type="number" name="jumlah_pinjam" class="form-control" placeholder="Jumlah" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam:</label>
            <input type="date" name="tanggal_pinjam" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Pinjam Sekarang</button>
    </form>
</div>
