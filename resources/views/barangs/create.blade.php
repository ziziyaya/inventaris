<form action="{{ route('barangs.store') }}" method="POST">
    @csrf <input type="text" name="nama_barang" placeholder="Nama Barang">
    <input type="text" name="kategori_barang" placeholder="Kategori">
    <input type="number" name="stok" placeholder="Stok">
    <select name="kondisi_barang">
        <option value="Baik">Baik</option>
        <option value="Rusak">Rusak</option>
    </select>
    <button type="submit">Simpan</button>
</form>
