<form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
    <div class="input-box">
        <label>Judul Buku</label>
        <input type="text" name="judul" required>
    </div>
    <div class="input-box">
        <label>Penulis</label>
        <input type="text" name="penulis" required>
    </div>
    <div class="input-box">
        <label>Stok</label>
        <input type="number" name="stok" required>
    </div>
    <div class="input-box">
        <label>Harga Beli (Optional)</label>
        <input type="number" name="harga_beli">
    </div>
    <div class="input-box">
        <label>Tambah  Cover</label>
        <input type="file" name="cover" accept="image/*" required>
    </div>
    <button type="submit" class="btn-add" name="submit">Simpan Buku</button>
</form>