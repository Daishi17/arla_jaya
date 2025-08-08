<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>DASHBOARD</h1>
        </div>
        <div class="section-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <div class="card-header-action">
                                DASHBOARD
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="javascript:;" onclick="bukaModalAksi('schedule')">
                                        <div class="card bg-light" style="box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.2); border-radius: 10px;">
                                            <figure>
                                                <img src="<?= base_url('assets/iconku/calendar.gif') ?>" class="img-fluid rounded" alt="KMS" style="width: auto;">
                                                <figcaption>
                                                    <center>
                                                        <h5 class="mt-2">Schedule</h5>
                                                    </center>
                                                </figcaption>
                                            </figure>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="javascript:;" onclick="bukaModalAksi('kategori')">
                                        <div class="card bg-light" style="box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.2); border-radius: 10px;">
                                            <figure>
                                                <img src="<?= base_url('assets/iconku/kategori.gif') ?>" class="img-fluid rounded" alt="KMS" style="width: auto;">
                                                <figcaption>
                                                    <center>
                                                        <h5 class="mt-2">Category</h5>
                                                    </center>
                                                </figcaption>
                                            </figure>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="javascript:;" onclick="bukaModalAksi('annalis')">
                                        <div class="card bg-light" style="box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.2); border-radius: 10px;">
                                            <figure>
                                                <img src="<?= base_url('assets/iconku/meeting.gif') ?>" class="img-fluid rounded" alt="KMS" style="width: auto;">
                                                <figcaption>
                                                    <center>
                                                        <h5 class="mt-2">Project Analysis</h5>
                                                    </center>
                                                </figcaption>
                                            </figure>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <div class="modal fade" id="modal_tambah_agenda" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="javascript:;" id="form_tambah_agenda" method="post">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Buat Agenda</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <div class="form-group">
                                <label for="kategori">Kategori</label>
                                <select required name="id_kategori" id="kategori" class="form-control">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $value) { ?>
                                        <option value="<?= $value['id_kategori'] ?>"><?= $value['nama_kategori'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="sub_kategori">Sub Kategori</label>
                                <select required name="id_sub_kategori" id="sub_kategori" class="form-control">
                                    <option value="">-- Pilih Sub Kategori --</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="">Quadrant</label>
                                <select required name="quadrant" class="form-control" id="">
                                    <option value="Q1">Q1 || Urgent, Important</option>
                                    <option value="Q2">Q2 || Urgent, Not Important</option>
                                    <option value="Q3">Q3 || Not Urgent, Important</option>
                                    <option value="Q4">Q4 || Not Urgent, Not Important</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Agenda</label>
                                <textarea type="text" name="agenda" required class="form-control" placeholder="Ex: Isi Agenda..."></textarea>
                            </div>
                            <div class="form-group">
                                <label>Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Waktu Mulai</label>
                                <input type="text" id="waktu_mulai" name="waktu_mulai" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Waktu Selesai</label>
                                <input type="text" id="waktu_selesai" name="waktu_selesai" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="">Peserta SS AMTD</label>
                                <select id="select_peserta" class="form-control">
                                    <option value="">-- Pilih Peserta --</option>
                                    <?php foreach ($pegawai as $key => $value) { ?>
                                        <option value="<?= $value['id_pegawai'] ?>"><?= $value['nama_pegawai'] ?></option>
                                    <?php } ?>
                                </select>
                                <button type="button" class="btn btn-success mt-2" id="tambah_peserta">Tambah Peserta</button>
                            </div>
                            <ul id="list_peserta" class="mt-2"></ul>
                            <input type="hidden" name="peserta_terpilih" id="peserta_terpilih">

                            <div class="form-group">
                                <label for="">Peserta Lain</label>
                                <input type="text" id="select_peserta_lain" class="form-control">
                                <button type="button" class="btn btn-success mt-2" id="tambah_peserta_lain">Tambah Peserta</button>
                            </div>
                            <ul id="list_peserta_lain" class="mt-2"></ul>
                            <input type="hidden" name="peserta_lain_terpilih" id="peserta_lain_terpilih">

                            <div class="form-group">
                                <label for="warna_agenda">Warna Agenda</label>
                                <input type="color" name="warna_agenda" id="warna_agenda" class="form-control" value="">
                                <div id="preview_warna" style="margin-top: 10px; width: 100px; height: 30px;  border-radius: 5px; background-color:rgb(227, 199, 109);"></div>
                            </div>
                            <div class="form-group">
                                <label for="text_agenda">Warna Text</label>
                                <input type="color" name="text_agenda" id="text_agenda" class="form-control" value="">
                                <div id="preview_warna_text" style="margin-top: 10px; width: 100px; height: 30px; border-radius: 5px; background-color:rgb(227, 199, 109);"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary button_simpan">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="eventModalEdit" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="javascript:;" id="form_edit_agenda" method="post">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Detail Pengajuan Agenda</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container-fluid">
                            <input type="hidden" name="id_schedule_edit">
                            <div class="form-group">
                                <label for="id_kategori2">Kategori</label>
                                <select required name="id_kategori" id="id_kategori2" class="form-control">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $value) { ?>
                                        <option value="<?= $value['id_kategori'] ?>"><?= $value['nama_kategori'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="id_sub_kategori2">Sub Kategori</label>
                                <select required name="id_sub_kategori" id="id_sub_kategori2" class="form-control">
                                    <option value="">-- Pilih Sub Kategori --</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="">Quadrant</label>
                                <select required name="quadrant" class="form-control" id="">
                                    <option value="Q1">Q1 || Urgent, Important</option>
                                    <option value="Q2">Q2 || Urgent, Not Important</option>
                                    <option value="Q3">Q3 || Not Urgent, Important</option>
                                    <option value="Q4">Q4 || Not Urgent, Not Important</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Agenda</label>
                                <textarea type="text" name="agenda" required class="form-control" placeholder="Ex: Isi Agenda..."></textarea>
                            </div>
                            <div class="form-group">
                                <label>Lokasi</label>
                                <input type="text" name="lokasi" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label for="">Peserta SS AMTD</label>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                    </tr>
                                </thead>
                                <tbody id="table_perserta_terpilih2">
                                </tbody>
                            </table>
                            <div class="form-group">
                                <label for="">Peserta Lain</label>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                    </tr>
                                </thead>
                                <tbody id="table_perserta_terpilih_lain2">
                                </tbody>
                            </table>
                            <div class="form-group">
                                <label for="warna_agenda">Warna Agenda</label>
                                <input type="color" name="warna_agenda" id="warna_agenda" class="form-control" value="">
                                <div id="preview_warna" style="margin-top: 10px; width: 100px; height: 30px;  border-radius: 5px; background-color:rgb(227, 199, 109);"></div>
                            </div>
                            <div class="form-group">
                                <label for="text_agenda">Warna Text</label>
                                <input type="color" name="text_agenda" id="text_agenda" class="form-control" value="">
                                <div id="preview_warna_text" style="margin-top: 10px; width: 100px; height: 30px; border-radius: 5px; background-color:rgb(227, 199, 109);"></div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>