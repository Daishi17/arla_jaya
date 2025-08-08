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
                            <h4 class="text-white">DATA PRODUK KELUAR</h4>
                            <div class="card-header-action">
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="javascript:;" id="form_tambah" method="post">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Kode Produk</label>
                                                <input type="text" name="kode_produk" onchange="postdata()" class="form-control" placeholder="Kode Produk">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Nama Produk</label>
                                                <input type="text" readonly name="nama_produk" class="form-control" placeholder="Produk">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Ukuran</label>
                                                <input type="text" readonly name="ukuran" class="form-control" placeholder="Ukuran Produk">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Jenis Produk</label>
                                                <input type="text" readonly name="jenis_produk" class="form-control" placeholder="Jenis Produk">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Lokasi</label>
                                                <input type="text" readonly name="lokasi" class="form-control" placeholder="Lokasi">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Total Keluar</label>
                                                <input type="text" readonly name="qty_keluar" class="form-control" placeholder="Total Keluar">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <img style="width: 200px;" class="image_view" src="" alt="your image" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <div class="row">
                                <table id="table_keluar" class="table table-bordered">
                                    <thead class="text-center">
                                        <tr class="bg-primary">
                                            <th class="text-white">No</th>
                                            <th class="text-white">Kode Product</th>
                                            <th class="text-white">Nama Produk</th>
                                            <th class="text-white">Jenis Produk</th>
                                            <th class="text-white">Harga Modal</th>
                                            <th class="text-white">Harga Jual</th>
                                            <th class="text-white">Qty</th>
                                            <th class="text-white">Qrcode</th>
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
</div>