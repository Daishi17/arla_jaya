<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1><?= $title ?></h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <?php if ($this->session->flashdata('pesan')) {
                        echo '  <div class="alert alert-success alert-dismissible">
               <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
               <h5><i class="icon fas fa-exclamation-triangle"></i> Berhasil !</h5>';
                        echo  $this->session->flashdata('pesan');
                        echo ' </div>';
                    } ?>
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">DATA PENJUALAN</h4>
                            <div class="card-header-action">
                                <a href="javascript:;" data-toggle="modal" data-target="#modal_tambah" class="btn btn-success">
                                    <i class="fas fa fa-plus"></i> Tambah
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <table id="table" class="table table-bordered">
                                    <thead class="text-center">
                                        <tr class="bg-primary">
                                            <th class="text-white">No</th>
                                            <th class="text-white">Kode Product</th>
                                            <th class="text-white">Nama Produk</th>
                                            <th class="text-white">Qty</th>
                                            <th class="text-white">Harga Satuan</th>
                                            <th class="text-white">Total Harga</th>
                                            <th class="text-white">Tanggal Penjualan</th>
                                            <th class="text-white">Platform</th>
                                            <th class="text-white">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- start modal -->
    <!-- end batas modal -->
</div>
<div class="modal fade" id="modal_tambah" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog">
        <form action="javascript:;" id="form_tambah" method="post">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">BUAT PENJUALAN</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="form-group">
                            <label for="">Produk</label>
                            <select name="id_produk" class="form-control select2">
                                <option value="">-- Pilih Produk --</option>
                                <?php foreach ($result_produk as $key => $value) { ?>
                                    <option value="<?= $value['id_produk'] ?>"><?= $value['nama_produk'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Qty</label>
                            <input type="number" name="qty_penjualan" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Tanggal Terjual</label>
                            <input type="date" name="tgl_penjualan" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Platform</label>
                            <select name="platform" class="form-control">
                                <option value="">-- Pilih Platform --</option>
                                <option value="TikTok">Tiktok</option>
                                <option value="Shopee">Shopee</option>
                                <option value="TokoPedia">TokoPedia</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary button_simpan">Save</button>
                </div>
        </form>
    </div>
</div>
</div>