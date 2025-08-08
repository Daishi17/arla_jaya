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
                                <div class="activities">
                                    <?php
                                    $today = date('Y-m-d');
                                    $thirty_days_ahead = date('Y-m-d', strtotime('+30 days'));
                                    ?>
                                    <?php foreach ($logging as $key => $value) { ?>
                                        <?php
                                        $tanggal_expired = $value['tanggal_expired'];

                                        if ($tanggal_expired >= $thirty_days_ahead) {
                                            // Masih aman
                                            $badge_class = 'badge-success'; // Hijau
                                            $status = 'Aktif'; // Hijau
                                        } elseif ($tanggal_expired >= $today && $tanggal_expired < $thirty_days_ahead) {
                                            // Akan expired dalam 30 hari
                                            $badge_class = 'badge-warning'; // Kuning
                                            $status = 'Mau Habis'; // Hijau
                                        } else {
                                            // Sudah expired
                                            $badge_class = 'badge-danger'; // Merah
                                            $status = 'Expired'; // Hijau
                                        }
                                        ?>
                                        <div class="activity">
                                            <div class="activity-icon bg-primary text-white shadow-primary">
                                                <i class="fas fa-comment-alt"></i>
                                            </div>
                                            <div class="activity-detail" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.197) !important;">
                                                <div class="mb-2">
                                                    <span class="text-job text-primary"><?= $value['waktu_ubah'] ?></span>
                                                </div>
                                                <p>Nama Pegawai : "<?= $value['nama_pegawai'] ?>".</p>
                                                <p>Divisi : "<?= $value['divisi'] ?>".</p>
                                                <p>Jabatan : "<?= $value['jabatan'] ?>".</p>
                                                <p>Nama Sertifikasi : "<?= $value['nama_sertifikasi'] ?>".</p>
                                                <p>Nomor Sertifikasi : "<?= $value['nomor_sertifikasi'] ?>".</p>
                                                <p>Tanggal Expired Sertifikasi | Status : <?= '<span class="badge badge-sm ' . $badge_class . '">' . $tanggal_expired . ' || ' . $status . '</span>' ?></p>
                                                <br>
                                                <p>Keterangan Perubahan : </p>
                                                <p>"<?= $value['keterangan_berubah'] ?>".</p>
                                            </div>
                                        </div>
                                    <?php } ?>

                                </div>
                                <br>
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