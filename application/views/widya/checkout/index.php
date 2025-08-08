<div class="container py-5">
    <br><br><br>
    <br><br>
    <h2>Form Checkout</h2>
    <form method="post" action="<?= site_url('widya/process') ?>">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" name="nama" required>
        </div>

        <h4 class="mt-4">Ringkasan Belanja:</h4>
        <ul class="list-group mb-3">
            <?php
            $total = 0;
            foreach ($cart as $item):
                $subtotal = $item['harga'] * $item['qty'];
                $total += $subtotal;
            ?>
                <li class="list-group-item d-flex justify-content-between">
                    <div><?= $item['nama'] ?> (<?= $item['qty'] ?>x)</div>
                    <strong>Rp <?= number_format($subtotal, 0, ',', '.') ?></strong>
                </li>
            <?php endforeach; ?>
            <li class="list-group-item d-flex justify-content-between">
                <strong>Total</strong>
                <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong>
            </li>
        </ul>

        <button class="btn btn-primary" type="submit">Selesaikan Transaksi</button>
    </form>
</div>