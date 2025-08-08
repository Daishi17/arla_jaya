<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <input type="hidden" value="<?= $row_sop['id_stok_opname'] ?>" name="id_stok_opname_detail" required class="form-control" placeholder="Nama Kamar...">
            <h1><?= $title ?></h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            Laporan Result Stok Opname
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <table id="table_detail_stok_opname" class="table table-bordered">
                                    <thead class="text-center">
                                        <tr class="bg-primary">
                                            <th class="text-white">No</th>
                                            <th class="text-white">Kode Product</th>
                                            <th class="text-white">Nama Produk</th>
                                            <th class="text-white">Ukuran</th>
                                            <th class="text-white">Warna</th>
                                            <th class="text-white">Qty Awal</th>
                                            <th class="text-white">Qty Fisik</th>
                                            <th class="text-white">Qty Selisih</th>
                                            <th class="text-white">Status</th>
                                            <th class="text-white">Deskripsi</th>
                                            <th class="text-white">Lokasi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <a href="<?= base_url('master/stok_opname') ?>" class="btn btn-secondary">Kembali</a>

                </div>
            </div>
        </div>
    </section>
    <!-- start modal -->
    <!-- end batas modal -->

</div>
</div>