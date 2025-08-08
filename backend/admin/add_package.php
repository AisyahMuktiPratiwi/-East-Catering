<?php require_once 'admin_header.php'; ?>

<h1>Tambah Paket Baru</h1>
<hr>

<form action="process_add_packages.php" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Nama Paket</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>Kategori</label>
        <select name="category" required>
            <option value="catering">Catering</option>
            <option value="gubukan">Gubukan</option>
            <option value="souvenir">Souvenir</option>
        </select>
    </div>
    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label>Detail Item (pisahkan dengan koma, contoh: Nasi Putih,Ayam Goreng)</label>
        <textarea name="item_details" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label>Harga (angka saja, contoh: 29000)</label>
        <input type="number" name="price" required>
    </div>
    <div class="form-group">
        <label>Tipe Harga (contoh: pax, porsi, 100 pcs)</label>
        <input type="text" name="price_type" required>
    </div>
    <div class="form-group">
        <label>Gambar Paket</label>
        <input type="file" name="image" accept="image/*" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan Paket</button>
</form>

</div>
</body>
</html>