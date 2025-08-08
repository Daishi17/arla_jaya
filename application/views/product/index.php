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
                            <h4 class="text-white">DATA PRODUK</h4>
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
<div class="modal fade" id="modal_tambah" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog">
        <form action="javascript:;" id="form_tambah" method="post">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">

                        <div class="form-group">
                            <label for="">Nama Produk</label>
                            <input type="text" name="nama_produk" required class="form-control" placeholder="Nama Produk">
                        </div>

                        <div class="form-group">
                            <label for="">Jenis Produk</label>
                            <select name="jenis_produk" class="form-control">
                                <option value="Kaos">Kaos</option>
                                <option value="Kemeja">Kemeja</option>
                                <option value="Tas">Tas</option>
                                <option value="Sweater">Sweater</option>
                                <option value="Hoodie">Hoodie</option>
                                <option value="Topi">Topi</option>
                                <option value="Celana">Celana</option>
                                <option value="Sepatu">Sepatu</option>
                                <option value="Jeans">Jeans</option>
                                <option value="Kaos Kaki">Kaos Kaki</option>
                                <option value="Jaket">Jaket</option>
                                <option value="Jersey">Jersey</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Ukuran</label>
                            <input type="text" name="ukuran" required class="form-control" placeholder="Ukuran Produk">
                        </div>

                        <div class="form-group">
                            <label for="">Warna</label>
                            <input type="text" name="warna" required class="form-control" placeholder="Warna Produk">
                        </div>

                        <div class="form-group">
                            <label for="">Satuan</label>
                            <input type="text" name="satuan" required class="form-control" placeholder="Satuan Produk">
                        </div>

                        <div class="form-group">
                            <label for="">Lokasi Produk</label>
                            <select name="lokasi" class="form-control">
                                <option value="Gudang A">Gudang A</option>
                                <option value="Gudang B">Gudang B</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Harga Modal</label>
                            <input type="text" id="harga_modal_produk" name="harga_modal_produk" required class="form-control" placeholder="Harga Modal Produk">
                            <input type="text" id="harga_modal" name="harga_modal" style="float: inline-end;width:200px;" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="">Harga Jual</label>
                            <input type="text" id="harga_produk" name="harga_produk" required class="form-control" placeholder="Harga Produk">
                            <input type="text" id="harga" name="harga" style="float: inline-end;width:200px;" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="">Qty</label>
                            <input type="text" name="qty" required class="form-control" placeholder="Qty Produk">
                        </div>

                        <div class="form-group">
                            <label for="">Tanggal Persediaan</label>
                            <input type="date" name="tanggal_masuk" required class="form-control" placeholder="Tanggal Persediaan">
                        </div>

                        <div class="form-group">
                            <label for="">Gambar Produk</label>
                            <input type="file" onchange="readURL(this)" name="gambar" accept="image/*" class="form-control" placeholder="" aria-describedby="helpId">
                            <center>
                                <br>
                                <img style="width: 200px;" class="image_view" src="<?= base_url('assets/image/vire.jpg') ?>" alt="your image" />
                            </center>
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