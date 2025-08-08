<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1><?= $title ?></h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">EDIT PRODUCT</h4>
                        </div>
                        <div class="card-body">
                            <form action="javascript:;" id="form_edit" method="post">
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <input type="hidden" value="<?= $row_produk['id_produk'] ?>" name="id_produk" required class="form-control" placeholder="Nama Kamar...">
                                        <div class="form-group">
                                            <label for="">Nama Produk</label>
                                            <input type="text" name="nama_produk" value="<?= $row_produk['nama_produk'] ?>" required class="form-control" placeholder="Nama Produk">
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
                                            <input type="text" name="ukuran" value="<?= $row_produk['ukuran'] ?>" required class="form-control" placeholder="Ukuran Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Warna</label>
                                            <input type="text" name="warna" value="<?= $row_produk['warna'] ?>" required class="form-control" placeholder="Warna Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Satuan</label>
                                            <input type="text" name="satuan" value="<?= $row_produk['satuan'] ?>" required class="form-control" placeholder="Satuan Produk">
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
                                            <input type="text" id="harga_modal_produk" name="harga_modal_produk" value="<?= $row_produk['harga_modal_produk'] ?>" required class="form-control" placeholder="Harga Modal Produk">
                                            <input type="text" id="harga_modal" value="<?= "Rp " . number_format($row_produk['harga_modal_produk'], 2, ',', '.') ?>" name="harga_modal" style="float: inline-end;width:200px;" class="form-control" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="">Harga Jual</label>
                                            <input type="text" id="harga_produk" name="harga_produk" value="<?= $row_produk['harga_produk'] ?>" required class="form-control" placeholder="Harga Produk">
                                            <input type="text" id="harga" value="<?= "Rp " . number_format($row_produk['harga_produk'], 2, ',', '.') ?>" class="form-control" style="float: inline-end;width:200px;" readonly>
                                        </div>


                                        <div class="form-group">
                                            <label for="">Qty</label>
                                            <input type="text" name="qty" value="<?= $row_produk['qty'] ?>" required class="form-control" placeholder="Qty Produk">
                                        </div>

                                        <div class="form-group">
                                            <label for="">Tanggal Persediaan</label>
                                            <input type="date" name="tanggal_masuk" value="<?= $row_produk['tanggal_masuk'] ?>" required class="form-control" placeholder="Tanggal Persediaan">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Icon</label>
                                            <input type="file" onchange="readURL(this)" name="gambar" class="form-control" placeholder="" aria-describedby="helpId">
                                            <center>
                                                <br>
                                                <img style="width: 200px;" class="image_view" src="<?= base_url('gambar/') . $row_produk['gambar'] ?>" alt="your image" />
                                            </center>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary button_simpan">Save</button>
                                    <a href="<?= base_url('master/product') ?>" class="btn btn-secondary">Kembali</a>
                                </div>
                            </form>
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