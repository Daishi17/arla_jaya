<div class="container-fluid py-5">
    <div class="container py-5">
        <br><br>
        <?php if (!empty($rekomendasi)) : ?>
            <h1 class="mt-5">Rekomendasi Produk Untuk Anda</h1>
            <small class="text-muted mb-3 d-block">Kami Menyarankan Untuk Anda:</small>
            <div class="row">
                <?php foreach ($rekomendasi as $prod) : ?>
                    <div class="col-md-3">
                        <div class="card">
                            <img src="<?= base_url('foto_iklan/' . $prod['gambar']) ?>" class="img-fluid rounded-top"
                                style="height: 200px; width: 100%; object-fit: cover;" alt="" alt="<?= $prod['nama_produk'] ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= $prod['nama_produk'] ?></h5>
                                <p class="card-text">Rp <?= number_format($prod['harga'], 0, ',', '.') ?></p>
                                <a href="javascript:;" onclick="addToCart(<?= $prod['id_produk'] ?>)" class="btn btn-sm btn-primary">+ Keranjang</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <br><br>
        <div id="rekomendasi-area"></div>
        <div id="update_keranjang"></div>
        <br><br>
        <div class="table-responsive">
            <br><br><br>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Products</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total</th>
                        <th scope="col">Handle</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($cart as $item): ?>
                        <?php
                        $subtotal = $item['qty'] * $item['harga'];
                        $total += $subtotal;
                        ?>
                        <tr>
                            <th scope="row">
                                <div class="d-flex align-items-center">
                                    <img src="<?= base_url('foto_iklan/' . ($item['gambar'] ?? 'fruite-item-3.jpg')) ?>" class="img-fluid me-5 rounded-circle" style="width: 80px; height: 80px;" alt="">
                                </div>
                            </th>
                            <td>
                                <p class="mb-0 mt-4"><?= $item['nama'] ?></p>
                            </td>
                            <td>
                                <p class="mb-0 mt-4">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                            </td>
                            <td>
                                <div class="input-group quantity mt-4" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control form-control-sm text-center border-0" value="<?= $item['qty'] ?>" readonly>
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 mt-4">Rp <?= number_format($subtotal, 0, ',', '.') ?></p>
                            </td>
                            <td>
                                <a href="<?= site_url('widya/remove/' . $item['id']) ?>" class="btn btn-md rounded-circle bg-light border mt-4">
                                    <i class="fa fa-times text-danger"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Total -->
        <div class="row g-4 justify-content-end">
            <div class="col-8"></div>
            <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                <div class="bg-light rounded">
                    <div class="p-4">
                        <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0 me-4">Subtotal:</h5>
                            <p class="mb-0">Rp <?= number_format($total, 0, ',', '.') ?></p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-0 me-4">Shipping</h5>
                            <p class="mb-0">Flat rate: Rp 20.000</p>
                        </div>
                        <p class="mb-0 text-end">Pengiriman Jabodetabek</p>
                    </div>
                    <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                        <h5 class="mb-0 ps-4 me-4">Total</h5>
                        <p class="mb-0 pe-4">Rp <?= number_format($total + 20000, 0, ',', '.') ?></p>
                    </div>
                    <a href="<?= site_url('widya/checkout') ?>" class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4">Proceed Checkout</a>
                </div>
            </div>
        </div>
    </div>
</div>