<!-- buku/form_tambah.php (tampilan) -->
<?php require "../layout/header.php"; ?>
<h3>Tambah Buku</h3>
<form method="POST" action="tambah.php">
  <div class="mb-3">
    <label class="form-label">ID Buku</label>
    <input type="text" name="id_buku" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Judul Buku</label>
    <input type="text" name="judul_buku" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Stok</label>
    <input type="number" name="stok" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
</form>
<?php require "../layout/footer.php"; ?>