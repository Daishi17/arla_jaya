<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1><?= $title ?></h1>
            <div class="section-header-breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-primary text-white-all">
                        <li class="breadcrumb-item"><a href="<?= base_url('sertifikasi/kelola_sertifikasi') ?>"><i class="fas fa-file-alt"></i> DATA <?= $title ?></a></li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">DATA PERUBAHAN <?= $title ?></h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="section-body">
                                    <h2 class="section-title">Hi, <?= $this->session->userdata('nama_pegawai'); ?>!</h2>
                                    <p class="section-lead">
                                        Change information about yourself on this page.
                                    </p>

                                    <div class="row mt-sm-4">
                                        <div class="col-12 col-md-12 col-lg-5">
                                            <div class="card profile-widget">
                                                <div class="profile-widget-header">
                                                    <img alt="image" src="<?= base_url('foto_iklan/') ?><?= $this->session->userdata('foto'); ?>" style="height: 100px;" class="rounded-circle profile-widget-picture">
                                                    <div class="profile-widget-items">
                                                        <div class="profile-widget-item">
                                                            <div class="profile-widget-item-label">Jumlah Sertifikat</div>
                                                            <div class="profile-widget-item-value">1</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="profile-widget-description">
                                                    <div class="profile-widget-name"><?= $this->session->userdata('nama_pegawai'); ?> <div class="text-muted d-inline font-weight-normal">
                                                            <div class="slash"></div> <?= $this->session->userdata('jabatan'); ?> / <?= $this->session->userdata('divisi'); ?>
                                                        </div>
                                                    </div>
                                                    PT Jasamarga Tollroad Maintenance merupakan anak usaha dari PT Jasa Marga (Persero) Tbk, penyedia jalan bebas hambatan terbesar di Indonesia, di mana sebesar 99,82% kepemilikannya adalah milik Jasa Marga sebagai induk Perusahaan. Dikenal bergerak dalam bidang pemeliharaan jalan tol untuk mendukung lini bisnis utama Jasa Marga terutama dalam hal pemenuhan Standar Pelayanan Minimum (SPM) jalan tol, PT Jasamarga Tollroad Maintenance memiliki kantor pusat di Jakarta.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-12 col-lg-7">
                                            <div class="card">
                                                <div class="card-header bg-primary">
                                                    <h4 class="text-white">EDIT PROFILE</h4>
                                                </div>
                                                <div class="card-body">
                                                    <form action="javascript:;" id="form_edit" method="post">
                                                        <div class="modal-body">
                                                            <div class="container-fluid">
                                                                <input type="hidden" value="<?= $row_user['id_pegawai'] ?>" name="id_pegawai" required class="form-control" placeholder="Nama Hotel...">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="">Nama Pegawai</label>
                                                                            <input type="text" value="<?= $row_user['nama_pegawai'] ?>" name="nama_pegawai" required class="form-control" placeholder="Nama Hotel...">
                                                                        </div>
                                                                        <div class="form-group">
                                                                            <label for="">Telepon</label>
                                                                            <input type="text" value="<?= $row_user['telepone'] ?>" name="telepone" required class="form-control" placeholder="Ex: 089782010...">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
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
                                                                    </div>
                                                                    <div class="col-md-6">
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
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="">Password</label>
                                                                            <input type="password" name="password" class="form-control" placeholder="Ex: ****...">
                                                                        </div>

                                                                        <div class="form-group">
                                                                            <label for="">Username</label>
                                                                            <input type="text" name="username" value="<?= $row_user['username'] ?>" required class="form-control" placeholder="Ex: Pramsco...">
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label for="foto_schedule">Foto:</label>
                                                                        <input type="file" class="form-control" name="foto" id="foto">
                                                                        <small class="text-muted">Masukan Foto Anda.</small>
                                                                        <div class="mt-3 d-flex flex-wrap gap-2"><img style="width:100px;height: 100px; objectFit: cover; cursor: pointer" src="<?= base_url('foto_iklan/' . $row_user['foto']) ?>" alt=""></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary button_simpan">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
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