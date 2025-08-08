<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Widya extends CI_Controller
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
        $data['id_kategori_aktif'] = $id_kategori;
        $this->load->view('template_widya/header');
        $this->load->view('widya/landing/index', $data);
        $this->load->view('template_widya/footer');
        $this->load->view('widya/landing/ajax');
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
}
