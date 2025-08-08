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
                            <h4 class="text-white">EDIT PEGAWAI</h4>
                        </div>
                        <div class="card-body">
                            <form action="javascript:;" id="form_edit" method="post">
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <input type="hidden" value="<?= $row_user['id_pegawai'] ?>" name="id_pegawai" required class="form-control" placeholder="Nama Hotel...">

                                        <div class="form-group">
                                            <label for="">Nama Pegawai</label>
                                            <input type="text" value="<?= $row_user['nama_pegawai'] ?>" name="nama_pegawai" required class="form-control" placeholder="Nama Hotel...">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Telepon</label>
                                            <input type="text" value="<?= $row_user['telepone'] ?>" name="telepone" required class="form-control" placeholder="Ex: 089782010...">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Alamat</label>
                                            <textarea type="text" name="alamat" required class="form-control" placeholder="Ex: Rawakalong..."><?= $row_user['alamat'] ?></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Jabatan</label>
                                            <select name="jabatan" class="form-control" id="">
                                                <option value="<?= $row_user['jabatan'] ?>"><?= $row_user['jabatan'] ?></option>
                                                <option value="Staf">Staf</option>
                                                <option value="General Manager">General Manager</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Divisi</label>
                                            <select name="divisi" class="form-control" id="">
                                                <option value="<?= $row_user['divisi'] ?>"><?= $row_user['divisi'] ?></option>
                                                <option value="Hc & GA">Hc & GA</option>
                                                <option value="Procurement">Procurement</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Hak Akses</label>
                                            <select name="hak_akses" class="form-control" id="">
                                                <option value="<?= $row_user['hak_akses'] ?>"><?= $row_user['hak_akses'] ?></option>
                                                <option value="user">User</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="foto_schedule">Foto:</label>
                                            <input type="file" class="form-control" name="foto" id="foto">
                                            <small class="text-muted">Masukan Foto Anda.</small>
                                            <div class="mt-3 d-flex flex-wrap gap-2"><img style="width:100px;height: 100px; objectFit: cover; cursor: pointer" src="<?= base_url('foto_iklan/' . $row_user['foto']) ?>" alt=""></div>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Username</label>
                                            <input type="text" name="username" value="<?= $row_user['username'] ?>" required class="form-control" placeholder="Ex: Pramsco...">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Password</label>
                                            <input type="password" name="password" class="form-control" placeholder="Ex: ****...">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary button_simpan">Save</button>
                                    <a href="<?= base_url('sertifikasi/pegawai') ?>" class="btn btn-secondary">Kembali</a>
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