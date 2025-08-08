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
                            <h4 class="text-white">EDIT LAYANAN</h4>
                        </div>
                        <div class="card-body">
                            <form action="javascript:;" id="form_edit" method="post">
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <input type="hidden" value="<?= $row_user['id_layanan'] ?>" name="id_layanan" required class="form-control" placeholder="Nama Hotel...">

                                        <div class="form-group">
                                            <label for="">Deskripsi</label>
                                            <input type="text" value="<?= $row_user['deskripsi'] ?>" name="deskripsi" required class="form-control" placeholder="Nama Layanan...">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Sub Deskripsi</label>
                                            <textarea name="sub_deskripsi" id="sub_deskripsi" class="form-control summernote"><?= $row_user['sub_deskripsi'] ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="foto_schedule">Foto:</label>
                                            <input type="file" class="form-control" name="foto" id="foto">
                                            <small class="text-muted">Masukan Foto Anda.</small>
                                            <div class="mt-3 d-flex flex-wrap gap-2"><img style="width:100px;height: 100px; objectFit: cover; cursor: pointer" src="<?= base_url('foto_iklan/' . $row_user['foto']) ?>" alt=""></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary button_simpan">Save</button>
                                    <a href="<?= base_url('arla/layanan_kami') ?>" class="btn btn-secondary">Kembali</a>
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