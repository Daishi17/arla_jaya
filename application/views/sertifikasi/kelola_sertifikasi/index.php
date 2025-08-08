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
                <div class="alert alert-warning alert-has-icon">
                    <div class="alert-icon"><i class="far fa-lightbulb"></i></div>
                    <div class="alert-body">
                        <div class="alert-title">Perhatian : </div>
                        Permintaan Perubahan Tanggal Sertifikasi Perlu Melakukan Permintaan Approve akses
                        Apabila Status Dokumen Dalam Kondisi Sudah Di Approve Anda Dapat Melakukan Pengajuan Update Data Sertifikasi Kepada Pihak Berwenang Melalui Tombol Aksi
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4 class="text-white">DATA <?= $title ?></h4>
                            <div class="card-header-action">
                                <a href="javascript:;" data-toggle="modal" data-target="#modal_tambah" class="btn btn-success">
                                    <i class="fas fa fa-plus"></i> Upload Sertifikasi
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <table id="table" class="table table-bordered">
                                    <thead class="text-center">
                                        <tr class="bg-primary">
                                            <th class="text-white">No</th>
                                            <th class="text-white">Nama Sertifikasi</th>
                                            <th class="text-white">Nomor Sertifikasi</th>
                                            <th class="text-white">Tanggal Expired</th>
                                            <th class="text-white">Penerbit Sertifikat</th>
                                            <th class="text-white">Divisi</th>
                                            <th class="text-white">Status</th>
                                            <th class="text-white" style="width:120px;">Aksi</th>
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
    <div class="modal-dialog modal-lg">
        <form action="javascript:;" id="form_tambah" method="post">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Sertifikasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nama Sertifikasi</label>
                                    <input type="text" name="nama_sertifikasi" required class="form-control" placeholder="Nama Sertifikasi...">
                                </div>
                                <div class="form-group">
                                    <label for="">Nomor Sertifikasi</label>
                                    <input type="text" name="nomor_sertifikasi" required class="form-control" placeholder="Nomor Sertifikasi...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Penerbit Sertifikasi</label>
                                    <input type="text" name="penanggung_jawab" required class="form-control" placeholder="Penerbit Sertifikasi...">
                                </div>
                                <div class="form-group">
                                    <label for="">Tanggal Terbit</label>
                                    <input type="date" name="tanggal_terbit" required class="form-control" placeholder="Tanggal Terbit Sertifikasi...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Tanggal Expired</label>
                                    <input type="date" name="tanggal_expired" required class="form-control" placeholder="Tanggal Expired Sertifikasi...">
                                </div>
                                <div class="form-group">
                                    <label for="">Kategori</label>
                                    <select name="kategori" class="form-control" id="">
                                        <option value="Perusahaan">Perusahaan</option>
                                        <option value="Personil">Personil</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="foto_schedule">File Sertifikasi:</label>
                            <input type="file" class="form-control" name="file_dokumen">
                            <small class="text-muted">Masukan File Sertifikasi Anda.</small>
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

<!-- Modal -->

</div>
<div class="modal fade" id="minta_akses" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="javascript:;" id="form_akses" method="post">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_sertifikasi_akses">
                    <div class="form-group keterangan">
                        <label for="">Keterangan</label>
                        <textarea name="keterangan_perubahan" id="" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary button_simpan simpan"></button>
                </div>
            </form>
        </div>
    </div>
</div>