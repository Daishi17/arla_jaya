<div class="container mt-4">
    <br><br><br><br><br> <br> <br>
    <h3>Data Produk</h3>
    <button class="btn btn-primary mb-3" onclick="showTambahModal()">+ Tambah Produk</button>

    <!-- Tabel Produk -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produk as $p) : ?>
                <tr>
                    <td><?= $p->nama_produk ?></td>
                    <td><?= number_format($p->harga) ?></td>
                    <td><?= $p->stok ?></td>
                    <td><?= $p->nama_kategori ?? '-' ?></td>
                    <td><?= $p->deskripsi ?></td>
                    <td>
                        <?php if ($p->gambar) : ?>
                            <img src="<?= base_url('foto_iklan/' . $p->gambar) ?>" width="50">
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="showEditModal(<?= $p->id_produk ?>, '<?= $p->nama_produk ?>', <?= $p->harga ?>, <?= $p->stok ?>, <?= $p->id_kategori ?>, `<?= $p->deskripsi ?>`, '<?= $p->gambar ?>')">Edit</button>
                        <a href="<?= base_url('widya/hapus/' . $p->id_produk) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- Modal Tambah/Edit Produk -->
<div class="modal fade" id="produkModal" tabindex="-1" aria-labelledby="produkModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="<?= base_url('widya/simpan') ?>" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="produkModalLabel">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_produk" id="id_produk">
                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" id="harga" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" id="stok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="id_kategori" id="id_kategori" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $k) : ?>
                            <option value="<?= $k->id_kategori ?>"><?= $k->nama_kategori ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Gambar</label>
                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            </div>
        </form>
    </div>
</div>
<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formHapus" method="POST" action="<?= base_url('widya/hapus') ?>">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_produk" id="hapus_id_produk">
                    <p>Apakah Anda yakin ingin menghapus produk ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Script Modal -->
<script>
    function showTambahModal() {
        document.getElementById('produkModalLabel').innerText = 'Tambah Produk';
        document.getElementById('id_produk').value = '';
        document.getElementById('nama_produk').value = '';
        document.getElementById('harga').value = '';
        document.getElementById('stok').value = '';
        document.getElementById('id_kategori').value = '';
        document.getElementById('deskripsi').value = '';
        new bootstrap.Modal(document.getElementById('produkModal')).show();
    }

    function showEditModal(id, nama, harga, stok, id_kategori, deskripsi, gambar) {
        document.getElementById('produkModalLabel').innerText = 'Edit Produk';
        document.getElementById('id_produk').value = id;
        document.getElementById('nama_produk').value = nama;
        document.getElementById('harga').value = harga;
        document.getElementById('stok').value = stok;
        document.getElementById('id_kategori').value = id_kategori;
        document.getElementById('deskripsi').value = deskripsi;
        new bootstrap.Modal(document.getElementById('produkModal')).show();
    }
</script>