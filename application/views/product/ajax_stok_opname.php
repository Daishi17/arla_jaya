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
            dom: "Bfrtip",
            lengthMenu: [
                [10, 25, 50, -1],
                ['10 Rows', '25 Rows', '50 Rows', 'All']
            ],
            buttons: [{
                extend: "copy",
            }, {
                extend: "csv"
            }, {
                extend: "excel"
            }, {
                extend: "pdf"
            }, {
                extend: "print"
            }, {
                extend: "pageLength"
            }],
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_stok_opname') ?>",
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
    var id_stok_opname = $('[name="id_stok_opname"]').val()
    $(document).ready(function() {
        table_fungsionalitas.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_stok_opname_image_fungsionalitas/') ?>" + id_stok_opname,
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


    function pilih_produk() {
        var id_produk = $("[name='id_produk']").val();
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_product/') ?>" + id_produk,
            dataType: "JSON",
            success: function(response) {
                $('.result_produk_data').css('display', 'block')
                $("[name='nama_produk']").val(response['get_data'].nama_produk);
                $("[name='jenis_produk']").val(response['get_data'].jenis_produk);
                $("[name='ukuran']").val(response['get_data'].ukuran);
                $("[name='warna']").val(response['get_data'].warna);
                $("[name='satuan']").val(response['get_data'].satuan);
                $("[name='lokasi']").val(response['get_data'].lokasi);
                let hargaProduk = response['get_data'].harga_produk;
                let hargaFormatted = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(hargaProduk);
                $("[name='harga_produk']").val(hargaFormatted);
                $("[name='qty_awal_stok_opname']").val(response['get_data'].qty);
                let urlGambar = '<?= base_url('gambar/') ?>' + response['get_data'].gambar;
                $('#imageSatuan').attr('src', urlGambar);

                // ini untuk form
                $("[name='id_produk_form']").val(response['get_data'].id_produk);
            }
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
            url: "<?= base_url('master/by_id_stok_opname/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question(response['get_stok_opname'].id_produk, response['get_stok_opname'].nama_produk)
                } else if (type == 'kelola') {
                    window.location.href = '<?= base_url('master/kelola_stok_opname_page/') ?>' + id
                } else if (type == 'hapus_sop') {
                    delete_question_sop(id)
                } else if (type == 'edit') {
                    window.location.href = '<?= base_url('master/edit_stok_opname_page/') ?>' + id
                } else {
                    window.location.href = '<?= base_url('master/detail_stok_opname/') ?>' + id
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
            url: "<?= base_url('master/hapus_stok_opname/') ?>" + id,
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
            url: "<?php echo base_url(); ?>master/tambah_stok_opname",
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
            url: "<?php echo base_url(); ?>master/edit_stok_opname",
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


    function by_id_fungsionalitas(id_stok_opname_fungsionalitas, type) {
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_fungsionalitas/') ?>" + id_stok_opname_fungsionalitas,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question_fungsionalitas(response['get_stok_opname'].id_stok_opname_fungsionalitas, response['get_stok_opname'].isi_fungsionalitas_image)
                }
            }
        })
    }

    function delete_question_fungsionalitas(id_stok_opname_fungsionalitas, isi_fungsionalitas_image) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + isi_fungsionalitas_image + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data_fungsionalitas(id_stok_opname_fungsionalitas);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data_fungsionalitas(id_stok_opname_fungsionalitas) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_stok_opname_fungsionalitas/') ?>" + id_stok_opname_fungsionalitas,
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
    var id_stok_opname = $('[name="id_stok_opname"]').val()
    $(document).ready(function() {
        table_component.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_stok_opname_component/') ?>" + id_stok_opname,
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

    function by_id_component(id_stok_opname_component, type) {
        if (type == 'hapus') {
            saveData = 'hapus';
        }
        $.ajax({
            type: "GET",
            url: "<?= base_url('master/by_id_component/') ?>" + id_stok_opname_component,
            dataType: "JSON",
            success: function(response) {
                if (type == 'hapus') {
                    delete_question_component(response['get_stok_opname'].id_stok_opname_component, response['get_stok_opname'].isi)
                }
            }
        })
    }

    function delete_question_component(id_stok_opname_component, isi) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data " + isi + " ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data_component(id_stok_opname_component);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data_component(id_stok_opname_component) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_stok_opname_component/') ?>" + id_stok_opname_component,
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
</script>

<script>
    var table_detail_stok_opname = $('#table_detail_stok_opname');
    var id_stok_opname = $('[name="id_stok_opname_detail"]').val();
    $(document).ready(function() {
        table_detail_stok_opname.DataTable({
            "responsive": true,
            "autoWidth": false,
            "processing": true,
            "serverSide": true,
            dom: "Bfrtip",
            lengthMenu: [
                [10, 25, 50, -1],
                ['10 Rows', '25 Rows', '50 Rows', 'All']
            ],
            buttons: [{
                extend: "copy",
            }, {
                extend: "csv"
            }, {
                extend: "excel"
            }, {
                extend: "pdf"
            }, {
                extend: "print"
            }, {
                extend: "pageLength"
            }],
            "order": [],
            "ajax": {
                "url": "<?= base_url('master/get_table_detail_stok_opname/') ?>" + id_stok_opname,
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

    function relodTable_stok_opname() {
        table_detail_stok_opname.DataTable().ajax.reload();
    }

    // tambah
    var tambah_detail_stok_opname = $('#tambah_detail_stok_opname');
    tambah_detail_stok_opname.on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "<?php echo base_url(); ?>master/tambah_detail_stok_opname",
            method: "POST",
            data: new FormData(this),
            contentType: false,
            cache: false,
            processData: false,
            beforeSend: function() {
                $('.button_simpan').attr('disabled', 'disabled');
            },
            success: function(response) {
                if (response == 'sudah_ada') {
                    messageSwal('warning', 'Maaf Data Sudah Ada Di Priode Sop Ini!!');
                    relodTable_stok_opname();
                    $('.button_simpan').attr('disabled', false);
                } else {
                    messageSwal('success', 'Data Berhasil Di Tambah!!');
                    relodTable_stok_opname();
                    $('.button_simpan').attr('disabled', false);
                }

            }
        });
    });

    function delete_question_sop(id_detail_stok_opname) {
        swal({
                title: "Apakah Anda Yakin!?",
                text: "Ingin Menghapus Data Ini ? ",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    delete_data_sop(id_detail_stok_opname);
                } else {
                    messageSwal('success', 'Data Tidak Jadi Di Hapus, Data Kamu Aman!!')
                }
            })
    }

    function delete_data_sop(id) {
        $.ajax({
            type: "POST",
            url: "<?= base_url('master/hapus_detail_stok_opname/') ?>" + id,
            dataType: "JSON",
            success: function(response) {
                if (response == 'success') {
                    relodTable_stok_opname();
                    messageSwal('success', 'Data Berhasil Di Hapus')
                }
            }
        })
    }
</script>