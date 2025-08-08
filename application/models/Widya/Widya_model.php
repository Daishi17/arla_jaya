<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Widya_model extends CI_Model
{
    public function add_pegawai($data)
    {
        $this->db->insert('tbl_pegawai', $data);
        return $this->db->affected_rows();
    }
    public function by_id_pegawai($id_pegawai)
    {
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('tbl_pegawai.id_pegawai', $id_pegawai);
        $query = $this->db->get();
        return $query->row_array();
    }

    // Ambil semua produk (opsional filter berdasarkan kategori)
    public function get_all($id_kategori = null)
    {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori');

        if ($id_kategori !== null) {
            $this->db->where('produk.id_kategori', $id_kategori);
        }

        return $this->db->get()->result();
    }

    public function get_by_id($id_produk)
    {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori');
        $this->db->where('produk.id_produk', $id_produk);
        return $this->db->get()->row(); // hasil 1 baris
    }


    public function get_kategori()
    {
        return $this->db->get('kategori')->result();
    }


    public function simpan_transaksi($nama, $total)
    {
        $invoice = 'INV' . time(); // contoh invoice otomatis
        $data = [
            'nama_pelanggan' => $nama,
            'id_pegawai' => $this->session->userdata('id_pegawai'),
            'total' => $total,
            'invoice_number' => $invoice,
            'status' => 'pending'
        ];
        $this->db->insert('transaksi', $data);
        return $this->db->insert_id();
    }


    public function simpan_detail($transaksi_id, $item)
    {
        $data = [
            'id_transaksi' => $transaksi_id,
            'id_produk' => $item['id'],
            'nama_produk' => $item['nama'],
            'harga' => $item['harga'],
            'qty' => $item['qty'],
            'subtotal' => $item['harga'] * $item['qty']
        ];
        $this->db->insert('transaksi_detail', $data);

        // Kurangi stok produk
        $this->db->set('stok', 'stok - ' . (int) $item['qty'], false);
        $this->db->where('id_produk', $item['id']);
        $this->db->update('produk');
    }



    public function proses_apriori($min_support = 0.1, $min_confidence = 0.3)
    {
        $this->db->truncate('rules_apriori');

        $transactions = $this->db
            ->select('id_transaksi, id_produk')
            ->get('transaksi_detail')->result();

        $baskets = [];
        foreach ($transactions as $row) {
            $baskets[$row->id_transaksi][] = $row->id_produk;
        }

        $total_transactions = count($baskets);

        // ================================
        // 1. HITUNG SUPPORT ITEM TUNGGAL
        // ================================
        $item_counts = [];
        foreach ($baskets as $trx) {
            foreach ($trx as $item) {
                $item_counts[$item] = ($item_counts[$item] ?? 0) + 1;
            }
        }

        $frequent_items = [];
        foreach ($item_counts as $item => $count) {
            $support = $count / $total_transactions; // <<<  RUMUS SUPPORT DI SINI
            if ($support >= $min_support) {
                $frequent_items[$item] = $support;
            }
        }

        // ================================
        // 2. HITUNG SUPPORT PASANGAN ITEM
        // ================================
        $pair_counts = [];
        foreach ($baskets as $trx) {
            $unique = array_unique($trx);
            $pairs = $this->combinations($unique, 2);
            foreach ($pairs as $pair) {
                sort($pair);
                $key = implode(',', $pair);
                $pair_counts[$key] = ($pair_counts[$key] ?? 0) + 1;
            }
        }

        foreach ($pair_counts as $key => $count) {
            $items = explode(',', $key);
            $support = $count / $total_transactions; // <<<  RUMUS SUPPORT UNTUK PASANGAN DI SINI

            if ($support >= $min_support) {
                foreach ($items as $i => $base) {
                    $target = $items[1 - $i];

                    //  RUMUS CONFIDENCE:
                    // confidence(A → B) = support(A ∪ B) / support(A)
                    $confidence = $support / ($frequent_items[$base] ?? 1); // <<<  CONFIDENCE DI SINI

                    if ($confidence >= $min_confidence) {
                        $this->db->insert('rules_apriori', [
                            'itemset' => $base,
                            'rekomendasi' => $target,
                            'support' => $support,
                            'confidence' => $confidence
                        ]);
                    }
                }
            }
        }
    }


    private function combinations($array, $r)
    {
        $n = count($array);
        if ($r > $n) return [];

        $results = [];
        $indexes = range(0, $r - 1);
        while (true) {
            $results[] = array_map(function ($i) use ($array) {
                return $array[$i];
            }, $indexes);

            $i = $r - 1;
            while ($i >= 0 && $indexes[$i] == $n - $r + $i) $i--;
            if ($i < 0) break;
            $indexes[$i]++;
            for ($j = $i + 1; $j < $r; $j++) {
                $indexes[$j] = $indexes[$j - 1] + 1;
            }
        }
        return $results;
    }

    public function get_rekomendasi_from_cart($produk_ids = [])
    {
        if (empty($produk_ids)) return [];

        // Pastikan semua dalam bentuk string agar cocok dengan LIKE
        $produk_ids = array_map('strval', $produk_ids);

        // Ambil semua rules yang mengandung itemset mirip dengan produk di cart
        $this->db->group_start();
        foreach ($produk_ids as $id) {
            $this->db->or_like('itemset', $id); // contoh: itemset = "1,2"
        }
        $this->db->group_end();
        $query = $this->db->get('rules_apriori');
        $results = $query->result_array();

        if (empty($results)) return [];

        // Ambil semua rekomendasi dari hasil rules
        $rekomendasi_ids = array_column($results, 'rekomendasi');

        // Hilangkan yang sudah ada di keranjang
        $rekomendasi_ids = array_diff($rekomendasi_ids, $produk_ids);

        if (empty($rekomendasi_ids)) return [];

        // Ambil detail produk dari tabel produk
        $this->db->where_in('id_produk', $rekomendasi_ids);
        return $this->db->get('produk')->result_array();
    }

    public function get_rekomendasi_by_produk($id_produk)
    {
        $this->db->where('itemset', $id_produk);
        $rules = $this->db->get('rules_apriori')->result_array();

        $rekom_ids = array_column($rules, 'rekomendasi');
        if (empty($rekom_ids)) return [];

        $this->db->where_in('id_produk', $rekom_ids);
        return $this->db->get('produk')->result_array();
    }

    public function get_riwayat()
    {
        return $this->db->order_by('id_transaksi', 'DESC')
            ->get('transaksi')
            ->result();
    }

    public function upload_bukti($id, $filename)
    {
        $this->db->where('id_transaksi', $id)
            ->update('transaksi', [
                'bukti_pembayaran' => $filename,
                'status' => 'dibayar',
                'tanggal' => date('Y-m-d')
            ]);
    }

    public function update_status($id, $status)
    {
        $this->db->where('id_transaksi', $id)
            ->update('transaksi', ['status' => $status]);
    }

    public function get_transaksi_by_status($status)
    {
        $this->db->where('status', $status);
        return $this->db->get('transaksi')->result();
    }

    public function update_status_transaksi($id, $status)
    {
        return $this->db->update('transaksi', ['status' => $status], ['id_transaksi' => $id]);
    }


    public function update_status_transaksi_batal($id, $status)
    {
        return $this->db->update('transaksi', ['status' => $status], ['keterangan' => 'Kami Batalkan Sistem Lagi Kendala Pengiriman'], ['id_transaksi' => $id]);
    }

    // Ambil semua produk
    public function get_all_produk()
    {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        return $this->db->get()->result();
    }

    public function ketegori()
    {
        $this->db->select('*');
        $this->db->from('kategori');
        return $this->db->get()->result();
    }

    // Ambil 1 produk berdasarkan ID
    public function getProdukById($id)
    {
        return $this->db->get_where('produk', ['id_produk' => $id])->row();
    }

    // Tambah produk baru
    public function tambahProduk($data)
    {
        return $this->db->insert('produk', $data);
    }

    // Update produk
    public function ubahProduk($id, $data)
    {
        return $this->db->where('id_produk', $id)->update('produk', $data);
    }

    // Hapus produk
    public function hapusProduk($id)
    {
        return $this->db->delete('produk', ['id_produk' => $id]);
    }

    public function cari_produk($keyword)
    {
        $this->db->select('produk.*, kategori.nama_kategori');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->like('nama_produk', $keyword);
        return $this->db->get()->result();
    }

    // ini untuk layanan
    var $table_layanan = 'tbl_layanan';
    var $order_layanan = array('id_layanan', 'deskripsi', 'sub_deskripsi', 'id_layanan');
    var $column_search_layanan = array('id_layanan', 'deskripsi', 'sub_deskripsi', 'id_layanan');
    private function _get_data_query_layanan()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_layanan');
        foreach ($this->column_search_layanan as $item) {
            if ($_POST['search']['value']) {

                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like(
                        $item,
                        $_POST['search']['value']
                    );
                }

                if (count($this->column_search_layanan) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_layanan[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_layanan', 'DESC');
        }
    }
    public function get_table_layanan()
    {
        $this->_get_data_query_layanan();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_layanan()
    {
        $this->_get_data_query_layanan();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_layanan()
    {
        $this->db->from($this->table_layanan);
        return $this->db->count_all_results();
    }
    public function add_layanan($data)
    {
        $this->db->insert('tbl_layanan', $data);
        return $this->db->affected_rows();
    }
    public function by_id_layanan($id_layanan)
    {
        $this->db->select('*');
        $this->db->from('tbl_layanan');
        $this->db->where('tbl_layanan.id_layanan', $id_layanan);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function delete_layanan($id_layanan)
    {
        $this->db->delete('tbl_layanan', ['id_layanan' => $id_layanan]);
    }

    public function update_layanan($data, $where)
    {
        $this->db->update('tbl_layanan', $data, $where);
    }

    public function get_all_layanan()
    {
        $this->db->select('*');
        $this->db->from('tbl_layanan');
        $query = $this->db->get();
        return $query->result_array();
    }

    // ini untuk banner
    var $table_banner = 'tbl_banner';
    var $order_banner = array('id_banner');
    var $column_search_banner = array('id_banner');
    private function _get_data_query_banner()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_banner');
        foreach ($this->column_search_banner as $item) {
            if ($_POST['search']['value']) {

                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like(
                        $item,
                        $_POST['search']['value']
                    );
                }

                if (count($this->column_search_banner) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_banner[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_banner', 'DESC');
        }
    }
    public function get_table_banner()
    {
        $this->_get_data_query_banner();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_banner()
    {
        $this->_get_data_query_banner();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_banner()
    {
        $this->db->from($this->table_banner);
        return $this->db->count_all_results();
    }
    public function add_banner($data)
    {
        $this->db->insert('tbl_banner', $data);
        return $this->db->affected_rows();
    }
    public function by_id_banner($id_banner)
    {
        $this->db->select('*');
        $this->db->from('tbl_banner');
        $this->db->where('tbl_banner.id_banner', $id_banner);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function delete_banner($id_banner)
    {
        $this->db->delete('tbl_banner', ['id_banner' => $id_banner]);
    }

    public function update_banner($data, $where)
    {
        $this->db->update('tbl_banner', $data, $where);
    }

    public function get_all_banner_kanan()
    {
        $this->db->select('*');
        $this->db->from('tbl_banner');
        $this->db->where('tbl_banner.status_banner', 'Banner kanan');
        $query = $this->db->get();
        return $query->result_array();
    }
    public function get_all_banner_slide()
    {
        $this->db->select('*');
        $this->db->from('tbl_banner');
        $this->db->where('tbl_banner.status_banner', 'Banner Slide');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_layanan_detail($id_layanan)
    {
        $this->db->select('*');
        $this->db->from('tbl_layanan');
        $this->db->where('tbl_layanan.id_layanan', $id_layanan);
        $query = $this->db->get();
        return $query->row_array();
    }


    public function simpanKomentar($data)
    {
        return $this->db->insert('komentar', $data);
    }

    public function getKomentar($id_layanan)
    {
        return $this->db->where('komentar.id_layanan', $id_layanan)
            ->order_by('created_at', 'DESC')
            ->get('komentar')
            ->result();
    }


    var $table_kepuasan_pelanggan = 'tbl_layanan';
    var $order_kepuasan = array('id_layanan', 'deskripsi', 'sub_deskripsi', 'id_layanan');
    var $column_search_kepuasan = array('id_layanan', 'deskripsi', 'sub_deskripsi', 'id_layanan');
    private function _get_data_query_kepuasan_pelanggan()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_layanan');
        foreach ($this->column_search_kepuasan as $item) {
            if ($_POST['search']['value']) {

                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like(
                        $item,
                        $_POST['search']['value']
                    );
                }

                if (count($this->column_search_kepuasan) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_kepuasan[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_layanan', 'DESC');
        }
    }
    public function get_table_kepuasan_pelanggan()
    {
        $this->_get_data_query_kepuasan_pelanggan();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_kepuasan_pelanggan()
    {
        $this->_get_data_query_layanan();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_kepuasan_pelanggan()
    {
        $this->db->from($this->table_kepuasan_pelanggan);
        return $this->db->count_all_results();
    }
}
