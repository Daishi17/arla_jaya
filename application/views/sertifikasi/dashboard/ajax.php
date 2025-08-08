<script>
    let pesertaTerpilih = [];
    let pesertaLainTerpilih = [];

    document.getElementById("tambah_peserta").addEventListener("click", function() {
        let selectBox = document.getElementById("select_peserta");
        let listPeserta = document.getElementById("list_peserta");
        let selectedOption = selectBox.options[selectBox.selectedIndex];

        if (selectedOption.value !== "" && !pesertaTerpilih.includes(selectedOption.value)) {
            pesertaTerpilih.push(selectedOption.value);

            let listItem = document.createElement("li");
            listItem.setAttribute("data-id", selectedOption.value);
            listItem.classList.add("list-group-item", "d-flex", "justify-content-between", "align-items-center");

            let textSpan = document.createElement("span");
            textSpan.textContent = selectedOption.text;

            let removeBtn = document.createElement("button");
            removeBtn.innerHTML = '<i class="fas fa-trash"></i>';
            removeBtn.classList.add("btn", "btn-danger", "btn-sm");

            removeBtn.onclick = function() {
                pesertaTerpilih = pesertaTerpilih.filter(id => id !== selectedOption.value);
                listItem.remove();
                updateNomorPeserta();
            };

            listItem.appendChild(textSpan);
            listItem.appendChild(removeBtn);
            listPeserta.appendChild(listItem);

            updateNomorPeserta();
        }

        document.getElementById("peserta_terpilih").value = pesertaTerpilih.join(",");
    });

    // Tambah Peserta Lain dari Input
    document.getElementById("tambah_peserta_lain").addEventListener("click", function() {
        let inputPesertaLain = document.getElementById("select_peserta_lain");
        let listPesertaLain = document.getElementById("list_peserta_lain");
        let pesertaLain = inputPesertaLain.value.trim();

        if (pesertaLain !== "" && !pesertaLainTerpilih.includes(pesertaLain)) {
            pesertaLainTerpilih.push(pesertaLain);

            let listItem = document.createElement("li");
            listItem.setAttribute("data-name", pesertaLain);
            listItem.classList.add("list-group-item", "d-flex", "justify-content-between", "align-items-center");

            let textSpan = document.createElement("span");
            textSpan.textContent = pesertaLain;

            let removeBtn = document.createElement("button");
            removeBtn.innerHTML = '<i class="fas fa-trash"></i>';
            removeBtn.classList.add("btn", "btn-danger", "btn-sm");

            removeBtn.onclick = function() {
                pesertaLainTerpilih = pesertaLainTerpilih.filter(nama => nama !== pesertaLain);
                listItem.remove();
                updateNomorPesertaLain();
            };

            listItem.appendChild(textSpan);
            listItem.appendChild(removeBtn);
            listPesertaLain.appendChild(listItem);

            inputPesertaLain.value = ""; // Reset input
            updateNomorPesertaLain();
        }

        document.getElementById("peserta_lain_terpilih").value = pesertaLainTerpilih.join(",");
    });

    // Update Nomor Urut Peserta
    function updateNomorPeserta() {
        let items = document.querySelectorAll("#list_peserta li");
        pesertaTerpilih = [];

        items.forEach((item, index) => {
            let dataId = item.getAttribute("data-id");
            pesertaTerpilih.push(dataId);
            item.firstChild.textContent = `${index + 1}. ${item.firstChild.textContent.replace(/^\d+\.\s*/, '')}`;
        });

        document.getElementById("peserta_terpilih").value = pesertaTerpilih.join(",");
    }

    // Update Nomor Urut Peserta Lain
    function updateNomorPesertaLain() {
        let items = document.querySelectorAll("#list_peserta_lain li");
        pesertaLainTerpilih = [];

        items.forEach((item, index) => {
            let dataName = item.getAttribute("data-name");
            pesertaLainTerpilih.push(dataName);
            item.firstChild.textContent = `${index + 1}. ${item.firstChild.textContent.replace(/^\d+\.\s*/, '')}`;
        });

        document.getElementById("peserta_lain_terpilih").value = pesertaLainTerpilih.join(",");
    }
</script>
<script>
    document.getElementById('warna_agenda').addEventListener('input', function() {
        document.getElementById('preview_warna').style.backgroundColor = this.value;
    });


    document.getElementById('text_agenda').addEventListener('input', function() {
        document.getElementById('preview_warna_text').style.backgroundColor = this.value;
    });

    flatpickr("#waktu_mulai, #waktu_selesai", {
        enableTime: true, // Aktifkan waktu
        noCalendar: true, // Hilangkan kalender
        dateFormat: "H:i", // Format 24 jam (HH:MM)
        time_24hr: true // Paksa format 24 jam
    });
</script>

<script>
    function bukaModalAksi(type) {
        if (type == 'schedule') {
            location.replace('<?= base_url('wla/wla_master/schedule') ?>');
        } else if (type == 'kategori') {
            location.replace('<?= base_url('wla/wla_master/kategori_list') ?>');
        } else {
            location.replace('<?= base_url('wla/wla_master/annalis') ?>');
        }
    }
</script>


<script>
    $(document).ready(function() {
        $('#kategori').change(function() {
            var id_kategori = $(this).val();

            $.ajax({
                url: "<?= base_url('wla/wla_master/get_sub_kategori') ?>",
                type: "POST",
                data: {
                    id_kategori: id_kategori
                },
                dataType: "json",
                success: function(data) {
                    $('#sub_kategori').html('<option value="">-- Pilih Sub Kategori --</option>');
                    $.each(data, function(key, value) {
                        $('#sub_kategori').append('<option value="' + value['id_sub_kategori'] + '">' + value['nama_sub_kategori'] + '</option>');
                    });
                }
            });
        });
    });
</script>

<script>
    var saveData;
    var table_agenda = $('#table_agenda');
    var modal_tambah_pegawai = $('#modal_tambah_pegawai');
    $(document).ready(function() {
        table_agenda.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('wla/wla_master/get_table_schedule') ?>",
                "type": "POST"
            },
            "oLanguage": {
                "sSearch": "Pencarian : ",
                "sEmptyTable": "Data Tidak Tersedia",
                "sLoadingRecords": "Silahkan Tunggu - loading...",
                "sLengthMenu": "Menampilkan &nbsp;  _MENU_  &nbsp;   Data",
                "sZeroRecords": "Tidak Ada Data Di Cari",
                "sProcessing": "Memuat Data...."
            }
        });
    });

    function relodTable() {
        table_agenda.DataTable().ajax.reload();
    }


    function by_id_schedule(id, type) {
        if (type == 'detail') {
            saveData = 'detail';
        }
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        if (type == 'approve') {
            saveData = 'approve';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('wla/wla_master/by_id_schedule/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question(response['get_schedule'].id_schedule, response['get_schedule'].agenda)
                } else if (type == 'approve') {
                    approve_question(response['get_schedule'].id_schedule, response['get_schedule'].agenda)
                } else if (type == 'detail') {
                    $('#eventModalEdit').modal('show');
                    $('[name="id_schedule_edit"]').val(response['get_schedule'].id_schedule);
                    $('[name="id_kategori"]').val(response['get_schedule'].id_kategori);
                    $('[name="id_sub_kategori"]').val(response['get_schedule'].id_sub_kategori);
                    $('[name="agenda"]').val(response['get_schedule'].agenda);
                    $('[name="nama_kategori"]').val(response['get_schedule'].nama_kategori);
                    $('[name="nama_sub_kategori"]').val(response['get_schedule'].nama_sub_kategori);
                    $('[name="waktu_mulai"]').val(response['get_schedule'].waktu_mulai);
                    $('[name="waktu_selesai"]').val(response['get_schedule'].waktu_selesai);
                    $('[name="lokasi"]').val(response['get_schedule'].lokasi);
                    $('[name="tanggal"]').val(response['get_schedule'].tanggal);
                    $('[name="warna_agenda"]').val(response['get_schedule'].warna_agenda);
                    $('[name="text_agenda"]').val(response['get_schedule'].text_agenda);
                    $.ajax({
                        url: "<?= base_url('wla/wla_master/get_sub_kategori') ?>",
                        type: "POST",
                        data: {
                            id_kategori: response['get_schedule'].id_kategori
                        },
                        dataType: "json",
                        success: function(data) {
                            $('#id_sub_kategori2').html('<option value="' + response['get_schedule'].id_sub_kategori + '">' + response['get_schedule'].nama_sub_kategori + '</option>');
                            $.each(data, function(key, value) {
                                $('#id_sub_kategori2').append('<option value="' + value['id_sub_kategori'] + '">' + value['nama_sub_kategori'] + '</option>');
                            });
                        }
                    });

                    let tbody = '';
                    response['get_peserta_terpilih'].forEach((item, index) => {
                        tbody += `<tr>
                                    <td>${index + 1}</td>
                                    <td>${item.nama_pegawai}</td>
                                  </tr>`;
                    });
                    $('#table_perserta_terpilih2').html(tbody);

                    let tbody_pesertalain = '';
                    response['get_peserta_terpilih_lain'].forEach((item, index) => {
                        tbody_pesertalain += `<tr>
                                    <td>${index + 1}</td>
                                    <td>${item.nama_peserta}</td>
                                  </tr>`;
                    });
                    $('#table_perserta_terpilih_lain2').html(tbody_pesertalain);
                }
            }
        })
    }

    function delete_question(id_schedule, agenda) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Agenda " + agenda + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data(id_schedule);
                    relodTable();
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data(id_schedule) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('wla/wla_master/hapus_agenda/') ?>" + id_schedule,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable();
                    messageSwal('success', 'Data Berhasil Di Hapus')
                }
            }
        })
    }

    function approve_question(id_schedule, agenda) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Approve Agenda " + agenda + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    approve_data(id_schedule);
                    relodTable();
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Approve, Data Kamu Aman!!')
                }
            })
    }

    function approve_data(id_schedule) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('wla/wla_master/approve_agenda/') ?>" + id_schedule,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable();
                    messageSwal('success', 'Data Berhasil Di Approve')
                }
            }
        })
    }
</script>