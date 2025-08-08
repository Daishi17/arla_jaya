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
                            <h4 class="text-white">DETAIL PRODUK</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <input type="hidden" value="<?= $row_produk['id_produk'] ?>" name="id_produk" required class="form-control" placeholder="Nama Kamar...">
                                        <div class="form-group">
                                            <label for="">Nama Produk</label>
                                            <input type="text" name="nama_produk" value="<?= $row_produk['nama_produk'] ?>" readonly required class="form-control" placeholder="Nama Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Jenis Produk</label>
                                            <select name="jenis_produk" class="form-control">
                                                <option value="<?= $row_produk['jenis_produk'] ?>"><?= $row_produk['jenis_produk'] ?></option>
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
                                            <input type="text" name="ukuran" readonly value="<?= $row_produk['ukuran'] ?>" required class="form-control" placeholder="Ukuran Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Warna</label>
                                            <input type="text" name="warna" readonly value="<?= $row_produk['warna'] ?>" required class="form-control" placeholder="Warna Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Satuan</label>
                                            <input type="text" name="satuan" readonly value="<?= $row_produk['satuan'] ?>" required class="form-control" placeholder="Satuan Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Lokasi Produk</label>
                                            <select name="lokasi" class="form-control">
                                                <option value="<?= $row_produk['lokasi'] ?>"><?= $row_produk['lokasi'] ?></option>
                                                <option value="Gudang A">Kaos</option>
                                                <option value="Gudang B">Kemeja</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="">Harga Modal</label>
                                            <input type="text" id="harga_modal_produk" readonly name="harga_modal_produk" value="<?= $row_produk['harga_modal_produk'] ?>" required class="form-control" placeholder="Harga_modal Produk">
                                            <input type="text" id="harga_modal" value="<?= "Rp " . number_format($row_produk['harga_modal_produk'], 2, ',', '.') ?>" class="form-control" style="float: inline-end;width:200px;" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="">Harga Jual</label>
                                            <input type="text" id="harga_produk" readonly name="harga_produk" value="<?= $row_produk['harga_produk'] ?>" required class="form-control" placeholder="Harga Produk">
                                            <input type="text" id="harga" value="<?= "Rp " . number_format($row_produk['harga_produk'], 2, ',', '.') ?>" class="form-control" style="float: inline-end;width:200px;" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="">Qty</label>
                                            <input type="text" name="qty" readonly value="<?= $row_produk['qty'] ?>" required class="form-control" placeholder="Qty Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Tanggal Persediaan</label>
                                            <input type="date" readonly name="tanggal_masuk" value="<?= $row_produk['tanggal_masuk'] ?>" required class="form-control" placeholder="Tanggal Persediaan">
                                        </div>
                                        <div class="form-group">
                                            <img style="width: 500px;" class="image_view" src="<?= base_url('gambar/') . $row_produk['gambar'] ?>" alt="your image" />
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="<?= base_url('master/product') ?>" class="btn btn-secondary">Kembali</a>
                                    </div>
                                </div>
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
<div class="modal fade" id="modal_tambah_component" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= base_url('master/update_produk_component') ?>" enctype="multipart/form-data" method="post">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">DETAIL PRODUK</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <input type="hidden" name="id_product" value="<?= $row_produk['id_product'] ?>">
                        <div class="form-group">
                            <label for="">Nama Component</label>
                            <input type="text" name="judul" required class="form-control" placeholder="Nama Component...">
                        </div>
                        <div class="form-group">
                            <label for="">Keterangan Component</label>
                            <input type="text" name="isi" required class="form-control" placeholder="Keterangan Component...">
                        </div>
                        <div class="form-group">
                            <label for="">Guide Component</label>
                            <input type="file" onchange="readURL(this)" name="gambar_component" accept="pdf/*" class="form-control" placeholder="" aria-describedby="helpId">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data--bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary button_simpan">Save</button>
                </div>
        </form>
    </div>
</div>
<div class="modal fade" id="modal_tambah_detail_product" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= base_url('master/update_fungsionalitas_image_produk') ?>" enctype="multipart/form-data" method="post">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">DETAIL PRODUK</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <input type="hidden" name="id_product" value="<?= $row_produk['id_product'] ?>">
                        <div class="form-group">
                            <label for="">Keterangan Produk</label>
                            <input type="text" name="isi_fungsionalitas_image" required class="form-control" placeholder="Keterangan Product...">
                        </div>
                        <div class="form-group">
                            <label for="">Gambar Produk</label>
                            <input type="file" onchange="readURL(this)" name="gambar_fungsionalitas" accept="image/*" class="form-control" placeholder="" aria-describedby="helpId">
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