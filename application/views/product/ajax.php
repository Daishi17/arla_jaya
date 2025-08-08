<script>
    var saveData;
    var table = $('#table');
    var modal_tambah = $('#modal_tambah');
    $(document).ready(function() {
        table.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_produk_saico') ?>",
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
        table.DataTable().ajax.reload();
    }

    var table_fungsionalitas = $('#table_fungsionalitas');
    var id_product = $('[name="id_product"]').val()
    $(document).ready(function() {
        table_fungsionalitas.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_product_image_fungsionalitas/') ?>" + id_product,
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

    function relodTable_2() {
        table_fungsionalitas.DataTable().ajax.reload();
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
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_product/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question(response['get_data'].id_produk, response['get_data'].nama_produk)
                } else if (type == 'edit') {
                    window.location.href = '<?= base_url('master/edit_product_page/') ?>' + id
                } else {
                    window.location.href = '<?= base_url('master/detail_product/') ?>' + id
                }
            }
        })
    }

    function delete_question(id_produk, nama_produk) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + nama_produk + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data(id_produk);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_product/') ?>" + id,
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
            url: "<?php echo base_url(); ?>master/tambah_product",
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
            url: "<?php echo base_url(); ?>master/edit_product",
            method: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                $('.button_simpan').attr('disabled', 'disabled');
            },
            success: function(response) {
                $('.button_simpan').attr('disabled', false);
                messageSwal('success', 'Data Berhasil Di edit!!');
            }
        });
    });


    function by_id_fungsionalitas(id_product_fungsionalitas, type) {
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_fungsionalitas/') ?>" + id_product_fungsionalitas,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question_fungsionalitas(response['get_data'].id_product_fungsionalitas, response['get_data'].isi_fungsionalitas_image)
                }
            }
        })
    }

    function delete_question_fungsionalitas(id_product_fungsionalitas, isi_fungsionalitas_image) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + isi_fungsionalitas_image + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data_fungsionalitas(id_product_fungsionalitas);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data_fungsionalitas(id_product_fungsionalitas) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_product_fungsionalitas/') ?>" + id_product_fungsionalitas,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable_2();
                    messageSwal('success', 'Data Berhasil Di Hapus')
                }
            }
        })
    }


    var table_component = $('#table_component');
    var id_product = $('[name="id_product"]').val()
    $(document).ready(function() {
        table_component.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_product_component/') ?>" + id_product,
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

    function relodTable_3() {
        table_component.DataTable().ajax.reload();
    }

    function by_id_component(id_product_component, type) {
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_component/') ?>" + id_product_component,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question_component(response['get_data'].id_product_component, response['get_data'].isi)
                }
            }
        })
    }

    function delete_question_component(id_product_component, isi) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + isi + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data_component(id_product_component);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data_component(id_product_component) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_product_component/') ?>" + id_product_component,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable_3();
                    messageSwal('success', 'Data Berhasil Di Hapus')
                }
            }
        })
    }
</script>

<script type="text/javascript">
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                $('.image_view').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
<script>
    function formatRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix === undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }

    document.getElementById('harga_produk').addEventListener('input', function(e) {
        var harga = e.target.value;
        $('#harga').val(formatRupiah(harga, 'Rp. '));
    });

    document.getElementById('harga_modal_produk').addEventListener('input', function(e) {
        var harga = e.target.value;
        $('#harga_modal').val(formatRupiah(harga, 'Rp. '));
    });
</script>

<script>
    var table_keluar = $('#table_keluar');
    $(document).ready(function() {
        table_keluar.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_produk_keluar_saico') ?>",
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

    function relodTable_keluar() {
        table_keluar.DataTable().ajax.reload();
    }



    function by_id_keluar(id, type) {
        if (type == 'edit') {
            saveData = 'edit';
        }
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_keluar/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question_keluar(response['get_data'].id_produk, response['get_data'].nama_produk)
                } else if (type == 'edit') {
                    window.location.href = '<?= base_url('master/edit_product_page/') ?>' + id
                } else {
                    window.location.href = '<?= base_url('master/detail_product/') ?>' + id
                }
            }
        })
    }


    function delete_question_keluar(id_produk, nama_produk) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + nama_produk + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data_keluar(id_produk);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data_keluar(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_product_keluar/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable_keluar();
                    messageSwal('success', 'Data Berhasil Di Hapus')
                }
            }
        })
    }

    function postdata() {
        var form_tambah = $('#form_tambah');
        var kode_produk = $('[name="kode_produk"]').val()
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/get_row_product/') ?>" + kode_produk,
            dataType: "JSON",
            success: function(response) {
                if (response['produk'] == null) {
                    form_tambah[0].reset();
                } else {
                    $('[name="kode_produk"]').val(response['produk'].kode_produk);
                    $('[name="nama_produk"]').val(response['produk'].nama_produk);
                    $('[name="ukuran"]').val(response['produk'].ukuran);
                    $('[name="jenis_produk"]').val(response['produk'].jenis_produk);
                    $('[name="lokasi"]').val(response['produk'].lokasi);
                    $('.image_view').attr('src', "<?= base_url('gambar/') ?>" + response['produk'].gambar);
                    $.ajax({
                        type: "POST",
                        url: "<?= base_url('master/tambah_product_keluar/') ?>" + response['produk'].kode_produk,
                        dataType: "JSON",
                        success: function(response) {
                            form_tambah[0].reset();
                            relodTable_keluar();
                        }
                    })
                }
            }
        })
    }
</script>