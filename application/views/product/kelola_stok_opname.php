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
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">STOK OPNAME PRODUCT</h4>
                        </div>
                        <div class="card-body">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    PRIODE STOK OPNAME
                                </div>
                                <div class="card-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-4">
                                                Tanggal Stok Opname
                                            </div>
                                            <div class="col-md-4">
                                                : <label for=""><?= date('d F Y', strtotime($row_sop['tanggal_stok_opname'])); ?></label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                Tanggal Mulai Stok Opname
                                            </div>
                                            <div class="col-md-4">
                                                : <label for=""><?= date('d F Y', strtotime($row_sop['mulai_stok_opname'])); ?></label>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                Tanggal Selesai Stok Opname
                                            </div>
                                            <div class="col-md-4">
                                                : <label for=""><?= date('d F Y', strtotime($row_sop['selesai_stok_opname'])); ?></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    KELOLA PRODUK
                                </div>
                                <div class="card-body">
                                    <div class="container-fluid">
                                        <input type="hidden" value="<?= $row_sop['id_stok_opname'] ?>" name="id_stok_opname" required class="form-control" placeholder="Nama Kamar...">
                                        <div class="form-group">
                                            <label for="">Produk</label>
                                            <select name="id_produk" onchange="pilih_produk()" class="form-control select2">
                                                <option value="">-- Pilih Produk --</option>
                                                <?php foreach ($result_produk as $key => $value) { ?>
                                                    <option value="<?= $value['id_produk'] ?>"><?= $value['nama_produk'] ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="result_produk_data" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Nama Produk</label>
                                                        <input readonly type="text" name="nama_produk" class="form-control" placeholder="Nama Produk">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Jenis Produk</label>
                                                        <input readonly type="text" name="jenis_produk" class="form-control" placeholder="Jenis Produk">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Ukuran</label>
                                                        <input readonly type="text" name="ukuran" class="form-control" placeholder="Ukuran Produk">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Warna</label>
                                                        <input readonly type="text" name="warna" class="form-control" placeholder="Warna Produk">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Satuan</label>
                                                        <input readonly type="text" name="satuan" class="form-control" placeholder="Satuan Produk">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Harga</label>
                                                        <input type="text" readonly id="harga_produk" name="harga_produk" class="form-control" placeholder="Harga Produk">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="">Lokasi</label>
                                                        <input readonly type="text" name="lokasi" class="form-control" placeholder="Lokasi">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <img id="imageSatuan" style="width: 250px;" src="" alt="Image Satuan">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br><br>
                            <div class="card result_produk_data" style="display: none;">
                                <div class="card-header bg-info text-white">
                                    Form Stok Opname
                                </div>
                                <div class="card-body">
                                    <form action="javascript:;" id="tambah_detail_stok_opname" method="post">
                                        <input type="hidden" name="id_produk_form">
                                        <input type="hidden" name="id_stok_opname" value="<?= $row_sop['id_stok_opname'] ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Total Tersedia</label>
                                                    <input type="text" readonly name="qty_awal_stok_opname" class="form-control" placeholder="Qty Total Tersedia">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Total Fisik</label>
                                                    <input type="text" name="qty_fisik_stok_opname" class="form-control" placeholder="Qty Total Fisik">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="">Deksripsi</label>
                                                    <textarea name="deskripsi" id="" class="form-control"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary button_simpan">Save</button>
                                            <a href="<?= base_url('master/stok_opname') ?>" class="btn btn-secondary">Kembali</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <br><br>
                            <div class="card">
                                <div class="card-header bg-danger text-white">
                                    Table Result Stok Opname
                                </div>

                                <div class="card-body">
                                    <div class="row">
                                        <table id="table_detail_stok_opname" class="table table-bordered">
                                            <thead class="text-center">
                                                <tr class="bg-primary">
                                                    <th class="text-white">No</th>
                                                    <th class="text-white">Kode Product</th>
                                                    <th class="text-white">Nama Produk</th>
                                                    <th class="text-white">Qty Awal</th>
                                                    <th class="text-white">Qty Fisik</th>
                                                    <th class="text-white">Qty Selisih</th>
                                                    <th class="text-white">Status</th>
                                                    <th class="text-white">Deskripsi</th>
                                                    <th class="text-white">Aksi</th>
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
            </div>
        </div>
    </section>
    <!-- start modal -->
    <!-- end batas modal -->

</div>
</div>