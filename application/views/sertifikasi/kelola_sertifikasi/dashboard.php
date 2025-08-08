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
                <!-- <div class="alert alert-warning alert-has-icon">
                    <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
                    <div class="alert-body">
                        <div class="alert-title">Tanggal Expired Sertifikasi Belum Bisa Diupdate</div>
                        Minta Persetujuan Approve Dahulu Kepada Pihak Berwenang
                    </div>
                </div> -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">DATA <?= $title ?> SERTIFIKASI</h4>
                        </div>
                        <div class="card-body">
                            <section class="section">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                        <div class="card card-statistic-1">
                                            <div class="card-icon bg-success">
                                                <i class="far fa-user"></i>
                                            </div>
                                            <div class="card-wrap">
                                                <div class="card-header">
                                                    <h4>Total Aktif</h4>
                                                </div>
                                                <div class="card-body">
                                                    <?= $count_sertifikasi_aktif ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                        <div class="card card-statistic-1">
                                            <div class="card-icon bg-warning">
                                                <i class="far fa-newspaper"></i>
                                            </div>
                                            <div class="card-wrap">
                                                <div class="card-header">
                                                    <h4>Total Akan Habis</h4>
                                                </div>
                                                <div class="card-body">
                                                    <?= $count_sertifikasi_mau_habis ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                        <div class="card card-statistic-1">
                                            <div class="card-icon bg-danger">
                                                <i class="far fa-file"></i>
                                            </div>
                                            <div class="card-wrap">
                                                <div class="card-header">
                                                    <h4>Total Expired</h4>
                                                </div>
                                                <div class="card-body">
                                                    <?= $count_sertifikasi_expired ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <canvas id="statusLineChart" width="200" height="200"></canvas>
                                    </div>
                                    <div class="col-md-6">
                                        <canvas id="statusChart" width="200" height="200"></canvas>
                                    </div>
                                </div>
                            </section>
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