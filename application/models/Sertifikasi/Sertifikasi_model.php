<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sertifikasi_model extends CI_Model
{
    public function login($username)
    {
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('username', $username);
        return $this->db->get()->row();
    }

    // ini untuk pegawai
    var $table_pegawai = 'tbl_pegawai';
    var $order_pegawai = array('id_pegawai', 'nama_pegawai', 'username', 'id_pegawai');
    var $column_search_pegawai = array('id_pegawai', 'nama_pegawai', 'username', 'id_pegawai');
    private function _get_data_query_pegawai()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('tbl_pegawai.akses', 'sertifikasi');
        foreach ($this->column_search_pegawai as $item) {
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

                if (count($this->column_search_pegawai) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_pegawai[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_pegawai', 'DESC');
        }
    }
    public function get_table_pegawai()
    {
        $this->_get_data_query_pegawai();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_pegawai()
    {
        $this->_get_data_query_pegawai();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_pegawai()
    {
        $this->db->from($this->table_pegawai);
        return $this->db->count_all_results();
    }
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
    public function delete_pegawai($id_pegawai)
    {
        $this->db->delete('tbl_pegawai', ['id_pegawai' => $id_pegawai]);
    }

    public function delete_perserta_terpilih($id_perserta_ss_amtd)
    {
        $this->db->delete('tbl_schedule_peserta_ss_amtd', ['id_perserta_ss_amtd' => $id_perserta_ss_amtd]);
    }

    public function delete_perserta_terpilih_lain($id_peserta_lain)
    {
        $this->db->delete('tbl_schedule_peserta_lain', ['id_peserta_lain' => $id_peserta_lain]);
    }

    public function update_pegawai($data, $where)
    {
        $this->db->update('tbl_pegawai', $data, $where);
    }


    // ini untuk sertifikasi
    var $table_sertifikasi = 'tbl_sertifikasi';
    var $order_sertifikasi = array('id_sertifikasi', 'nama_sertifikasi', 'nomor_sertifikasi', 'id_sertifikasi');
    var $column_search_sertifikasi = array('id_sertifikasi', 'nama_sertifikasi', 'nomor_sertifikasi', 'id_sertifikasi');
    private function _get_data_query_sertifikasi()
    {
        $this->db->select('*');
        $this->db->from($this->table_sertifikasi);
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_sertifikasi.id_pegawai', 'left');
        if ($this->session->userdata('hak_akses') == 'user') {
            $this->db->where('tbl_sertifikasi.id_pegawai', $this->session->userdata('id_pegawai'));
        } else {
            # code...
        }

        // Filter divisi
        if (isset($_POST['divisi_filter']) && $_POST['divisi_filter'] !== '') {
            $this->db->where('tbl_pegawai.divisi', $_POST['divisi_filter']);
        }

        // Filter status permintaan
        if (isset($_POST['status_filter']) && $_POST['status_filter'] !== '') {
            $this->db->where('tbl_sertifikasi.status_permintaan', $_POST['status_filter']);
        }


        // Filter tanggal expired
        if (!empty($_POST['expired_filter'])) {
            $today = date('Y-m-d');
            $thirty_days_ahead = date('Y-m-d', strtotime('+30 days'));

            if ($_POST['expired_filter'] == 'cek_status') {
                // ✅ Sekarang berarti: tanggal_expired ≥ 30 hari dari sekarang
                $this->db->where('tbl_sertifikasi.tanggal_expired >=', $thirty_days_ahead);
            } elseif ($_POST['expired_filter'] == 'akan_expired') {
                // < 30 hari ke depan
                $this->db->where('tbl_sertifikasi.tanggal_expired >=', $today);
                $this->db->where('tbl_sertifikasi.tanggal_expired <', $thirty_days_ahead);
            } elseif ($_POST['expired_filter'] == 'expired') {
                // Sudah lewat
                $this->db->where('tbl_sertifikasi.tanggal_expired <', $today);
            }
        }

        // Filter pencarian kolom
        $i = 0;
        foreach ($this->column_search_sertifikasi as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search_sertifikasi) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        // Order
        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->order_sertifikasi[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else {
            $this->db->order_by('id_sertifikasi', 'DESC');
        }
    }

    public function get_table_sertifikasi()
    {
        $this->_get_data_query_sertifikasi();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_sertifikasi()
    {
        $this->_get_data_query_sertifikasi();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_sertifikasi()
    {
        $this->db->from($this->table_sertifikasi);
        return $this->db->count_all_results();
    }
    public function add_sertifikasi($data)
    {
        $this->db->insert('tbl_sertifikasi', $data);
        return $this->db->insert_id();
    }

    public function add_ke_log_sertifikasi($data)
    {
        $this->db->insert('tbl_log_sertifikasi', $data);
        return $this->db->affected_rows();
    }
    public function by_id_sertifikasi($id_sertifikasi)
    {
        $this->db->select('*');
        $this->db->from('tbl_sertifikasi');
        $this->db->join('tbl_pegawai', 'tbl_sertifikasi.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->where('tbl_sertifikasi.id_sertifikasi', $id_sertifikasi);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function delete_sertifikasi($id_sertifikasi)
    {
        $this->db->delete('tbl_sertifikasi', ['id_sertifikasi' => $id_sertifikasi]);
    }

    public function update_sertifikasi($data, $where)
    {
        $this->db->update('tbl_sertifikasi', $data, $where);
    }


    // ini untuk logging
    var $table_logging = 'tbl_log_sertifikasi';
    var $order_logging = array('id_log_sertifikasi', 'id_sertifikasi', 'nama_sertifikasi', 'nomor_sertifikasi');
    var $column_search_logging = array('id_log_sertifikasi', 'id_sertifikasi', 'nama_sertifikasi', 'nomor_sertifikasi');
    private function _get_data_query_logging_sertifikasi()
    {
        $this->db->select('*');
        $this->db->from($this->table_logging);
        $this->db->join('tbl_sertifikasi', 'tbl_sertifikasi.id_sertifikasi = tbl_log_sertifikasi.id_sertifikasi', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_sertifikasi.id_pegawai', 'left');
        if ($this->session->userdata('hak_akses') == 'user') {
            $this->db->where('tbl_sertifikasi.id_pegawai', $this->session->userdata('id_pegawai'));
        } else {
            # code...
        }

        // Filter divisi
        if (isset($_POST['divisi_filter']) && $_POST['divisi_filter'] !== '') {
            $this->db->where('tbl_pegawai.divisi', $_POST['divisi_filter']);
        }

        // Filter status permintaan
        if (isset($_POST['status_filter']) && $_POST['status_filter'] !== '') {
            $this->db->where('tbl_logging.status_permintaan', $_POST['status_filter']);
        }


        // Filter tanggal expired
        if (!empty($_POST['expired_filter'])) {
            $today = date('Y-m-d');
            $thirty_days_ahead = date('Y-m-d', strtotime('+30 days'));

            if ($_POST['expired_filter'] == 'cek_status') {
                // ✅ Sekarang berarti: tanggal_expired ≥ 30 hari dari sekarang
                $this->db->where('tbl_logging.tanggal_expired >=', $thirty_days_ahead);
            } elseif ($_POST['expired_filter'] == 'akan_expired') {
                // < 30 hari ke depan
                $this->db->where('tbl_logging.tanggal_expired >=', $today);
                $this->db->where('tbl_logging.tanggal_expired <', $thirty_days_ahead);
            } elseif ($_POST['expired_filter'] == 'expired') {
                // Sudah lewat
                $this->db->where('tbl_logging.tanggal_expired <', $today);
            }
        }

        // Filter pencarian kolom
        $i = 0;
        foreach ($this->column_search_logging as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db->group_start();
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search_logging) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }

        // Order
        if (isset($_POST['order'])) {
            $this->db->order_by(
                $this->order_logging[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else {
            $this->db->order_by('id_log_sertifikasi', 'DESC');
        }
    }

    public function get_table_logging_sertifikasi()
    {
        $this->_get_data_query_logging_sertifikasi();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_logging_sertifikasi()
    {
        $this->_get_data_query_logging_sertifikasi();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_logging_sertifikasi()
    {
        $this->db->from($this->table_logging);
        return $this->db->count_all_results();
    }


    public function result_logging()
    {
        $this->db->select('*');
        $this->db->from($this->table_logging);
        $this->db->join('tbl_sertifikasi', 'tbl_sertifikasi.id_sertifikasi = tbl_log_sertifikasi.id_sertifikasi', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_sertifikasi.id_pegawai', 'left');
        if ($this->session->userdata('hak_akses') == 'user') {
            $this->db->where('tbl_sertifikasi.id_pegawai', $this->session->userdata('id_pegawai'));
        } else {
            # code...
        }
        $this->db->order_by('id_log_sertifikasi', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function row_user($id_pegawai)
    {
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('tbl_pegawai.id_pegawai', $id_pegawai);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function count_sertifikasi_by_status()
    {
        $this->db->select('*');
        $this->db->from('tbl_pengajuan');
        return $this->db->count_all_results();
    }




    // ini untuk pengajuan
    var $table_pengajuan = 'tbl_pengajuan';
    var $order_pengajuan = array('id_pengajuan', 'keterangan_pengajuan', 'status_pengajuan', 'id_kasir');
    var $column_search_pengajuan = array('id_pengajuan', 'keterangan_pengajuan', 'status_pengajuan', 'id_kasir');
    private function _get_data_query_pengajuan()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_pengajuan');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        if ($this->session->userdata('hak_akses') == 'staf') {
            $this->db->where('tbl_pengajuan.id_pegawai', $this->session->userdata('id_pegawai'));
        } else  if ($this->session->userdata('hak_akses') == 'kasir') {
            $this->db->where('tbl_pengajuan.total_keperluan_rupiah !=', null);
            $this->db->where('tbl_pengajuan.total_keperluan_rupiah !=', 0);
        } else {
        }

        foreach ($this->column_search_pengajuan as $item) {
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

                if (count($this->column_search_pengajuan) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_pengajuan[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_pengajuan', 'DESC');
        }
    }
    public function get_table_pengajuan()
    {
        $this->_get_data_query_pengajuan();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_pengajuan()
    {
        $this->_get_data_query_pengajuan();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_pengajuan()
    {
        $this->db->from($this->table_pengajuan);
        return $this->db->count_all_results();
    }
    public function add_pengajuan($data)
    {
        $this->db->insert('tbl_pengajuan', $data);
        return $this->db->affected_rows();
    }
    public function by_id_pengajuan($id_pengajuan)
    {
        $this->db->select('*');
        $this->db->from('tbl_pengajuan');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_pengajuan.id_pengajuan', $id_pengajuan);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function delete_pengajuan($id_pengajuan)
    {
        $this->db->delete('tbl_pengajuan', ['id_pengajuan' => $id_pengajuan]);
    }
    public function update_pengajuan($data, $where)
    {
        $this->db->update('tbl_pengajuan', $data, $where);
    }

    public function get_row_rfid()
    {
        $this->db->select('*');
        $this->db->from('rfid_log');
        $this->db->order_by('rfid_log.id', 'ASC');
        $query = $this->db->get();
        return $query->row_array();
    }

    public function add_aset($data)
    {
        $this->db->insert('data_real', $data);
        return $this->db->affected_rows();
    }


    // ini untuk rfid
    var $table_rfid = 'data_real';
    var $order_rfid = array('id_rfid', 'id_rfid', 'id_rfid', 'id_rfid');
    var $column_search_rfid = array('id_rfid', 'id_rfid', 'id_rfid', 'id_rfid');
    private function _get_data_query_rfid()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('data_real');
        foreach ($this->column_search_rfid as $item) {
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

                if (count($this->column_search_rfid) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_rfid[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_rfid', 'DESC');
        }
    }
    public function get_table_rfid()
    {
        $this->_get_data_query_rfid();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_rfid()
    {
        $this->_get_data_query_rfid();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_rfid()
    {
        $this->db->from($this->table_rfid);
        return $this->db->count_all_results();
    }


    public function get_row_rfid_2($rfid)
    {
        $this->db->select('*');
        $this->db->from('data_real');
        $this->db->where('data_real.rfid', $rfid);
        $query = $this->db->get();
        return $query->row_array();
    }




    // ini untuk dkh
    var $table_dkh = 'tbl_dkh';
    var $order_dkh = array('id_dkh', 'uraian', 'qty', 'satuan');
    var $column_search_dkh = array('id_dkh', 'uraian', 'qty', 'satuan');
    private function _get_data_query_dkh($id_pengajuan)
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_dkh');
        $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_dkh.id_pengajuan', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_dkh.id_pengajuan', $id_pengajuan);
        foreach ($this->column_search_dkh as $item) {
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

                if (count($this->column_search_dkh) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_dkh[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_dkh', 'DESC');
        }
    }
    public function get_table_dkh($id_pengajuan)
    {
        $this->_get_data_query_dkh($id_pengajuan);
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_dkh($id_pengajuan)
    {
        $this->_get_data_query_dkh($id_pengajuan);
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_dkh($id_pengajuan)
    {
        $this->db->select('*');
        $this->db->from('tbl_dkh');
        $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_dkh.id_pengajuan', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_dkh.id_pengajuan', $id_pengajuan);
        return $this->db->count_all_results();
    }

    public function result_dkh($id_pengajuan)
    {
        $this->db->select('*');
        $this->db->from('tbl_dkh');
        $this->db->where('tbl_dkh.id_pengajuan', $id_pengajuan);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function add_dkh($data)
    {
        $this->db->insert('tbl_dkh', $data);
        return $this->db->affected_rows();
    }

    //     public function by_id_dkh($id_dkh)
    // {
    //     $this->db->select('*');
    //     $this->db->from('tbl_dkh');
    //     $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_dkh.id_pengajuan', 'left');
    //     $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
    //     $this->db->where('tbl_dkh.id_dkh', $id_dkh);
    //     $query = $this->db->get();
    //     return $query->row_array();
    // }

    public function by_id_dkh($id_dkh)
    {
        $this->db->select('*');
        $this->db->from('tbl_dkh');
        $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_dkh.id_pengajuan', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_dkh.id_dkh', $id_dkh);
        $query = $this->db->get();
        return $query->row_array();
    }
    public function delete_dkh($id_dkh)
    {
        $this->db->delete('tbl_dkh', ['id_dkh' => $id_dkh]);
    }
    public function update_dkh($data, $where)
    {
        $this->db->update('tbl_dkh', $data, $where);
    }



    // ini untuk ahs
    var $table_ahs = 'tbl_ahs';
    var $order_ahs = array('id_ahs', 'uraian', 'type', 'date');
    var $column_search_ahs = array('id_ahs', 'uraian', 'type', 'date');
    private function _get_data_query_ahs($id_dkh)
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_ahs');
        $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_ahs.id_pengajuan', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_ahs.id_dkh', $id_dkh);
        foreach ($this->column_search_ahs as $item) {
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

                if (count($this->column_search_ahs) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_ahs[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_ahs', 'DESC');
        }
    }
    public function get_table_ahs($id_dkh)
    {
        $this->_get_data_query_ahs($id_dkh);
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_ahs($id_dkh)
    {
        $this->_get_data_query_ahs($id_dkh);
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_ahs($id_dkh)
    {
        $this->db->select('*');
        $this->db->from('tbl_ahs');
        $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_ahs.id_pengajuan', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_ahs.id_dkh', $id_dkh);
        return $this->db->count_all_results();
    }

    public function add_ahs($data)
    {
        $this->db->insert('tbl_ahs', $data);
        return $this->db->affected_rows();
    }

    public function by_id_ahs($id_ahs)
    {
        $this->db->select('*');
        $this->db->from('tbl_ahs');
        $this->db->join('tbl_pengajuan', 'tbl_pengajuan.id_pengajuan = tbl_ahs.id_pengajuan', 'left');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_pengajuan.id_pegawai', 'left');
        $this->db->where('tbl_ahs.id_ahs', $id_ahs);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function count_total_ahs($id_dkh)
    {
        $this->db->select_sum('total_ahs'); // menjumlahkan field total_ahs
        $this->db->from('tbl_ahs');
        $this->db->where('id_dkh', $id_dkh);
        $query = $this->db->get();
        return $query->row_array(); // hasilnya: ['total_ahs' => 2000] misalnya
    }

    public function count_total_dkh($id_pengajuan)
    {
        $this->db->select_sum('total'); // menjumlahkan field total_ahs
        $this->db->from('tbl_dkh');
        $this->db->where('id_pengajuan', $id_pengajuan);
        $query = $this->db->get();
        return $query->row_array(); // hasilnya: ['total_ahs' => 2000] misalnya
    }


    public function delete_ahs($id_ahs)
    {
        $this->db->delete('tbl_ahs', ['id_ahs' => $id_ahs]);
    }
    public function update_ahs($data, $where)
    {
        $this->db->update('tbl_ahs', $data, $where);
    }

    public function result_ahs($id_dkh)
    {
        $this->db->select('*');
        $this->db->from('tbl_ahs');
        $this->db->where('tbl_ahs.id_dkh', $id_dkh);
        $query = $this->db->get();
        return $query->result_array();
    }
}
