<br><br><br><br><br>
<div class="container py-5">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <h3>Transaksi Menunggu Konfirmasi</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Total</th>
                <th>Bukti</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transaksi as $row): ?>
                <tr>
                    <td><?= $row->nama_pelanggan ?></td>
                    <td>Rp <?= number_format($row->total, 0, ',', '.') ?></td>
                    <td>
                        <?php if ($row->bukti_pembayaran): ?>
                            <a href="<?= base_url('foto_iklan/' . $row->bukti_pembayaran) ?>" target="_blank">Lihat</a>
                        <?php else: ?>
                            <span class="text-danger">Belum Upload</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= site_url('widya/set_diproses/' . $row->id_transaksi) ?>" class="btn btn-success btn-sm">Konfirmasi</a>
                        <a href="<?= site_url('widya/tolak_transaksi/' . $row->id_transaksi) ?>" class="btn btn-danger btn-sm">Tolak</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>