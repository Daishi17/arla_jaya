<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1><?= $title ?></h1>
            <div class="section-header-breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-primary text-white-all">
                        <li class="breadcrumb-item"><a href="<?= base_url('sertifikasi/kelola_sertifikasi') ?>"><i class="fas fa-file-alt"></i> DATA SERTIFIKASI</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-list"></i> <?= $title ?></li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">DETAIL SERTIFIKASI</h4>
                        </div>
                        <div class="card-body">
                            <form action="javascript:;" id="form_edit" method="post">
                                <div class="container-fluid">
                                    <input type="hidden" name="id_sertifikasi" value="<?= $row_sertifikasi['id_sertifikasi'] ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Nama Sertifikasi</label>
                                                <input type="text" readonly name="nama_sertifikasi" value="<?= $row_sertifikasi['nama_sertifikasi'] ?>" required class="form-control" placeholder="Nama Sertifikasi...">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Nomor Sertifikasi</label>
                                                <input type="text" readonly name="nomor_sertifikasi" value="<?= $row_sertifikasi['nomor_sertifikasi'] ?>" required class="form-control" placeholder="Nomor Sertifikasi...">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Penerbit Sertifikasi</label>
                                                <input type="text" readonly name="penanggung_jawab" value="<?= $row_sertifikasi['penanggung_jawab'] ?>" required class="form-control" placeholder="Penerbit Sertifikasi...">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Kategori</label>
                                                <select name="kategori" readonly class="form-control" id="">
                                                    <option value="<?= $row_sertifikasi['kategori'] ?>"><?= $row_sertifikasi['kategori'] ?></option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Tanggal Expired</label>
                                                <input type="date" readonly name="tanggal_expired" value="<?= $row_sertifikasi['tanggal_expired'] ?>" required class="form-control" placeholder="Tanggal Expired Sertifikasi...">
                                            </div>
                                            <?php
                                            $tanggal_expired = strtotime($row_sertifikasi['tanggal_expired']);
                                            $hari_ini = strtotime(date('Y-m-d'));
                                            $selisih_hari = ceil(($tanggal_expired - $hari_ini) / 86400); // 86400 detik per hari
                                            ?>

                                            <div class="form-group">
                                                <label for="">Countdown Expired Sertifikasi</label> <br>
                                                <?php if ($selisih_hari > 14) { ?>
                                                    <span class="badge badge-success">Approve</span>
                                                <?php } elseif ($selisih_hari == 14) { ?>
                                                    <span class="badge badge-warning">Sertifikasi Expired: 2 minggu lagi</span>
                                                <?php } elseif ($selisih_hari == 7) { ?>
                                                    <span class="badge badge-warning">Sertifikasi Expired: 1 minggu lagi</span>
                                                <?php } elseif ($selisih_hari <= 6 && $selisih_hari > 1) { ?>
                                                    <span class="badge badge-warning">Sertifikasi Expired: <?= $selisih_hari ?> hari lagi</span>
                                                <?php } elseif ($selisih_hari == 1) { ?>
                                                    <span class="badge badge-danger">Sertifikasi Expired: Besok expired</span>
                                                <?php } elseif ($selisih_hari == 0) { ?>
                                                    <span class="badge badge-danger">Expired hari ini</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-dark">Sertifikasi Expired</span>
                                                <?php } ?>
                                                <span id="countdownTimer" class="badge badge-info">Memuat...</span>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Tanggal Terbit</label>
                                                <input type="date" readonly name="tanggal_terbit" value="<?= $row_sertifikasi['tanggal_terbit'] ?>" required class="form-control" placeholder="Tanggal Terbit Sertifikasi...">
                                            </div>
                                            <div class="form-group">
                                                <label for="">Status</label> <br>
                                                <?php if ($row_sertifikasi['status_permintaan'] == 1) { ?>
                                                    <span class="badge badge-warning">Pemeriksaan</span>
                                                <?php } else { ?>
                                                    <span class="badge badge-success">Approve</span>
                                                <?php }
                                                ?>
                                            </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Preview Sertifikasi:</label><br>
                                                <?php
                                                $file = $row_sertifikasi['file_dokumen'];
                                                $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION)); // lowercase agar konsisten
                                                ?>
                                                <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])): ?>
                                                    <img src="<?= base_url('foto_iklan/' . $file) ?>" alt="Preview Gambar" style="max-width:300px; border:1px solid #ccc;">
                                                <?php elseif ($ext === 'pdf'): ?>
                                                    <iframe src="<?= base_url('foto_iklan/' . $file) ?>" width="100%" height="500px" style="border:1px solid #ccc;"></iframe>
                                                <?php else: ?>
                                                    <p class="text-muted">File tidak dapat dipreview. <a href="<?= base_url('foto_iklan/' . $file) ?>" target="_blank">Download file</a>.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <a href="<?= base_url('sertifikasi/kelola_sertifikasi') ?>" class="btn btn-secondary">Kembali</a>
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