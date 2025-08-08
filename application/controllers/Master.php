<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');
require_once APPPATH . 'third_party/Spout/Autoloader/autoload.php';

use Box\Spout\Reader\Common\Creator\ReaderEntityFactory;

class Master extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->model('Paket/Paket_model');
        $this->load->model('Global/Global_model');
        $this->load->model('Auth_model');
        $this->load->library(array('form_validation', 'recaptcha','Zend'));
    }

    function barcodeku()
    {
        $this->zend->load('Zend/Barcode');
        Zend_Barcode::render('code128', 'image', array('text' => "abc163400"));
    }

    function gagal_pesanan()
    {
        $this->load->view('failed_order');
    }
    function success_pesanan()
    {
        $this->load->view('success_order');
    }
    function SuksessBayar()
    {
        $data['title'] = 'Pembayaran';
        $this->load->view('pembayaran/success', $data);
    }

    function edit_hotel($id_user)
    {
        $data['title'] = 'EDIT Hotel';
        $data['row_user'] = $this->Global_model->by_id_user($id_user);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('pegawai/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('pegawai/ajax');
    }
    public function get_table_user()
    {
        $resultss = $this->Global_model->get_table_user();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_user;
            $row[] =  $angga->telepone;
            $row[] =  $angga->email;
            $row[] =  $angga->alamat;
            if ($angga->status == 1) {
                $row[] = '<small class="badge badge-success"> Aktive</small>';
            } else {
                $row[] = '<small class="badge badge-danger"> Non Active</small>';
            }
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_user . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_user . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_user(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_user(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_user($id_user)
    {

        $get_user = $this->Global_model->by_id_user($id_user);
        $output = [
            "get_user" => $get_user,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_riwayat_taggihan_bulanan($id_riwayat_pemabayaran)
    {

        $get_riwayat_taggihan_bulanan = $this->Global_model->by_id_riwayat_pemabayaran($id_riwayat_pemabayaran);
        $output = [
            "get_riwayat_taggihan_bulanan" => $get_riwayat_taggihan_bulanan,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function tambah_hotel()
    {
        $nama_user = $this->input->post('nama_user');
        $telepone = $this->input->post('telepone');
        $email = $this->input->post('email');
        $alamat = $this->input->post('alamat');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $status = $this->input->post('status');
        $data = [
            'nama_user' => $nama_user,
            'telepone' => $telepone,
            'email' => $email,
            'alamat' => $alamat,
            'username' => $username,
            'status' => $status,
            'id_role' => 1,
            'sts_hotel' => 1,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $this->Global_model->add_user($data);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }




    public function hapus_hotel($id_user)
    {
        $this->Global_model->delete_user($id_user);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    public function edit_hotel_post()
    {
        $where = [
            'id_user' => $this->input->post('id_user')
        ];

        $nama_user = $this->input->post('nama_user');
        $telepone = $this->input->post('telepone');
        $email = $this->input->post('email');
        $alamat = $this->input->post('alamat');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $status = $this->input->post('status');
        $data = [
            'nama_user' => $nama_user,
            'telepone' => $telepone,
            'email' => $email,
            'alamat' => $alamat,
            'username' => $username,
            'status' => $status,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'id_role' => 1,
        ];
        $this->Global_model->update_user($data, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    // INI UNTUK NAMBAH DETAIL KAMAR PADA HOTEL
    function produk()
    {
        $data['title'] = 'Kamar';
        $data['hotel'] = $this->Global_model->get_all_user();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('produk/index', $data);
        $this->load->view('template/footer');
        $this->load->view('produk/ajax');
    }


    function edit_produk_page($id_produk)
    {
        $data['title'] = 'EDIT Items';
        $data['hotel'] = $this->Global_model->get_all_user();
        $data['row_produk'] = $this->Global_model->row_produk($id_produk);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('produk/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('produk/ajax');
    }
    function pembayaran_cod($no_order)
    {
        $data['title'] = 'Pemabayaran Status';
        $data['row_detail_produk'] = $this->Global_model->by_row_produk_transaksi($no_order);
        $data['result_detail_produk'] = $this->Global_model->by_result_produk_transaksi($no_order);
        $this->load->view('template/header', $data);
        $this->load->view('produk/pembayaran_cod', $data);
        $this->load->view('template/footer');
    }

    function pembayaran_cod2($no_order)
    {
        $data['title'] = 'Pemabayaran Status';
        $data['row_detail_produk'] = $this->Global_model->by_row_produk_transaksi($no_order);
        $data['result_detail_produk'] = $this->Global_model->by_result_produk_transaksi($no_order);
        $this->load->view('template/header', $data);
        $this->load->view('produk/pembayaran_cod2', $data);
        $this->load->view('template/footer');
    }
    public function get_table_produk()
    {
        $resultss = $this->Global_model->get_table_produk();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('foto_produk/') . $angga->foto_produk . '"><img src="' . base_url('foto_produk/') . $angga->foto_produk . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->nama_produk;
            $row[] =  "Rp " . number_format($angga->harga_produk, 2, ',', '.');
            $row[] =  $angga->jenis_produk;
            $row[] =  $angga->ket_produk;
            $row[] =  $angga->qty_produk;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_produk . "','gambar'" . ')"><i class="fas fa fa-eye"></i> Kelola Detail Gambar </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_produk . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_produk . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_produk(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_produk(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function get_table_produk_gambar($id_produk)
    {
        $resultss = $this->Global_model->get_table_produk_gambar($id_produk);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('foto_produk/') . $angga->foto_detail_produk . '"><img src="' . base_url('foto_produk/') . $angga->foto_detail_produk . '" style="width:100px;" alt=""></a>';
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id_produk_gambar(' . "'" . $angga->id_detail_gambar_produk . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_produk_gambar($id_produk),
            "recordsFiltered" => $this->Global_model->count_filtered_data_produk_gambar($id_produk),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }



    public function by_id_produk_gambar($id_detail_gambar_produk)
    {

        $get_produk_gambar = $this->Global_model->by_id_produk_gambar($id_detail_gambar_produk);
        $output = [
            "get_produk_gambar" => $get_produk_gambar,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function tambah_produk_gambar()
    {
        $id_produk = $this->input->post('id_produk');
        $config['upload_path'] = './foto_produk/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('foto_detail_produk')) {
            $fileData = $this->upload->data();
            $upload = [
                'id_produk' => $id_produk,
                'foto_detail_produk' => $fileData['file_name'],
            ];
            $this->Global_model->add_produk_gambar($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }





    public function hapus_produk_gambar($id_detail_gambar_produk)
    {
        $this->Global_model->delete_produk_gambar($id_detail_gambar_produk);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    public function edit_produk()
    {
        $where = [
            'id_produk' => $this->input->post('id_produk')
        ];
        $nama_produk = $this->input->post('nama_produk');
        $id_user = $this->input->post('id_user');
        $jenis_produk = $this->input->post('jenis_produk');
        $harga_produk = $this->input->post('harga_produk');
        $ket_produk = $this->input->post('ket_produk');
        $harga_batas_penawaran_reseler = $this->input->post('harga_batas_penawaran_reseler');
        $qty_produk = $this->input->post('qty_produk');
        $config['upload_path'] = './foto_produk/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('foto_produk')) {
            $fileData = $this->upload->data();
            $upload = [
                'nama_produk' => $nama_produk,
                'jenis_produk' => $jenis_produk,
                'harga_produk' => $harga_produk,
                'harga_batas_penawaran_reseler' => $harga_batas_penawaran_reseler,
                'ket_produk' => $ket_produk,
                'foto_produk' => $fileData['file_name'],
                'qty_produk' => $qty_produk,
                'id_user' => $id_user,
            ];
            $this->Global_model->update_produk($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'nama_produk' => $nama_produk,
                'jenis_produk' => $jenis_produk,
                'harga_produk' => $harga_produk,
                'harga_batas_penawaran_reseler' => $harga_batas_penawaran_reseler,
                'ket_produk' => $ket_produk,
                'qty_produk' => $qty_produk,
                'id_user' => $id_user,
            ];
            $this->Global_model->update_produk($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }

    function PembayaranBerhasil()
    {
        $headers = $this->input->request_headers();
        $callbackKey = isset($headers['X-CALLBACK-TOKEN']) ? $headers['X-CALLBACK-TOKEN'] : '';
        $validKey = 'hBExJ6Iwn6VRVMnrX60Jqdh877gLYOSsGzjPpXuKxMQgUzx1';
        if ($callbackKey === $validKey) {
            // Proses callback invoice dari Xendit

            // Contoh pengolahan callback invoice
            $payload = file_get_contents('php://input');
            $data = json_decode($payload, true);
            $where = [
                'no_order' => $data['external_id']
            ];
            $datakirim = [
                'sts_pembayaran' => $data['status'],
                'tanggal_bayar' => $data['paid_at'],
                'sts_pencairan' => 1
            ];
            $this->Global_model->update_ke_transaksi($datakirim, $where);
            // Masukan Data Ke Bagian Konter

            // Lakukan apa pun yang perlu dilakukan dengan data callback invoice

            // Mengirimkan respons sukses ke Xendit
            http_response_code(200);
            redirect('customer/pembayaranberhasil');
        } else {
            // Kunci callback tidak valid, tidak memproses callback invoice

            // Mengirimkan respons error ke Xendit
            http_response_code(401);
            echo 'Unauthorized';
        }
    }

    public function pembayaran_cod_view()
    {
        $data['title'] = 'PEMBAYARAN COD';
        $data['pembayaran'] = $this->Global_model->result_pembayaran();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('produk/pembayaran_cod_view', $data);
        $this->load->view('template/footer');
        $this->load->view('produk/ajax');
    }

    function approve_pembayaran($id_transaksi)
    {
        $where = [
            'id_transaksi' => $id_transaksi
        ];
        $datakirim = [
            'sts_pembayaran' => 'PAID',
            'tanggal_bayar' => date('Y-m-d H:i:s'),
        ];
        $this->Global_model->update_ke_transaksi($datakirim, $where);
        redirect('master/pembayaran_cod_view');
        die;
    }


    public function pencairan()
    {
        $data['title'] = 'PEMBAYARAN COD';
        $data['pembayaran'] = $this->Global_model->result_pembayaran();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('produk/pencairan', $data);
        $this->load->view('template/footer');
        $this->load->view('produk/ajax');
    }

    function pencairan_ke_bank($id_transaksi)
    {
        $row = $this->Global_model->row_pembayaran($id_transaksi);
        $where = [
            'id_transaksi' => $id_transaksi
        ];
        $datakirim = [
            'sts_pencairan' => 1,
            'tanggal_pencairan' => date('Y-m-d H:i:s'),
        ];
        $this->Global_model->update_ke_transaksi($datakirim, $where);
        $pesan = 'Anda Menerima Pencairan Dari No Order: ' . $row['no_order'] . ' Sejumlah ' . "Rp " . number_format($row['fee_reseller'], 2, ',', '.') . '';
        $this->notif_hp->notif_hp($row['id_user'], $pesan);
        redirect('master/pencairan');
        die;
    }

    // news

    function news()
    {
        $data['title'] = 'NEWS';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('news/index', $data);
        $this->load->view('template/footer');
        $this->load->view('news/ajax');
    }

    public function get_table_news()
    {
        $resultss = $this->Global_model->get_table_news();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] =  $angga->isi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_news . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_news . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_news(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_news(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_news()
    {
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_news($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    public function by_id_news($id_news)
    {

        $get_data = $this->Global_model->by_id_news($id_news);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_news($id_news)
    {
        $this->Global_model->delete_news($id_news);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_news_page($id_news)
    {
        $data['title'] = 'EDIT News';
        $data['row_produk'] = $this->Global_model->row_news($id_news);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('news/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('news/ajax');
    }

    public function edit_news()
    {
        $where = [
            'id_news' => $this->input->post('id_news')
        ];
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->update_news($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
            ];
            $this->Global_model->update_news($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }


    // banner_hero

    function banner_hero()
    {
        $data['title'] = 'BANNER HERO';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('banner_hero/index', $data);
        $this->load->view('template/footer');
        $this->load->view('banner_hero/ajax');
    }

    public function get_table_banner_hero()
    {
        $resultss = $this->Global_model->get_table_banner_hero();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] =  $angga->isi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_banner_hero . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_banner_hero . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_banner_hero(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_banner_hero(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_banner_hero()
    {
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|avif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_banner_hero($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    public function by_id_banner_hero($id_banner_hero)
    {

        $get_data = $this->Global_model->by_id_banner_hero($id_banner_hero);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_banner_hero($id_banner_hero)
    {
        $this->Global_model->delete_banner_hero($id_banner_hero);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_banner_hero_page($id_banner_hero)
    {
        $data['title'] = 'EDIT BANNER HERO';
        $data['row_produk'] = $this->Global_model->row_banner_hero($id_banner_hero);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('banner_hero/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('banner_hero/ajax');
    }

    public function edit_banner_hero()
    {
        $where = [
            'id_banner_hero' => $this->input->post('id_banner_hero')
        ];
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|avif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->update_banner_hero($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
            ];
            $this->Global_model->update_banner_hero($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }
    // banner

    function banner()
    {
        $data['title'] = 'SERVICE';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('banner/index', $data);
        $this->load->view('template/footer');
        $this->load->view('banner/ajax');
    }

    public function get_table_banner()
    {
        $resultss = $this->Global_model->get_table_banner();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_banner . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_banner . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_banner(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_banner(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_banner()
    {
        $judul = $this->input->post('judul');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_banner($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    public function by_id_banner($id_banner)
    {

        $get_data = $this->Global_model->by_id_banner($id_banner);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_banner($id_banner)
    {
        $this->Global_model->delete_banner($id_banner);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_banner_page($id_banner)
    {
        $data['title'] = 'EDIT BANNER';
        $data['row_produk'] = $this->Global_model->row_banner($id_banner);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('banner/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('banner/ajax');
    }

    public function edit_banner()
    {
        $where = [
            'id_banner' => $this->input->post('id_banner')
        ];
        $judul = $this->input->post('judul');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->update_banner($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'judul' => $judul,
            ];
            $this->Global_model->update_banner($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }



    // banner_detail

    function banner_detail()
    {
        $data['title'] = 'ABOUT DETAIL';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('banner_detail/index', $data);
        $this->load->view('template/footer');
        $this->load->view('banner_detail/ajax');
    }

    public function get_table_banner_detail()
    {
        $resultss = $this->Global_model->get_table_banner_detail();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_banner_detail . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_banner_detail . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_banner_detail(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_banner_detail(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_banner_detail()
    {
        $judul = $this->input->post('judul');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_banner_detail($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    public function by_id_banner_detail($id_banner_detail)
    {

        $get_data = $this->Global_model->by_id_banner_detail($id_banner_detail);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_banner_detail($id_banner_detail)
    {
        $this->Global_model->delete_banner_detail($id_banner_detail);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_banner_detail_page($id_banner_detail)
    {
        $data['title'] = 'EDIT BANNER DETAIL';
        $data['row_produk'] = $this->Global_model->row_banner_detail($id_banner_detail);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('banner_detail/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('banner_detail/ajax');
    }

    public function edit_banner_detail()
    {
        $where = [
            'id_banner_detail' => $this->input->post('id_banner_detail')
        ];
        $judul = $this->input->post('judul');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->update_banner_detail($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'judul' => $judul,
            ];
            $this->Global_model->update_banner_detail($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }

    // client

    function client()
    {
        $data['title'] = 'CLIENT';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('client/index', $data);
        $this->load->view('template/footer');
        $this->load->view('client/ajax');
    }

    public function get_table_client()
    {
        $resultss = $this->Global_model->get_table_client();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] =  $angga->isi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_client . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_client . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_client(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_client(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_client()
    {
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_client($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    public function by_id_client($id_client)
    {

        $get_data = $this->Global_model->by_id_client($id_client);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_client($id_client)
    {
        $this->Global_model->delete_client($id_client);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_client_page($id_client)
    {
        $data['title'] = 'EDIT client';
        $data['row_produk'] = $this->Global_model->row_client($id_client);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('client/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('client/ajax');
    }

    public function edit_client()
    {
        $where = [
            'id_client' => $this->input->post('id_client')
        ];
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->update_client($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'judul' => $judul,
                'isi' => $isi,
            ];
            $this->Global_model->update_client($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }


    // kontak

    function kontak()
    {
        $data['title'] = 'KONTAK';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('kontak/index', $data);
        $this->load->view('template/footer');
        $this->load->view('kontak/ajax');
    }

    public function get_table_kontak()
    {
        $resultss = $this->Global_model->get_table_kontak();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_kontak;
            $row[] =  $angga->email;
            $row[] =  $angga->message;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_kontak . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_kontak(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_kontak(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_kontak($id_kontak)
    {

        $get_data = $this->Global_model->by_id_kontak($id_kontak);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_kontak($id_kontak)
    {
        $this->Global_model->delete_kontak($id_kontak);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function simpan_komentar()
    {
        $id_news = $this->input->post('id_news');
        $nama_kontak = $this->input->post('nama_kontak');
        $email = $this->input->post('email');
        $message = $this->input->post('message');
        $upload = [
            'id_news' => $id_news,
            'nama_kontak' => $nama_kontak,
            'email' => $email,
            'message' => $message,
        ];
        $this->Global_model->add_komentar($upload);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('landing_musang/news_detail/' . $id_news);
    }

    public function simpan_komentar_product()
    {
        $id_product = $this->input->post('id_product');
        $nama_kontak = $this->input->post('nama_kontak');
        $email = $this->input->post('email');
        $message = $this->input->post('message');
        $upload = [
            'id_product' => $id_product,
            'nama_kontak' => $nama_kontak,
            'email' => $email,
            'message' => $message,
        ];
        $this->Global_model->add_komentar_product($upload);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('landing_new/product_detail/' . $id_product);
    }

    public function simpan_kontak()
    {
        $telpon = $this->input->post('telpon');
        $nama_kontak = $this->input->post('nama_kontak');
        $email = $this->input->post('email');
        $message = $this->input->post('message');
        $upload = [
            'telpon' => $telpon,
            'nama_kontak' => $nama_kontak,
            'email' => $email,
            'message' => $message,
        ];
        $this->Global_model->add_komentar_1($upload);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('landing_musang/contact');
    }



    // product



    public function get_table_product()
    {
        $resultss = $this->Global_model->get_table_product();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] =  $angga->isi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_product . "','detail'" . ')"><i class="fas fa fa-eye"></i> Detail </a><a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_product . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_product . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_product(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_product(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function by_id_keluar($id_product)
    {

        $get_data = $this->Global_model->by_id_produk_keluar($id_product);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function by_id_product($id_product)
    {

        $get_data = $this->Global_model->by_id_produk($id_product);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_product($id_product)
    {
        $this->Global_model->delete_product($id_product);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function hapus_product_keluar($id_product)
    {
        $this->Global_model->delete_product_keluar($id_product);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }



    public function update_deksripsi_produk()
    {
        $id_product = $this->input->post('id_product');
        $judul_deskripsi = $this->input->post('judul_deskripsi');
        $isi_deskripsi = $this->input->post('isi_deskripsi');
        $where = [
            'id_product' => $id_product
        ];
        $upload = [
            'id_product' => $id_product,
            'judul_deskripsi' => $judul_deskripsi,
            'isi_deskripsi' => $isi_deskripsi,
        ];
        $this->Global_model->update_product($upload, $where);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('master/detail_product/' . $id_product);
    }

    public function update_fungsionalitas_produk()
    {
        $id_product = $this->input->post('id_product');
        $isi_fungsionalitas = $this->input->post('isi_fungsionalitas');
        $where = [
            'id_product' => $id_product
        ];
        $upload = [
            'id_product' => $id_product,
            'isi_fungsionalitas' => $isi_fungsionalitas,
        ];
        $this->Global_model->update_product($upload, $where);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('master/detail_product/' . $id_product);
    }

    public function update_fungsionalitas_our_produk()
    {
        $id_our_product = $this->input->post('id_our_product');
        $isi_fungsionalitas = $this->input->post('isi_fungsionalitas');
        $where = [
            'id_our_product' => $id_our_product
        ];
        $upload = [
            'id_our_product' => $id_our_product,
            'isi_fungsionalitas' => $isi_fungsionalitas,
        ];
        $this->Global_model->update_our_product($upload, $where);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('master/detail_our_product/' . $id_our_product);
    }

    public function update_benefit_produk()
    {
        $id_product = $this->input->post('id_product');
        $benefit = $this->input->post('benefit');
        $where = [
            'id_product' => $id_product
        ];
        $upload = [
            'id_product' => $id_product,
            'benefit' => $benefit,
        ];
        $this->Global_model->update_product($upload, $where);
        $this->session->set_flashdata('pesan', ' Berhasil!!');
        redirect('master/detail_product/' . $id_product);
    }



    public function update_fungsionalitas_image_produk()
    {
        $isi_fungsionalitas_image = $this->input->post('isi_fungsionalitas_image');
        $id_product = $this->input->post('id_product');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar_fungsionalitas')) {
            $fileData = $this->upload->data();
            $upload = [
                'id_product' => $id_product,
                'isi_fungsionalitas_image' => $isi_fungsionalitas_image,
                'gambar_fungsionalitas' => $fileData['file_name'],
            ];
            $this->Global_model->add_image_fungsionalitas_product($upload);
            $this->session->set_flashdata('pesan', ' Berhasil!!');
            redirect('master/detail_product/' . $id_product);
        } else {
            $upload = [
                'id_product' => $id_product,
                'isi_fungsionalitas_image' => $isi_fungsionalitas_image,
            ];
            $this->Global_model->add_image_fungsionalitas_product($upload);
            $this->session->set_flashdata('pesan', ' Berhasil!!');
            redirect('master/detail_product/' . $id_product);
        }
    }


    public function get_table_product_image_fungsionalitas($id_product)
    {
        $resultss = $this->Global_model->get_table_product_image_fungsionalitas($id_product);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar_fungsionalitas . '"><img src="' . base_url('gambar/') . $angga->gambar_fungsionalitas . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->isi_fungsionalitas_image;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id_fungsionalitas(' . "'" . $angga->id_product_fungsionalitas . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_product_image_fungsionalitas($id_product),
            "recordsFiltered" => $this->Global_model->count_filtered_data_product_image_fungsionalitas($id_product),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function by_id_fungsionalitas($id_product_fungsionalitas)
    {

        $get_data = $this->Global_model->by_id_product_fungsionalitas($id_product_fungsionalitas);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_product_fungsionalitas($id_product_fungsionalitas)
    {
        $this->Global_model->delete_product_image_fungsionalitas($id_product_fungsionalitas);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function update_produk_component()
    {
        $judul = $this->input->post('judul');
        $isi = $this->input->post('isi');
        $id_product = $this->input->post('id_product');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif|pdf';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar_component')) {
            $fileData = $this->upload->data();
            $upload = [
                'id_product' => $id_product,
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_component($upload);
            $this->session->set_flashdata('pesan', ' Berhasil!!');
            redirect('master/detail_product/' . $id_product);
        } else {
            $upload = [
                'id_product' => $id_product,
                'judul' => $judul,
                'isi' => $isi,
            ];
            $this->Global_model->add_component($upload);
            $this->session->set_flashdata('pesan', ' Berhasil!!');
            redirect('master/detail_product/' . $id_product);
        }
    }


    public function get_table_product_component($id_product)
    {
        $resultss = $this->Global_model->get_table_product_component($id_product);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a target="_blank" href="' . base_url('gambar/') . $angga->gambar . '">' . $angga->gambar . '</a>';
            $row[] =  $angga->judul;
            $row[] =  $angga->isi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id_component(' . "'" . $angga->id_product_component . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_product_component($id_product),
            "recordsFiltered" => $this->Global_model->count_filtered_data_product_component($id_product),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_component($id_product_component)
    {

        $get_data = $this->Global_model->by_id_product_component($id_product_component);
        $output = [
            "get_data" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_product_component($id_product_component)
    {
        $this->Global_model->delete_product_image_component($id_product_component);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    // our_product

    function our_product()
    {
        $data['master_kategori'] = $this->Global_model->get_master_kategori();
        $data['title'] = 'OUR PRODUCT';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('our_product/index', $data);
        $this->load->view('template/footer');
        $this->load->view('our_product/ajax');
    }

    public function get_table_our_product()
    {
        $resultss = $this->Global_model->get_table_our_product();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  ' <a href="' . base_url('gambar/') . $angga->gambar . '"><img src="' . base_url('gambar/') . $angga->gambar . '" style="width:100px;" alt=""></a>';
            $row[] =  $angga->judul;
            $row[] =  $angga->isi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_our_product . "','detail'" . ')"><i class="fas fa fa-eye"></i> Detail </a><a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_our_product . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_our_product . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_our_product(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_our_product(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_our_product()
    {
        $id_product_kategori = $this->input->post('id_product_kategori');
        $judul = $this->input->post('judul');
        $harga = $this->input->post('harga');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'id_product_kategori' => $id_product_kategori,
                'judul' => $judul,
                'harga' => $harga,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->add_our_product($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    public function by_id_our_product($id_our_product)
    {

        $get_data = $this->Global_model->by_id_our_product($id_our_product);
        $output = [
            "get_our_product" => $get_data,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_our_product($id_our_product)
    {
        $this->Global_model->delete_our_product($id_our_product);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_our_product_page($id_our_product)
    {
        $data['title'] = 'EDIT OUR PRODUCT';
        $data['master_kategori'] = $this->Global_model->get_master_kategori();
        $data['row_produk'] = $this->Global_model->row_our_product($id_our_product);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('our_product/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('our_product/ajax');
    }

    function detail_our_product($id_our_product)
    {
        $data['title'] = 'DETAIL OUR PRODUCT';
        $data['row_produk'] = $this->Global_model->row_our_product($id_our_product);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('our_product/detail', $data);
        $this->load->view('template/footer');
        $this->load->view('our_product/ajax');
    }

    public function edit_our_product()
    {
        $where = [
            'id_our_product' => $this->input->post('id_our_product')
        ];
        $judul = $this->input->post('judul');
        $harga = $this->input->post('harga');
        $id_product_kategori = $this->input->post('id_product_kategori');
        $isi = $this->input->post('isi');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'judul' => $judul,
                'harga' => $harga,
                'id_product_kategori' => $id_product_kategori,
                'isi' => $isi,
                'gambar' => $fileData['file_name'],
            ];
            $this->Global_model->update_our_product($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'id_product_kategori' => $id_product_kategori,
                'judul' => $judul,
                'harga' => $harga,
                'isi' => $isi,
            ];
            $this->Global_model->update_our_product($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }

    // SAICO

    function product()
    {
        $data['title'] = 'PRODUK';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/index', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax');
    }

    function product_keluar()
    {
        $data['title'] = 'PRODUK KELUAR';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/product_keluar', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax');
    }

    public function get_table_produk_saico()
    {
        $resultss = $this->Global_model->get_table_product();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->kode_produk;
            $row[] =  $angga->nama_produk;
            $row[] =  $angga->jenis_produk;
            $row[] =  "Rp " . number_format($angga->harga_modal_produk, 2, ',', '.');
            $row[] =  "Rp " . number_format($angga->harga_produk, 2, ',', '.');
            $row[] =  $angga->qty;
            $row[] = '<img src="https://jmtm-ams2.kintekindo.net/render_qr/qrcode_kms_mc/' . $angga->kode_produk . '" alt="Admin" width="100" height="100">';
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_produk . "','detail'" . ')"><i class="fas fa fa-eye"></i> Detail </a><a href="javascript:;"  class="btn btn-block btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_produk . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_produk . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_product(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_product(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function get_table_produk_keluar_saico()
    {
        $resultss = $this->Global_model->get_table_product_keluar();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->kode_produk;
            $row[] =  $angga->nama_produk;
            $row[] =  $angga->jenis_produk;
            $row[] =  "Rp " . number_format($angga->harga_modal_produk, 2, ',', '.');
            $row[] =  "Rp " . number_format($angga->harga_produk, 2, ',', '.');
            $row[] =  $angga->qty;
            $row[] = '<img src="https://jmtm-ams2.kintekindo.net/render_qr/qrcode_kms_mc/' . $angga->kode_produk . '" alt="Admin" width="100" height="100">';
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-info" onClick="by_id_keluar(' . "'" . $angga->id_produk . "','detail'" . ')"><i class="fas fa fa-eye"></i> Detail </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id_keluar(' . "'" . $angga->id_produk . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_product_keluar(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_product_keluar(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    function edit_product_page($id_product)
    {
        $data['title'] = 'EDIT PRODUCT';
        $data['row_produk'] = $this->Global_model->row_product($id_product);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax');
    }



    public function get_row_product($kode_produk)
    {

        $get_produk = $this->Global_model->by_id_produk_kode($kode_produk);
        $output = [
            "produk" => $get_produk,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_produk($id_produk)
    {

        $get_produk = $this->Global_model->by_id_produk($id_produk);
        $output = [
            "get_produk" => $get_produk,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    function detail_product($id_product)
    {
        $data['title'] = 'DETAIL PRODUCT';
        $data['row_produk'] = $this->Global_model->row_product($id_product);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/detail', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax');
    }

    public function tambah_product()
    {
        // Generate kode produk secara otomatis
        $kode_produk = $this->Global_model->get_kode_random();
        $nama_produk = $this->input->post('nama_produk');
        // Ambil input dari form
        $jenis_produk = $this->input->post('jenis_produk');
        $ukuran = $this->input->post('ukuran');
        $warna = $this->input->post('warna');
        $satuan = $this->input->post('satuan');
        $lokasi = $this->input->post('lokasi');
        $tanggal_masuk = $this->input->post('tanggal_masuk');
        $harga_produk = $this->input->post('harga_produk');
        $harga_modal_produk = $this->input->post('harga_modal_produk');
        $qty = $this->input->post('qty');
        // Konfigurasi upload gambar
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);

        // Cek jika gambar diupload
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            // Jika gambar diupload, simpan nama gambar
            $gambar = $fileData['file_name'];
        } else {
            // Jika gambar tidak diupload, set gambar sebagai NULL atau string kosong
            $gambar = null;  // Atau gunakan '' jika ingin string kosong
        }

        // Data yang akan dimasukkan ke dalam database
        $upload = [
            'kode_produk' => $kode_produk,
            'nama_produk' => $nama_produk,
            'jenis_produk' => $jenis_produk,
            'ukuran' => $ukuran,
            'warna' => $warna,
            'satuan' => $satuan,
            'lokasi' => $lokasi,
            'harga_produk' => $harga_produk,
            'harga_modal_produk' => $harga_modal_produk,
            'qty' => $qty,
            'tanggal_masuk' => $tanggal_masuk,
            'gambar' => $gambar,  // Jika tidak ada gambar, akan memasukkan null atau string kosong
        ];
        // Memasukkan data produk ke dalam database
        $this->Global_model->add_product($upload);
        // Mengirimkan respons sukses dalam format JSON
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function tambah_product_keluar($kode_produk)
    {
        // Generate kode produk secara otomatis
        $produk = $this->Global_model->by_id_produk_kode($kode_produk);
        // Data yang akan dimasukkan ke dalam database
        $upload = [
            'kode_produk' => $produk['kode_produk'],
            'nama_produk' => $produk['nama_produk'],
            'jenis_produk' => $produk['jenis_produk'],
            'ukuran' => $produk['ukuran'],
            'warna' => $produk['warna'],
            'satuan' => $produk['satuan'],
            'lokasi' => $produk['lokasi'],
            'harga_produk' => $produk['harga_produk'],
            'harga_modal_produk' => $produk['harga_modal_produk'],
            'qty' => $produk['qty'],
            'tanggal_masuk' => $produk['tanggal_masuk'],
            'gambar' => $produk['gambar'],  // Jika tidak ada gambar, akan memasukkan null atau string kosong
        ];
        // Memasukkan data produk ke dalam database
        $this->Global_model->add_product_keluar($upload);
        // Mengirimkan respons sukses dalam format JSON
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function edit_product()
    {
        $where = [
            'id_produk' => $this->input->post('id_produk')
        ];
        $nama_produk = $this->input->post('nama_produk');
        // Ambil input dari form
        $jenis_produk = $this->input->post('jenis_produk');
        $ukuran = $this->input->post('ukuran');
        $warna = $this->input->post('warna');
        $satuan = $this->input->post('satuan');
        $lokasi = $this->input->post('lokasi');
        $tanggal_masuk = $this->input->post('tanggal_masuk');
        $harga_produk = $this->input->post('harga_produk');
        $harga_modal_produk = $this->input->post('harga_modal_produk');
        $qty = $this->input->post('qty');
        $config['upload_path'] = './gambar/';
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            $upload = [
                'nama_produk' => $nama_produk,
                'jenis_produk' => $jenis_produk,
                'ukuran' => $ukuran,
                'warna' => $warna,
                'satuan' => $satuan,
                'lokasi' => $lokasi,
                'tanggal_masuk' => $tanggal_masuk,
                'harga_produk' => $harga_produk,
                'harga_modal_produk' => $harga_modal_produk,
                'qty' => $qty,
                'gambar' => $fileData['file_name'],  // Jika tidak ada gambar, akan memasukkan null atau string kosong
            ];
            $this->Global_model->update_product($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $upload = [
                'nama_produk' => $nama_produk,
                'jenis_produk' => $jenis_produk,
                'ukuran' => $ukuran,
                'warna' => $warna,
                'satuan' => $satuan,
                'lokasi' => $lokasi,
                'harga_produk' => $harga_produk,
                'harga_modal_produk' => $harga_modal_produk,
                'qty' => $qty,
                'tanggal_masuk' => $tanggal_masuk,
            ];
            $this->Global_model->update_product($upload, $where);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }

    public function hapus_produk($id_produk)
    {
        $this->Global_model->delete_produk($id_produk);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function stok_opname()
    {
        $data['title'] = 'STOK OPNAME';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/stok_opname', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_stok_opname');
    }

    public function get_table_stok_opname()
    {
        $resultss = $this->Global_model->get_table_stok_opname();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  date('d F Y', strtotime($angga->tanggal_stok_opname));
            $row[] = date('d F Y', strtotime($angga->mulai_stok_opname));
            $row[] = date('d F Y', strtotime($angga->selesai_stok_opname));
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_stok_opname . "','kelola'" . ')"><i class="fas fa fa-eye"></i> Kelola SOP </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_stok_opname . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_stok_opname(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_stok_opname(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    function kelola_stok_opname_page($id_stok_opname)
    {
        $data['title'] = 'EDIT STOK OPNAME';
        $data['row_sop'] = $this->Global_model->row_stok_opname($id_stok_opname);
        $data['result_produk'] = $this->Global_model->result_product();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/kelola_stok_opname', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_stok_opname');
    }

    function edit_stok_opname_page($id_product)
    {
        $data['title'] = 'EDIT STOK OPNAME';
        $data['row_produk'] = $this->Global_model->row_product($id_product);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_stok_opname');
    }

    function detail_stok_opname($id_product)
    {
        $data['title'] = 'STOK OPNAME';
        $data['row_produk'] = $this->Global_model->row_product($id_product);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/detail', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_stok_opname');
    }

    public function by_id_stok_opname($id_stok_opname)
    {

        $get_stok_opname = $this->Global_model->by_id_stok_opname($id_stok_opname);
        $output = [
            "get_stok_opname" => $get_stok_opname,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function tambah_stok_opname()
    {
        $tanggal_stok_opname = $this->input->post('tanggal_stok_opname');
        $mulai_stok_opname = $this->input->post('mulai_stok_opname');
        $selesai_stok_opname = $this->input->post('selesai_stok_opname');
        $upload = [
            'tanggal_stok_opname' => $tanggal_stok_opname,
            'mulai_stok_opname' => $mulai_stok_opname,
            'selesai_stok_opname' => $selesai_stok_opname,
        ];
        $this->Global_model->add_stok_opname($upload);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }




    public function edit_stok_opname()
    {
        $where = [
            'id_stok_opname' => $this->input->post('id_stok_opname')
        ];
        $tanggal_stok_opname = $this->input->post('tanggal_stok_opname');
        $mulai_stok_opname = $this->input->post('mulai_stok_opname');
        $selesai_stok_opname = $this->input->post('selesai_stok_opname');
        $upload = [
            'tanggal_stok_opname' => $tanggal_stok_opname,
            'mulai_stok_opname' => $mulai_stok_opname,
            'selesai_stok_opname' => $selesai_stok_opname,
        ];
        $this->Global_model->update_product($upload, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function hapus_stok_opname($id_stok_opname)
    {
        $this->Global_model->delete_stok_opname($id_stok_opname);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function tambah_detail_stok_opname()
    {
        $qty_awal_stok_opname = $this->input->post('qty_awal_stok_opname');
        $qty_fisik_stok_opname = $this->input->post('qty_fisik_stok_opname');
        $deskripsi = $this->input->post('deskripsi');
        $id_stok_opname = $this->input->post('id_stok_opname');
        $id_produk = $this->input->post('id_produk_form');
        if ($qty_awal_stok_opname > $qty_fisik_stok_opname) {
            // Jika stok awal lebih banyak dari stok fisik, berarti minus
            $total_selisih = $qty_awal_stok_opname - $qty_fisik_stok_opname; // Selisih negatif secara otomatis
            $status = 1; // Status minus
        } elseif ($qty_awal_stok_opname < $qty_fisik_stok_opname) {
            // Jika stok fisik lebih banyak dari stok awal, berarti plus
            $total_selisih = $qty_fisik_stok_opname - $qty_awal_stok_opname; // Selisih positif
            $status = 2; // Status plus
        } else {
            // Jika keduanya sama, berarti balance
            $total_selisih = 0; // Tidak ada selisih
            $status = 3; // Status balance
        }
        $upload = [
            'id_stok_opname' => $id_stok_opname,
            'id_produk' => $id_produk,
            'qty_awal_stok_opname' => $qty_awal_stok_opname,
            'qty_fisik_stok_opname' => $qty_fisik_stok_opname,
            'qty_selisih_stok_opname' => $total_selisih,
            'status_sop' => $status,
            'deskripsi' => $deskripsi,
        ];
        $cek_sudah_ada = $this->Global_model->cek_detail_sop($id_stok_opname, $id_produk);
        if ($cek_sudah_ada) {
            $this->output->set_content_type('application/json')->set_output(json_encode('sudah_ada'));
        } else {
            $this->Global_model->add_detail_stok_opname($upload);
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        }
    }

    public function get_table_detail_stok_opname($id_stok_opname)
    {
        $resultss = $this->Global_model->get_table_detail_stok_opname($id_stok_opname);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->kode_produk;
            $row[] =  $angga->nama_produk;
            $row[] =  $angga->qty_awal_stok_opname . ' Pcs';
            $row[] =  $angga->qty_fisik_stok_opname . ' Pcs';
            $row[] =  $angga->qty_selisih_stok_opname . ' Pcs';
            if ($angga->status_sop == 1) {
                $row[] =  '<label for="" class="badge badge-success">Terjual</label>';
            } else if ($angga->status_sop == 2) {
                $row[] =  '<label for="" class="badge badge-warning">Plus</label>';
            }
            $row[] =  $angga->deskripsi;
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_detail_stok_opname  . "','hapus_sop'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_detail_stok_opname($id_stok_opname),
            "recordsFiltered" => $this->Global_model->count_filtered_data_detail_stok_opname($id_stok_opname),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function hapus_detail_stok_opname($id_detail_stok_opname)
    {
        $this->Global_model->delete_detail_stok_opname($id_detail_stok_opname);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    // PENJUALAN

    function penjualan()
    {
        $data['title'] = 'PENJUALAN';
        $data['result_produk'] = $this->Global_model->result_product();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/penjualan', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_penjualan');
    }


    function laporan_penjualan()
    {
        $data['title'] = 'LAPORAN PENJUALAN';
        $data['result_produk'] = $this->Global_model->result_product();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/laporan_penjualan', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_laporan_penjualan');
    }

    public function get_table_penjualan_saico()
    {
        // Ambil data penjualan dari model
        $resultss = $this->Global_model->get_table_penjualan();
        $data = [];
        $no = $_POST['start']; // Start untuk pagination
        $total_harga_all = 0;  // Inisialisasi total harga
        $total_harga_modal_all = 0;
        $total_qty_all = 0;
        $total_fee_all = 0;
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no; // Menambahkan nomor urut
            $row[] = $angga->kode_produk; // Kode produk
            $row[] = $angga->nama_produk; // Nama produk
            $row[] = $angga->qty_penjualan;
            $row[] = "Rp " . number_format($angga->harga_modal_produk, 2, ',', '.'); // Format harga produk
            $row[] = "Rp " . number_format($angga->harga_produk, 2, ',', '.'); // Format harga produk
            $row[] = "Rp " . number_format($angga->harga_produk - $angga->harga_modal_produk, 2, ',', '.'); // Format total harga per transaksi
            $row[] = $angga->tgl_penjualan; // Tanggal penjualan
            $row[] = $angga->platform;
            $row[] = '<a href="javascript:;" class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_penjualan . "','hapus'" . ')"><i class="fas fa fa-trash"></i> </a>'; // Tombol hapus

            // Tambahkan total harga seluruh transaksi
            $total_harga_all += $angga->harga_produk * $angga->qty_penjualan;
            $total_harga_modal_all += $angga->harga_modal_produk * $angga->qty_penjualan;
            $total_qty_all += $angga->qty_penjualan;
            $total_fee_all = $total_harga_all - $total_harga_modal_all;

            // Tambahkan baris data ke array
            $data[] = $row;
        }

        // Format total harga seluruh transaksi
        $formatted_total_harga = "Rp " . number_format($total_harga_all, 2, ',', '.');
        $formatted_total_harga_modal = "Rp " . number_format($total_harga_modal_all, 2, ',', '.');
        $formatted_total_fee_all = "Rp " . number_format($total_fee_all, 2, ',', '.');
        // Kirimkan response ke DataTables
        $output = array(
            "draw" => $_POST['draw'], // DataTables draw counter
            "recordsTotal" => $this->Global_model->count_all_data_penjualan(), // Total data tanpa filter
            "recordsFiltered" => $this->Global_model->count_filtered_data_penjualan(), // Total data setelah filter
            "data" => $data, // Data yang ditampilkan dalam tabel
            "total_harga_seluruh" => $formatted_total_harga, // Total harga seluruh penjualan yang 
            "total_harga_modal_all" => $formatted_total_harga_modal,
            "total_qty_all" => $total_qty_all,
            "total_fee_all" => $formatted_total_fee_all,
        );

        // Outputkan response dalam format JSON
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_penjualan()
    {
        $id_produk = $this->input->post('id_produk');
        $row_produk = $this->Global_model->row_produk($id_produk);
        $qty_penjualan = $this->input->post('qty_penjualan');
        $tgl_penjualan = $this->input->post('tgl_penjualan');
        $platform = $this->input->post('platform');
        $total_penjualan = $row_produk['harga_produk'] * $qty_penjualan;
        $upload = [
            'id_produk' => $id_produk,
            'qty_penjualan' => $qty_penjualan,
            'tgl_penjualan' => $tgl_penjualan,
            'total_harga' => $total_penjualan,
            'platform' => $platform,
        ];

        if ($qty_penjualan > $row_produk['qty']) {
            $upload = [
                'status' => 'tidak_sesuai',
                'qty_sisa' => $row_produk['qty']
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($upload));
        } else {
            // Memasukkan data produk ke dalam database
            $this->Global_model->add_penjualan($upload);

            $where = [
                'id_produk' => $this->input->post('id_produk')
            ];
            $upload = [
                'qty' => $row_produk['qty'] - $qty_penjualan,
            ];
            $this->Global_model->update_produk($upload, $where);
            // Mengirimkan respons sukses dalam format JSON
            $upload = [
                'status' => 'sesuai',
            ];
            $this->output->set_content_type('application/json')->set_output(json_encode($upload));
        }
    }

    public function hapus_penjualan($id_penjualan)
    {
        $row_penjualan = $this->Global_model->row_penjualan($id_penjualan);
        $where = [
            'id_produk' => $row_penjualan['id_produk']
        ];
        $upload = [
            'qty' => $row_penjualan['qty'] + $row_penjualan['qty_penjualan'],
        ];
        $this->Global_model->update_produk($upload, $where);
        $this->Global_model->delete_penjualan($id_penjualan);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function laporan_sop()
    {
        $data['title'] = 'LAPORAN STOK OPNAME';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/laporan_stok_opname', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_laporan_stok_opname');
    }

    public function get_table_laporan_stok_opname()
    {
        $resultss = $this->Global_model->get_table_stok_opname();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  date('d F Y', strtotime($angga->tanggal_stok_opname));
            $row[] = date('d F Y', strtotime($angga->mulai_stok_opname));
            $row[] = date('d F Y', strtotime($angga->selesai_stok_opname));
            $row[] = '<a href="javascript:;"  class="btn btn-block btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_stok_opname . "','kelola'" . ')"><i class="fas fa fa-eye"></i> Kelola SOP </a> <a href="javascript:;"  class="btn btn-block btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_stok_opname . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_stok_opname(),
            "recordsFiltered" => $this->Global_model->count_filtered_data_stok_opname(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    function kelola_laporan_stok_opname_page($id_stok_opname)
    {
        $data['title'] = 'DETAIL LAPORAN STOK OPNAME';
        $data['row_sop'] = $this->Global_model->row_stok_opname($id_stok_opname);
        $data['result_produk'] = $this->Global_model->result_product();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar', $data);
        $this->load->view('template/sidebar');
        $this->load->view('product/kelola_laporan_stok_opname', $data);
        $this->load->view('template/footer');
        $this->load->view('product/ajax_laporan_stok_opname');
    }

    public function get_table_detail_laporan_stok_opname($id_stok_opname)
    {
        $resultss = $this->Global_model->get_table_detail_stok_opname($id_stok_opname);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->kode_produk;
            $row[] =  $angga->nama_produk;
            $row[] =  $angga->ukuran;
            $row[] =  $angga->warna;
            $row[] =  $angga->qty_awal_stok_opname . ' Pcs';
            $row[] =  $angga->qty_fisik_stok_opname . ' Pcs';
            $row[] =  $angga->qty_selisih_stok_opname . ' Pcs';
            if ($angga->status_sop == 1) {
                $row[] =  '<label for="" class="badge badge-success">Terjual</label>';
            } else if ($angga->status_sop == 2) {
                $row[] =  '<label for="" class="badge badge-warning">Plusing</label>';
            }
            $row[] =  $angga->deskripsi;
            $row[] =  $angga->lokasi;
            $data[] = $row;
        }
        // $qty_awal = "Rp " . number_format($qty_awal, 2, ',', '.');
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Global_model->count_all_data_detail_stok_opname($id_stok_opname),
            "recordsFiltered" => $this->Global_model->count_filtered_data_detail_stok_opname($id_stok_opname),
            "data" => $data,
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
}
