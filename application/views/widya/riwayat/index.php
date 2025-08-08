<div class="container py-5">
    <br><br><br>
    <br><br>
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <h3>Riwayat Pembelian</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Nama</th>
                <th>Total</th>
                <th>Status</th>
                <th>Bukti</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($riwayat as $r): ?>
                <tr>
                    <td><?= $r->invoice_number ?></td>
                    <td><?= $r->nama_pelanggan ?></td>
                    <td>Rp <?= number_format($r->total, 0, ',', '.') ?></td>
                    <td><span class="badge bg-secondary"><?= $r->status ?></span></td>
                    <td>
                        <?php if ($r->bukti_pembayaran): ?>
                            <a href="<?= base_url('foto_iklan/' . $r->bukti_pembayaran) ?>" target="_blank">Lihat</a>
                        <?php else: ?>
                            Belum Upload
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($r->status == 'pending'): ?>
                            <form method="post" enctype="multipart/form-data" action="<?= site_url('widya/upload_bukti/' . $r->id_transaksi) ?>">
                                <input type="file" name="bukti" required>
                                <button type="submit" class="btn btn-sm btn-success">Upload</button>
                            </form>
                        <?php else: ?>
                            <small>-</small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>