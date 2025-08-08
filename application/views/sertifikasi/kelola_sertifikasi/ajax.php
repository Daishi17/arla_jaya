<script>
    var saveData;
    var table = $('#table');
    var modal_tambah = $('#modal_tambah');
    $('#table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '<?= site_url('Sertifikasi/get_table_sertifikasi') ?>',
            type: 'POST',
            data: function(d) {
                d.expired_filter = $('#filter_expired').val(); // Tambahan ini
                d.status_filter = $('#filter_status').val(); // Tambahan ini
                d.divisi_filter = $('#filter_divisi').val(); // Tambahan ini
            }

        },
    });

    $('#table_monitoring').DataTable({
        processing: true,
        serverSide: true,
        dom: 'Bfrtip', // Tambah tombol export
        buttons: [{
                extend: 'excelHtml5',
                title: 'Data Sertifikasi',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'pdfHtml5',
                title: 'Data Sertifikasi',
                orientation: 'landscape',
                pageSize: 'A4',
                exportOptions: {
                    columns: ':visible'
                }
            },
            {
                extend: 'print',
                title: 'Data Sertifikasi',
                exportOptions: {
                    columns: ':visible'
                }
            }
        ],
        ajax: {
            url: '<?= site_url('Sertifikasi/get_table_sertifikasi') ?>',
            type: 'POST',
            data: function(d) {
                d.expired_filter = $('#filter_expired').val();
                d.status_filter = $('#filter_status').val();
                d.divisi_filter = $('#filter_divisi').val();
            }
        },
    });


    // $('#table_logging').DataTable({
    //     processing: true,
    //     serverSide: true,
    //     ajax: {
    //         url: '<?= site_url('Sertifikasi/get_table_logging_sertifikasi') ?>',
    //         type: 'POST',
    //         data: function(d) {
    //             d.expired_filter = $('#filter_expired').val(); // Tambahan ini
    //             d.status_filter = $('#filter_status').val(); // Tambahan ini
    //             d.divisi_filter = $('#filter_divisi').val(); // Tambahan ini
    //         }

    //     },
    // });

    // Reload saat dropdown berubah
    $('#filter_expired').on('change', function() {
        $('#table').DataTable().ajax.reload();
    });

    $('#filter_status').on('change', function() {
        $('#table').DataTable().ajax.reload();
    });

    $('#filter_divisi').on('change', function() {
        $('#table').DataTable().ajax.reload();
    });



    function relodTable() {
        table.DataTable().ajax.reload();
    }

    function messageSwal(icon, text) {
        swal({
            title: "Success!!!",
            text: text,
            icon: icon
        })
    }

    function by_id(id, type) {
        if (type == 'edit') {
            saveData = 'edit';
        }
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        if (type == 'akses') {
            saveData = 'akses';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('sertifikasi/by_id_sertifikasi/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question(response['get_sertifikasi'].id_sertifikasi, response['get_sertifikasi'].nama_sertifikasi)
                } else if (type == 'edit') {
                    location.replace('<?= base_url('sertifikasi/edit_sertifikasi/') ?>' + id)
                } else if (type == 'akses') {
                    var id_sertifikasi_akses = $('[name="id_sertifikasi_akses"]').val(id)
                    if (response['get_sertifikasi'].status_permintaan == 1) {
                        $('.modal-title').text('Approve Sertifikasi');
                        $('.simpan').text('Approve Sertifikasi');
                        $('.keterangan').css('display', 'none');
                    } else {
                        $('.simpan').text('Save');
                        $('.keterangan').css('display', 'block');
                        $('.modal-title').text('Permintaan Perubahan Sertifikasi');
                    }
                    $('#minta_akses').modal('show')
                    $('[name="keterangan_perubahan"]').val(response['get_sertifikasi'].keterangan_perubahan)
                } else {
                    location.replace('<?= base_url('sertifikasi/detail_sertifikasi/') ?>' + id)
                }
            }
        })
    }



    function delete_question(id_sertifikasi, nama_sertifikasi) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + nama_sertifikasi + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data(id_sertifikasi);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('sertifikasi/hapus_sertifikasi/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable();
                    messageSwal('success', 'Data Berhasil Di Hapus')
                }
            }
        })
    }

    // tambah
    var form_tambah = $('#form_tambah');
    form_tambah.on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?php echo base_url(); ?>sertifikasi/tambah_sertifikasi",
            method: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                $('.button_simpan').attr('disabled', 'disabled');
            },
            success: function(response) {
                messageSwal('success', 'Data Berhasil Di Tambah!!');
                relodTable();
                form_tambah[0].reset();
                $('.button_simpan').attr('disabled', false);
                modal_tambah.modal('hide');
            }
        });
    });

    // edit
    var form_edit = $('#form_edit');
    form_edit.on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?php echo base_url(); ?>sertifikasi/edit_sertifikasi_post",
            method: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                $('.button_simpan').attr('disabled', 'disabled');
            },
            success: function(response) {
                messageSwal('success', 'Data Berhasil Di edit!!');
                location.reload();
            }
        });
    });

    // edit
    var form_akses = $('#form_akses');
    form_akses.on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?php echo base_url(); ?>sertifikasi/permintaan_askses_sertifikasi_post",
            method: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                $('.button_simpan').attr('disabled', 'disabled');
            },
            success: function(response) {
                messageSwal('success', 'Data Berhasil Di edit!!');
                location.reload();
            }
        });
    });
</script>


<script>
    document.querySelector('input[name="foto"]').addEventListener('change', function(e) {
        const previewContainer = document.getElementById('preview-container');
        previewContainer.innerHTML = ''; // Clear preview

        Array.from(e.target.files).forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('img-thumbnail');
                    img.style.width = '100px';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';
                    img.style.cursor = 'pointer';
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
<script>
    const img = $('<img>')
        .attr('src', '<?= base_url('foto_iklan/' . $row_user['foto']) ?>' + <?= $row_user['foto'] ?>)
        .addClass('img-thumbnail')
        .css({
            width: '100px',
            height: '100px',
            objectFit: 'cover',
            cursor: 'pointer'
        })
        .on('click', function() {
            $('#popupImage').attr('src', $(this).attr('src'));
            $('#previewImageModal').modal('show');
        });

    $('#preview-foto-existing').append(img);
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const countdownElement = document.getElementById("countdownTimer");
        const expiredDate = new Date("<?= $row_sertifikasi['tanggal_expired'] ?> 23:59:59").getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = expiredDate - now;

            if (distance <= 0) {
                countdownElement.className = "badge badge-dark";
                countdownElement.innerText = "Expired";
                clearInterval(timer);
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            let label = `Sisa waktu: ${days} hari ${hours} jam ${minutes} menit ${seconds} detik`;

            if (days <= 1) {
                countdownElement.className = "badge badge-danger";
            } else if (days <= 7) {
                countdownElement.className = "badge badge-warning";
            } else {
                countdownElement.className = "badge badge-info";
            }

            countdownElement.innerText = label;
        }

        // Jalankan countdown setiap detik
        updateCountdown(); // pertama langsung jalan
        const timer = setInterval(updateCountdown, 1000);
    });
</script>

<script>
    // Ambil data via AJAX
    fetch('<?= site_url('sertifikasi/grafik_status_sertifikasi') ?>')
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('statusChart').getContext('2d');

            const chart = new Chart(ctx, {
                type: 'pie', // Bisa diganti 'bar', 'doughnut', dll
                data: {
                    labels: ['Aktif', 'Mau Habis', 'Expired'],
                    datasets: [{
                        label: 'Jumlah Sertifikasi',
                        data: [data.aktif, data.mau_habis, data.expired],
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.7)', // Hijau
                            'rgba(255, 193, 7, 0.7)', // Kuning
                            'rgba(220, 53, 69, 0.7)' // Merah
                        ],
                        borderColor: [
                            'rgba(40, 167, 69, 1)',
                            'rgba(255, 193, 7, 1)',
                            'rgba(220, 53, 69, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true
                }
            });
        });
</script>
<script>
    fetch('<?= site_url('sertifikasi/grafik_status_sertifikasi') ?>')
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('statusLineChart').getContext('2d');
            const chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Aktif', 'Mau Habis', 'Expired'],
                    datasets: [{
                        label: 'Jumlah Sertifikasi',
                        data: [data.aktif, data.mau_habis, data.expired],
                        fill: false,
                        borderColor: 'rgba(54, 162, 235, 1)',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        tension: 0.3, // curve line smoothness
                        pointBackgroundColor: [
                            'rgba(40, 167, 69, 1)', // Aktif hijau
                            'rgba(255, 193, 7, 1)', // Mau habis kuning
                            'rgba(220, 53, 69, 1)' // Expired merah
                        ],
                        pointRadius: 6,
                        pointHoverRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            stepSize: 1
                        }
                    }
                }
            });
        });
</script>