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
                                        <input type="hidden" value="<?= $row_user['id_banner'] ?>" name="id_banner" required class="form-control" placeholder="Nama Hotel...">
                                        <div class="form-group">
                                            <label for="">Status Banner</label>
                                            <select name="status_banner" id="" class="form-control">
                                                <option value="<?= $row_user['status_banner'] ?>"><?= $row_user['status_banner'] ?></option>
                                                <option value="Banner Slide">Banner Slide</option>
                                                <option value="Banner Kanan">Banner Kanan</option>
                                            </select>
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
                                    <a href="<?= base_url('arla/banner') ?>" class="btn btn-secondary">Kembali</a>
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