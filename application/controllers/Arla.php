<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Arla extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->model('Widya/Widya_model');
        $this->load->library(array('form_validation', 'recaptcha'));
    }

    function index($id_kategori = null)
    {
        $data['title'] = 'Shop';
        $data['kategori'] = $this->Widya_model->get_kategori();
        $data['produk'] = $this->Widya_model->get_all($id_kategori);
        $data['layanan'] = $this->Widya_model->get_all_layanan();
        $data['banner_slide'] = $this->Widya_model->get_all_banner_slide();
        $data['banner_kanan'] = $this->Widya_model->get_all_banner_kanan();
        $data['id_kategori_aktif'] = $id_kategori;
        $this->load->view('arla/landing/index', $data);
    }

    function cart($id_kategori = null)
    {
        $data['title'] = 'Shop';
        $data['kategori'] = $this->Widya_model->get_kategori();
        $data['produk'] = $this->Widya_model->get_all($id_kategori);
        $data['id_kategori_aktif'] = $id_kategori;
        $data['cart'] = $this->session->userdata('cart') ?? [];
        $produk_ids = array_column($data['cart'], 'id');
        $data['rekomendasi'] = $this->Widya_model->get_rekomendasi_from_cart($produk_ids);
        $this->load->view('template_widya/header');
        $this->load->view('widya/cart/index', $data);
        $this->load->view('template_widya/footer');
        $this->load->view('widya/cart/ajax');
    }

    // Tambahkan produk ke keranjang
    public function add($id_produk)
    {
        $produk = $this->Widya_model->get_by_id($id_produk);
        if (!$produk) redirect('widya/produk');
        $cart = $this->session->userdata('cart') ?? [];
        $found = false;
        foreach ($cart as &$item) {
            if ($item['id'] == $produk->id_produk) {
                $item['qty']++;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $cart[] = [
                'id' => $produk->id_produk,
                'nama' => $produk->nama_produk,
                'harga' => $produk->harga,
                'qty' => 1,
                'gambar' => $produk->gambar // tambahkan ini
            ];
        }
        $this->session->set_userdata('cart', $cart);
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan ke keranjang.');
        redirect('widya/cart');
    }

    public function remove($id_produk)
    {
        $cart = $this->session->userdata('cart') ?? [];
        $cart = array_filter($cart, function ($item) use ($id_produk) {
            return $item['id'] != $id_produk;
        });
        $this->session->set_userdata('cart', array_values($cart));
        redirect('widya/cart');
    }

    public function clear()
    {
        $this->session->unset_userdata('cart');
        redirect('widya/cart');
    }

    // Menampilkan halaman checkout
    public function checkout()
    {
        $cart = $this->session->userdata('cart') ?? [];

        // Ambil ID produk yang sedang ada di keranjang
        $produk_ids = array_column($cart, 'id_produk');

        // Ambil rekomendasi dari Apriori
        $data['cart'] = $cart;
        $data['rekomendasi'] = $this->Widya_model->get_rekomendasi_from_cart($produk_ids);
        $this->load->view('template_widya/header');
        $this->load->view('widya/checkout/index', $data);
        $this->load->view('template_widya/footer');
        $this->load->view('widya/checkout/ajax');
    }


    // Proses checkout dan simpan transaksi
    public function process()
    {
        $cart = $this->session->userdata('cart');
        if (!$cart || count($cart) == 0) {
            redirect('cart');
        }

        $nama = $this->input->post('nama');
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        // Simpan transaksi dan ambil ID
        $transaksi_id = $this->Widya_model->simpan_transaksi($nama, $total);

        // Simpan detail + kurangi stok
        foreach ($cart as $item) {
            $this->Widya_model->simpan_detail($transaksi_id, $item);
        }

        // Jalankan Apriori
        $this->Widya_model->proses_apriori();

        // Kosongkan keranjang
        $this->session->unset_userdata('cart');

        // Simpan notifikasi sukses + redirect ke halaman sukses
        $this->session->set_flashdata('success', 'Transaksi berhasil! Silakan lakukan pembayaran.');
        redirect('widya/berhasil');
    }

    // Halaman sukses setelah checkout
    public function berhasil()
    {
        $this->load->view('template_widya/header');
        $this->load->view('widya/checkout/sukses');
        $this->load->view('template_widya/footer');
    }

    public function get_rekom_ajax($id_produk)
    {
        $data = $this->Widya_model->get_rekomendasi_by_produk($id_produk);
        echo json_encode($data);
    }

    public function riwayat()
    {
        $data['riwayat'] = $this->Widya_model->get_riwayat();
        $this->load->view('template_widya/header');
        $this->load->view('widya/riwayat/index', $data);
        $this->load->view('template_widya/footer');
    }

    public function upload_bukti($id)
    {
        $config['upload_path'] = './foto_iklan/';
        $config['allowed_types'] = 'jpg|png|jpeg|pdf';
        $config['file_name'] = 'bukti_' . time();
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('bukti')) {
            $data = $this->upload->data();
            $filename = $data['file_name'];
            $this->Widya_model->upload_bukti($id, $filename);
            $this->session->set_flashdata('success', 'Bukti pembayaran berhasil diupload');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
        }
        redirect('widya/riwayat');
    }

    public function transaksi_masuk()
    {
        $data['transaksi'] = $this->Widya_model->get_transaksi_by_status('dibayar');
        $this->load->view('template_widya/header');
        $this->load->view('widya/riwayat/masuk', $data);
        $this->load->view('template_widya/footer');
    }

    // Konfirmasi transaksi menjadi status 'diproses'
    public function set_diproses($id_transaksi)
    {
        $this->Widya_model->update_status_transaksi($id_transaksi, 'selesai');
        $this->session->set_flashdata('success', 'Transaksi dikonfirmasi dan akan diproses.');
        redirect('widya/transaksi_masuk');
    }

    // Menolak transaksi
    public function tolak_transaksi($id_transaksi)
    {
        $this->Widya_model->update_status_transaksi_batal($id_transaksi, 'ditolak');
        $this->session->set_flashdata('error', 'Transaksi ditolak.');
        redirect('widya/transaksi_masuk');
    }

    public function produk()
    {
        $data['produk'] = $this->Widya_model->get_all_produk();
        $data['kategori'] = $this->Widya_model->ketegori();
        $this->load->view('template_widya/header');
        $this->load->view('widya/produk/index', $data);
        $this->load->view('template_widya/footer');
    }


    public function get_produk_by_id($id)
    {
        $produk = $this->Widya_model->getProdukById($id);
        echo json_encode($produk);
    }

    public function simpan()
    {
        $id = $this->input->post('id_produk');
        $data = [
            'nama_produk' => $this->input->post('nama_produk'),
            'harga'       => $this->input->post('harga'),
            'stok'        => $this->input->post('stok'),
            'id_kategori' => $this->input->post('id_kategori'),
            'deskripsi'   => $this->input->post('deskripsi'),
        ];

        // Upload gambar jika ada
        if ($_FILES['gambar']['name']) {
            $config['upload_path']   = './foto_iklan/';
            $config['allowed_types'] = 'jpg|png|jpeg';
            $config['file_name']     = time();
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];
            }
        }

        if ($id) {
            // Update
            $this->db->update('produk', $data, ['id_produk' => $id]);
        } else {
            // Insert
            $this->db->insert('produk', $data);
        }

        redirect('widya/produk');
    }

    public function hapus($id)
    {
        $this->db->delete('produk', ['id_produk' => $id]);
        redirect('widya/produk');
    }

    public function cari()
    {
        $keyword = $this->input->get('keyword');
        if (empty($keyword)) {
            redirect('widya'); // atau tampilkan semua produk
        }
        $data['produk'] = $this->Widya_model->cari_produk($keyword);
        $data['kategori'] = $this->Widya_model->get_kategori();
        $this->load->view('template_widya/header', $data);
        $this->load->view('widya/landing/index', $data);
        $this->load->view('template_widya/footer');
        $this->load->view('widya/landing/ajax');
    }

    public function cart_count()
    {
        // Misal jumlah cart disimpan di session (array of produk ID)
        $cart = $this->session->userdata('cart') ?? [];
        $count = count($cart);
        echo json_encode(['count' => $count]);
    }




    function layanan_kami()
    {
        $data['title'] = 'Layanan Kami';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('arla/layanan/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('arla/layanan/ajax');
    }

    public function get_table_layanan()
    {
        $resultss = $this->Widya_model->get_table_layanan();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->deskripsi;
            $row[] =  $angga->sub_deskripsi;
            $row[] =  $angga->foto;
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_layanan . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_layanan . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Widya_model->count_all_data_layanan(),
            "recordsFiltered" => $this->Widya_model->count_filtered_data_layanan(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_layanan($id_layanan)
    {

        $get_layanan = $this->Widya_model->by_id_layanan($id_layanan);
        $output = [
            "get_layanan" => $get_layanan,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_layanan()
    {
        $deskripsi = $this->input->post('deskripsi');
        $sub_deskripsi = $this->input->post('sub_deskripsi');
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $data = [
                    'deskripsi' => $deskripsi,
                    'sub_deskripsi' => $sub_deskripsi,
                    'foto' => $file_name,
                ];
                $this->Widya_model->add_layanan($data);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'File belum dipilih.']);
        }
    }

    public function hapus_layanan($id_layanan)
    {
        $this->Widya_model->delete_layanan($id_layanan);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_layanan($id_layanan)
    {
        $data['title'] = 'Edit layanan';
        $data['row_user'] = $this->Widya_model->by_id_layanan($id_layanan);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('arla/layanan/edit', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('arla/layanan/ajax', $data);
    }
    public function edit_layanan_post()
    {

        $where = [
            'id_layanan' => $this->input->post('id_layanan')
        ];

        $deskripsi = $this->input->post('deskripsi');
        $sub_deskripsi = $this->input->post('sub_deskripsi');
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $data = [
                    'deskripsi' => $deskripsi,
                    'sub_deskripsi' => $sub_deskripsi,
                    'foto' => $file_name,
                ];
                $this->Widya_model->update_layanan($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            } else {
                $data = [
                    'deskripsi' => $deskripsi,
                    'sub_deskripsi' => $sub_deskripsi,
                ];
                $this->Widya_model->update_layanan($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            }
        } else {
            $data = [
                'deskripsi' => $deskripsi,
                'sub_deskripsi' => $sub_deskripsi,
            ];
            $this->Widya_model->update_layanan($data, $where);
            echo json_encode(
                [
                    'status' => 'success',
                    'message' => 'File berhasil diupload.'
                ]
            );
        }
    }



    function banner()
    {
        $data['title'] = 'banner Kami';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('arla/banner/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('arla/banner/ajax');
    }

    public function get_table_banner()
    {
        $resultss = $this->Widya_model->get_table_banner();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->status_banner;
            $row[] =  $angga->foto;
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_banner . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_banner . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Widya_model->count_all_data_banner(),
            "recordsFiltered" => $this->Widya_model->count_filtered_data_banner(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_banner($id_banner)
    {

        $get_banner = $this->Widya_model->by_id_banner($id_banner);
        $output = [
            "get_banner" => $get_banner,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_banner()
    {
        $status_banner = $this->input->post('status_banner');
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $data = [
                    'status_banner' => $status_banner,
                    'foto' => $file_name,
                ];
                $this->Widya_model->add_banner($data);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'File belum dipilih.']);
        }
    }

    public function hapus_banner($id_banner)
    {
        $this->Widya_model->delete_banner($id_banner);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_banner($id_banner)
    {
        $data['title'] = 'Edit banner';
        $data['row_user'] = $this->Widya_model->by_id_banner($id_banner);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('arla/banner/edit', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('arla/banner/ajax', $data);
    }
    public function edit_banner_post()
    {

        $where = [
            'id_banner' => $this->input->post('id_banner')
        ];

        $status_banner = $this->input->post('status_banner');
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $data = [
                    'status_banner' => $status_banner,
                    'foto' => $file_name,
                ];
                $this->Widya_model->update_banner($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            } else {
                $data = [
                    'status_banner' => $status_banner,
                ];
                $this->Widya_model->update_banner($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            }
        } else {
            $data = [
                'status_banner' => $status_banner,
            ];
            $this->Widya_model->update_banner($data, $where);
            echo json_encode(
                [
                    'status' => 'success',
                    'message' => 'File berhasil diupload.'
                ]
            );
        }
    }

    function detail_layanan($id_layanan)
    {
        $data['title'] = 'Detail Layanan';
        $data['layanan'] = $this->Widya_model->get_all_layanan();
        $data['layanan2'] = $this->Widya_model->get_all_layanan_detail($id_layanan);
        $this->load->view('arla/detail_layanan/index', $data);
    }


    function kategori_layanan($id_kategori)
    {
        $data['title'] = 'Kategori Layanan';
        $data['id_kategori'] = $id_kategori;
        $data['layanan'] = $this->Widya_model->get_all_layanan();
        $this->load->view('arla/ketegori_layanan/index', $data);
    }

    function tentang_kami()
    {
        $data['title'] = 'Tentang Kami';
        $data['layanan'] = $this->Widya_model->get_all_layanan();
        $this->load->view('arla/tentang_layanan/index', $data);
    }



    function cara_pemesanan_kami()
    {
        $data['title'] = 'Cara Pemesanan Kami';
        $data['layanan'] = $this->Widya_model->get_all_layanan();
        $this->load->view('arla/cara_pemesanan_layanan/index', $data);
    }



    function kontak_kami()
    {
        $data['title'] = 'Kontak Kami';
        $data['layanan'] = $this->Widya_model->get_all_layanan();
        $this->load->view('arla/kontak_layanan/index', $data);
    }

    public function post_kontak_kami()
    {
        $name    = $this->input->post('name');
        $email   = $this->input->post('email');
        $subject = $this->input->post('subject');
        $message = $this->input->post('message');

        $this->load->library('email');

        // Konfigurasi Email
        $config = [
            'protocol'  => 'smtp',
            'smtp_host' => 'ssl://smtp.gmail.com', // ganti jika pakai hosting lain
            'smtp_port' => 465,
            'smtp_user' => 'anggapramuja0000@gmail.com', // ganti email pengirim
            'smtp_pass' => 'anggapramsco0000',       // ganti password atau App Password
            'mailtype'  => 'html',
            'charset'   => 'utf-8',
            'newline'   => "\r\n"
        ];

        $this->email->initialize($config);

        // Set email
        $this->email->from('emailkamu@gmail.com', 'Website Arla Jaya'); // pengirim
        $this->email->to('tujuan@email.com'); // tujuan, bisa ke CS atau admin
        $this->email->subject('Kontak Baru: ' . $subject);
        $this->email->message("
        <h4>Pesan Kontak</h4>
        <p><b>Nama:</b> $name</p>
        <p><b>Email:</b> $email</p>
        <p><b>Subject:</b> $subject</p>
        <p><b>Pesan:</b><br>$message</p>
    ");

        // Kirim
        if ($this->email->send()) {
            $this->session->set_flashdata('success', 'Pesan berhasil dikirim.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim pesan.');
            // Untuk debugging:
            // echo $this->email->print_debugger();
        }

        redirect('arla/kontak_kami');
    }



    public function kirim_komentar()
    {
        $id_layanan =  $this->input->post('id_layanan');
        $data = [
            'comment'   => $this->input->post('comment', true),
            'name'      => $this->input->post('name', true),
            'email'     => $this->input->post('email', true),
            'website'   => $this->input->post('website', true),
            'id_layanan'   => $this->input->post('id_layanan', true),
        ];
        $this->Widya_model->simpanKomentar($data);
        $this->session->set_flashdata('success', 'Komentar berhasil dikirim!');
        redirect('arla/detail_layanan/' . $id_layanan);
    }

    function kepuasan_pelanggan()
    {
        $data['title'] = 'Kepuasan Pelanggan';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('arla/layanan/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('arla/layanan/ajax');
    }

    public function get_table_kepuasan_pelanggan()
    {
        $resultss = $this->Widya_model->get_table_kepuasan_pelanggan();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->status_kepuasan_pelanggan;
            $row[] =  $angga->foto;
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_kepuasan_pelanggan . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_kepuasan_pelanggan . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Widya_model->count_all_data_kepuasan_pelanggan(),
            "recordsFiltered" => $this->Widya_model->count_filtered_data_kepuasan_pelanggan(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
}
