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
                            <h4 class="text-white">DATA PEGAWAI</h4>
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
                                            <th class="text-white">Nama</th>
                                            <th class="text-white">Telepon</th>
                                            <th class="text-white">Alamat</th>
                                            <th class="text-white">Divisi</th>
                                            <th class="text-white">Jabatan</th>
                                            <th class="text-white">Hak Akses</th>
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
                    <h5 class="modal-title">Tambah Pegawai</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="form-group">
                            <label for="">Nama Pegawai</label>
                            <input type="text" name="nama_pegawai" required class="form-control" placeholder="Nama Pegawai...">
                        </div>
                        <div class="form-group">
                            <label for="">Telepon</label>
                            <input type="text" name="telepone" required class="form-control" placeholder="Ex: 089782010...">
                        </div>
                        <div class="form-group">
                            <label for="">Alamat</label>
                            <textarea type="text" name="alamat" required class="form-control" placeholder="Ex: Rawakalong..."></textarea>
                        </div>
                        <div class="form-group">
                            <label for="">Jabatan</label>
                            <select name="jabatan" class="form-control" id="">
                                <option value="Staf">Staf</option>
                                <option value="General Manager">General Manager</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Divisi</label>
                            <select name="divisi" class="form-control" id="">
                                <option value="Hc & GA">Hc & GA</option>
                                <option value="Procurement">Procurement</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">Hak Akses</label>
                            <select name="hak_akses" class="form-control" id="">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="foto_schedule">Foto:</label>
                            <input type="file" class="form-control" name="foto" id="foto">
                            <small class="text-muted">Masukan Foto Anda.</small>
                            <div id="preview-container" class="mt-3 d-flex flex-wrap gap-2"></div>
                        </div>

                        <div class="form-group">
                            <label for="">Username</label>
                            <input type="text" name="username" required class="form-control" placeholder="Ex: Pramsco...">
                        </div>
                        <div class="form-group">
                            <label for="">Password</label>
                            <input type="password" name="password" required class="form-control" placeholder="Ex: ****...">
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