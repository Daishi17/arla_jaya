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

                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-primary">
                                    <i class="far fa-file"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <label style="font-size:12px;">Total Pcs </label>
                                    </div>
                                    <div class="card-body">
                                        <label for="" style="font-size:12px;" class="total_qty"></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-warning">
                                    <i class="fa fa-credit-card text-white" aria-hidden="true"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <label style="font-size:12px;">Total Modal </label>
                                    </div>
                                    <div class="card-body">
                                        <span style="font-size:11px;" class="total_harga_modal_all"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-info">
                                    <i class="fa fa-credit-card text-white" aria-hidden="true"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <label style="font-size:12px;">Total Penjualan </label>
                                    </div>
                                    <div class="card-body">
                                        <span style="font-size:11px;" class="tota_harga"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                            <div class="card card-statistic-1">
                                <div class="card-icon bg-success">
                                    <i class="fa fa-credit-card text-white" aria-hidden="true"></i>
                                </div>
                                <div class="card-wrap">
                                    <div class="card-header">
                                        <label style="font-size:12px;">Fee</label>
                                    </div>
                                    <div class="card-body">
                                        <span style="font-size:11px;" class="total_fee_all"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">DATA LAPORAN PENJUALAN</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Cari Kode Produk: </label>
                                    <select name="kode_produk" class="form-control select2">
                                        <option value="">-- Pilih --</option>
                                        <?php foreach ($result_produk as $key => $value) { ?>
                                            <option value="<?= $value['kode_produk'] ?>"><?= $value['kode_produk'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Platform: </label>
                                    <select name="platform" class="form-control">
                                        <option value="">-- Pilih Platform --</option>
                                        <option value="TikTok">Tiktok</option>
                                        <option value="Shopee">Shopee</option>
                                        <option value="TokoPedia">TokoPedia</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Tanggal Mulai: </label>
                                    <input type="date" name="tgl_mulai" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label>Tanggal Selesai: </label>
                                    <input type="date" name="tgl_selesai" class="form-control">
                                </div>
                                <center>
                                    <button style="margin-top: 20px;width:300px;" id="btn_search" class="btn btn-primary">Cari</button>
                                </center>
                                <!-- Tombol Submit untuk pencarian -->


                                <br><br><br><br>
                                <table id="table" class="table table-bordered">
                                    <thead class="text-center" style="font-size: 12px;">
                                        <tr class="bg-primary">
                                            <th class="text-white">No</th>
                                            <th class="text-white">Kode Product</th>
                                            <th class="text-white">Nama Produk</th>
                                            <th class="text-white">Qty</th>
                                            <th class="text-white">Harga Modal</th>
                                            <th class="text-white">Harga Jual</th>
                                            <th class="text-white">Total Fee</th>
                                            <th class="text-white">Tanggal Penjualan</th>
                                            <th class="text-white">Platform</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center" style="font-size: 10px;">
                                    </tbody>
                                    <tfoot style="color: black;font-size:11px;">
                                        <tr style="color: black;">
                                            <th class="text-black text-center" style="color: black;"></th>
                                            <th class="text-black text-center"></th>
                                            <th class="text-black text-center"></th>
                                            <th class="text-black text-center" style="color: black;"></th>
                                            <th class="text-black text-center" style="color: black;"></th>
                                            <th class="text-black text-center" style="color: black;"></th>
                                            <th class="text-black text-center" style="color: black;"></th>
                                            <th class="text-black text-center"></th>
                                            <th class="text-black text-center"></th>
                                        </tr>
                                    </tfoot>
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
</div>