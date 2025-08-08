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
                            <h4 class="text-white">EDIT BANNER</h4>
                        </div>
                        <div class="card-body">
                            <form action="javascript:;" id="form_edit" method="post">
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <input type="hidden" value="<?= $row_produk['id_banner_detail'] ?>" name="id_banner_detail" required class="form-control" placeholder="Nama Kamar...">
                                        <div class="form-group">
                                            <label for="">Keterangan</label>
                                            <input type="text" value="<?= $row_produk['judul'] ?>" name="judul" required class="form-control" placeholder="Nama Kamar...">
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
                                    <a href="<?= base_url('master/banner') ?>" class="btn btn-secondary">Kembali</a>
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