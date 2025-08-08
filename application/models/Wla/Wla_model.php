<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wla_model extends CI_Model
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
        $this->db->where('tbl_pegawai.akses', 'wla');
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

    // ini untuk kategori
    var $table_kategori = 'tbl_kategori';
    var $order_kategori = array('id_kategori', 'nama_kategori', 'id_kategori');
    var $column_search_kategori = array('id_kategori', 'nama_kategori', 'id_kategori');
    private function _get_data_query_kategori()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_kategori');
        foreach ($this->column_search_kategori as $item) {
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

                if (count($this->column_search_kategori) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_kategori[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_kategori', 'DESC');
        }
    }
    public function get_table_kategori()
    {
        $this->_get_data_query_kategori();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_kategori()
    {
        $this->_get_data_query_kategori();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_kategori()
    {
        $this->db->from($this->table_kategori);
        return $this->db->count_all_results();
    }
    public function add_kategori($data)
    {
        $this->db->insert('tbl_kategori', $data);
        return $this->db->affected_rows();
    }
    public function by_id_kategori($id_kategori)
    {
        $this->db->select('*');
        $this->db->from('tbl_kategori');
        $this->db->where('tbl_kategori.id_kategori', $id_kategori);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function result_kategori()
    {
        $this->db->select('*');
        $this->db->from('tbl_kategori');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function delete_kategori($id_kategori)
    {
        $this->db->delete('tbl_kategori', ['id_kategori' => $id_kategori]);
    }
    public function update_kategori($data, $where)
    {
        $this->db->update('tbl_kategori', $data, $where);
    }



    // ini untuk sub_kategori
    var $table_sub_kategori = 'tbl_sub_kategori';
    var $order_sub_kategori = array('id_sub_kategori', 'nama_sub_kategori', 'id_sub_kategori');
    var $column_search_sub_kategori = array('id_sub_kategori', 'nama_sub_kategori', 'id_sub_kategori');
    private function _get_data_query_sub_kategori()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_sub_kategori');
        $this->db->join('tbl_kategori', 'tbl_sub_kategori.id_kategori = tbl_kategori.id_kategori', 'left');
        foreach ($this->column_search_sub_kategori as $item) {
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

                if (count($this->column_search_sub_kategori) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_sub_kategori[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_sub_kategori', 'DESC');
        }
    }
    public function get_table_sub_kategori()
    {
        $this->_get_data_query_sub_kategori();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_sub_kategori()
    {
        $this->_get_data_query_sub_kategori();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_sub_kategori()
    {
        $this->db->from($this->table_sub_kategori);
        return $this->db->count_all_results();
    }
    public function add_sub_kategori($data)
    {
        $this->db->insert('tbl_sub_kategori', $data);
        return $this->db->affected_rows();
    }
    public function by_id_sub_kategori($id_sub_kategori)
    {
        $this->db->select('*');
        $this->db->from('tbl_sub_kategori');
        $this->db->join('tbl_kategori', 'tbl_sub_kategori.id_kategori = tbl_kategori.id_kategori', 'left');
        $this->db->where('tbl_sub_kategori.id_sub_kategori', $id_sub_kategori);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function result_sub_kategori()
    {
        $this->db->select('*');
        $this->db->from('tbl_sub_kategori');
        $this->db->join('tbl_kategori', 'tbl_sub_kategori.id_kategori = tbl_kategori.id_kategori', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function result_pegawai()
    {
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('tbl_pegawai.akses', 'wla');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function delete_sub_kategori($id_sub_kategori)
    {
        $this->db->delete('tbl_sub_kategori', ['id_sub_kategori' => $id_sub_kategori]);
    }
    public function update_sub_kategori($data, $where)
    {
        $this->db->update('tbl_sub_kategori', $data, $where);
    }

    // ini agenda inser insert_agenda
    public function insert_agenda($data)
    {
        $this->db->insert('tbl_schedule', $data);
        return $this->db->insert_id(); // Ambil ID agenda yang baru disimpan
    }

    public function insert_peserta($id_schedule, $peserta)
    {
        $data = [];
        foreach ($peserta as $id_pegawai) {
            if (!empty($id_pegawai)) {
                $data[] = [
                    'id_schedule' => $id_schedule,
                    'id_pegawai' => $id_pegawai
                ];
            }
        }
        if (!empty($data)) {
            $this->db->insert_batch('tbl_schedule_peserta_ss_amtd', $data);
        }
    }

    public function insert_peserta_lain($id_schedule, $peserta_lain)
    {
        $data = [];
        foreach ($peserta_lain as $nama_peserta) {
            if (!empty($nama_peserta)) {
                $data[] = [
                    'id_schedule' => $id_schedule,
                    'nama_peserta' => $nama_peserta
                ];
            }
        }
        if (!empty($data)) {
            $this->db->insert_batch('tbl_schedule_peserta_lain', $data);
        }
    }

    public function get_events()
    {
        $this->db->select('*');
        $this->db->from('tbl_schedule');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->join('tbl_kategori', 'tbl_schedule.id_kategori = tbl_kategori.id_kategori', 'left');
        $this->db->where('tbl_schedule.sts_pengajuan', 2);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_events_filter($id_pegawai)
    {
        $this->db->select('*'); // Ambil semua kolom dari tbl_schedule
        $this->db->from('tbl_schedule');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->join('tbl_kategori', 'tbl_schedule.id_kategori = tbl_kategori.id_kategori', 'left');
        $this->db->join('tbl_schedule_peserta_ss_amtd', 'tbl_schedule.id_schedule = tbl_schedule_peserta_ss_amtd.id_schedule', 'left');
        $this->db->where('tbl_schedule.sts_pengajuan', 2);
        $this->db->group_start();
        // $this->db->where('tbl_schedule.id_pegawai', $id_pegawai); // Jika pegawai sebagai pemilik jadwal
        // $this->db->or_where('tbl_schedule_peserta_ss_amtd.id_pegawai', $id_pegawai); // Jika pegawai sebagai peserta
        $this->db->where('tbl_schedule_peserta_ss_amtd.id_pegawai', $id_pegawai); // Jika pegawai sebagai peserta
        $this->db->group_end();
        $this->db->group_by('tbl_schedule.id_schedule'); // Hindari duplikasi jika ada beberapa peserta
        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_events_row($id_schedule)
    {
        $this->db->select('*');
        $this->db->from('tbl_schedule');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->join('tbl_kategori', 'tbl_schedule.id_kategori = tbl_kategori.id_kategori', 'left');
        $this->db->where('tbl_schedule.id_schedule', $id_schedule);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function delete_agenda($id_schedule)
    {
        $this->db->delete('tbl_schedule', ['id_schedule' => $id_schedule]);
    }

    public function update_schedule($data, $where)
    {
        $this->db->update('tbl_schedule', $data, $where);
    }
    public function get_sub_kategori($id_kategori)
    {
        $this->db->select('*');
        $this->db->from('tbl_sub_kategori');
        $this->db->where('tbl_sub_kategori.id_kategori', $id_kategori);
        $query = $this->db->get();
        return $query->result_array();
    }



    public function get_all_peserta_terpilih($id_schedule)
    {
        $this->db->select('*');
        $this->db->from('tbl_schedule_peserta_ss_amtd');
        $this->db->join('tbl_schedule', 'tbl_schedule_peserta_ss_amtd.id_schedule = tbl_schedule.id_schedule', 'left');
        $this->db->join('tbl_pegawai', 'tbl_schedule_peserta_ss_amtd.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->where('tbl_schedule_peserta_ss_amtd.id_schedule', $id_schedule);
        $query = $this->db->get();
        return $query->result_array();
    }


    public function get_all_peserta_terpilih_lain($id_schedule)
    {
        $this->db->select('*');
        $this->db->from('tbl_schedule_peserta_lain');
        $this->db->join('tbl_schedule', 'tbl_schedule_peserta_lain.id_schedule = tbl_schedule.id_schedule', 'left');
        $this->db->where('tbl_schedule_peserta_lain.id_schedule', $id_schedule);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_table_file_schedule($id_schedule)
    {
        $this->db->select('*');
        $this->db->from('tbl_file_schedule');
        $this->db->where('tbl_file_schedule.id_schedule', $id_schedule);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_table_foto_schedule($id_schedule)
    {
        $this->db->select('*');
        $this->db->from('tbl_foto_schedule');
        $this->db->where('tbl_foto_schedule.id_schedule', $id_schedule);
        $query = $this->db->get();
        return $query->result_array();
    }
    public function get_existing_peserta($id_schedule)
    {
        $this->db->select('tbl_pegawai.nama_pegawai'); // Ambil hanya nama pegawai
        $this->db->from('tbl_schedule_peserta_ss_amtd');
        $this->db->join('tbl_pegawai', 'tbl_schedule_peserta_ss_amtd.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->where('tbl_schedule_peserta_ss_amtd.id_schedule', $id_schedule);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return array_column($query->result_array(), 'nama_pegawai');
        } else {
            return [];
        }
    }

    public function get_existing_peserta_lain($id_schedule)
    {
        $this->db->select('nama_peserta');
        $this->db->from('tbl_schedule_peserta_lain'); // Sesuaikan dengan nama tabel nama_peserta lain
        $this->db->where('id_schedule', $id_schedule);
        $query = $this->db->get();

        if ($query->num_rows() > 0) {
            return array_column($query->result_array(), 'nama_peserta');
        } else {
            return [];
        }
    }



    public function update_agenda($data, $where)
    {
        $this->db->update('tbl_schedule', $data, $where);
    }


    // ini untuk schedule
    var $table_schedule = 'tbl_schedule';
    var $order_schedule = array('id_schedule', 'agenda', 'nama_pegawai', 'id_schedule');
    var $column_search_schedule = array('id_schedule', 'agenda', 'nama_pegawai', 'id_schedule');
    private function _get_data_query_schedule()
    {
        $i = 0;
        $this->db->select('*');
        $this->db->from('tbl_schedule');
        $this->db->join('tbl_pegawai', 'tbl_schedule.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->join('tbl_kategori', 'tbl_schedule.id_kategori = tbl_kategori.id_kategori', 'left');
        foreach ($this->column_search_schedule as $item) {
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

                if (count($this->column_search_schedule) - 1 == $i)
                    $this->db->group_end();
            }
            $i++;
        }
        if (isset($_POST['order'])) {
            $this->db->order_by($this->order_schedule[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else {
            $this->db->order_by('id_schedule', 'DESC');
        }
    }

    public function get_table_schedule()
    {
        $this->_get_data_query_schedule();
        if ($_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }
    public function count_filtered_data_schedule()
    {
        $this->_get_data_query_schedule();
        $query = $this->db->get();
        return $query->num_rows();
    }
    public function count_all_data_schedule()
    {
        $this->db->from($this->table_schedule);
        return $this->db->count_all_results();
    }

    public function by_id_schedule($id_schedule)
    {
        $this->db->select('*');
        $this->db->from('tbl_schedule');
        $this->db->join('tbl_pegawai', 'tbl_schedule.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->join('tbl_kategori', 'tbl_schedule.id_kategori = tbl_kategori.id_kategori', 'left');
        $this->db->where('tbl_schedule.id_schedule', $id_schedule);
        $query = $this->db->get();
        return $query->row_array();
    }


    public function get_table_pegawai_result()
    {
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('tbl_pegawai.akses', 'wla');
        $query = $this->db->get();
        return $query->result_array();
    }



    public function total_jam_meeting_by_pegawai($id_pegawai)
    {
        $this->db->select('tbl_schedule_peserta_ss_amtd.id_pegawai,
        tbl_pegawai.nama_pegawai, 
        SUM((TIME_TO_SEC(STR_TO_DATE(tbl_schedule.waktu_selesai, "%H:%i")) 
             - TIME_TO_SEC(STR_TO_DATE(tbl_schedule.waktu_mulai, "%H:%i"))) / 3600) AS total_jam', false);
        $this->db->from('tbl_schedule_peserta_ss_amtd');
        $this->db->join('tbl_pegawai', 'tbl_schedule_peserta_ss_amtd.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->join('tbl_schedule', 'tbl_schedule_peserta_ss_amtd.id_schedule = tbl_schedule.id_schedule', 'left');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->join('tbl_kategori', 'tbl_schedule.id_kategori = tbl_kategori.id_kategori', 'left');
        $this->db->where('tbl_schedule_peserta_ss_amtd.id_pegawai', $id_pegawai);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function meeting_yang_diikuti($id_pegawai)
    {
        // Ambil total jam per kategori
        $this->db->select('tbl_sub_kategori.id_sub_kategori, tbl_sub_kategori.nama_sub_kategori, 
            SUM((TIME_TO_SEC(STR_TO_DATE(tbl_schedule.waktu_selesai, "%H:%i")) 
                 - TIME_TO_SEC(STR_TO_DATE(tbl_schedule.waktu_mulai, "%H:%i"))) / 3600) AS total_jam', false);
        $this->db->from('tbl_schedule_peserta_ss_amtd');
        $this->db->join('tbl_schedule', 'tbl_schedule_peserta_ss_amtd.id_schedule = tbl_schedule.id_schedule', 'left');
        $this->db->join('tbl_sub_kategori', 'tbl_schedule.id_sub_kategori = tbl_sub_kategori.id_sub_kategori', 'left');
        $this->db->where('tbl_schedule_peserta_ss_amtd.id_pegawai', $id_pegawai);
        $this->db->group_by('tbl_sub_kategori.id_sub_kategori');

        $query = $this->db->get();
        $result = $query->result_array();

        foreach ($result as &$row) {
            $jam = floor($row['total_jam']);
            $menit = round(($row['total_jam'] - $jam) * 60);
            $row['total_jam'] = $jam . ' Jam ' . $menit . ' Menit';

            // Ambil detail dari schedule untuk kategori ini
            $this->db->select('tbl_schedule.tanggal, tbl_schedule.waktu_mulai, tbl_schedule.waktu_selesai, tbl_schedule.agenda, tbl_schedule.id_schedule');
            $this->db->from('tbl_schedule_peserta_ss_amtd');
            $this->db->join('tbl_schedule', 'tbl_schedule_peserta_ss_amtd.id_schedule = tbl_schedule.id_schedule', 'left');
            $this->db->where('tbl_schedule_peserta_ss_amtd.id_pegawai', $id_pegawai);
            $this->db->where('tbl_schedule.id_sub_kategori', $row['id_sub_kategori']);
            $row['detail_schedule'] = $this->db->get()->result_array();
        }

        return $result;
    }


    public function meeting_yang_diikuti_by_sub_kategori($id_sub_kategori)
    {
        // Ambil semua data schedule untuk sub kategori
        $this->db->select('*');
        $this->db->from('tbl_schedule');
        $this->db->where('id_sub_kategori', $id_sub_kategori);
        $schedules = $this->db->get()->result_array();

        $totalMenit = 0;
        foreach ($schedules as &$item) {
            $start = strtotime($item['waktu_mulai']);
            $end = strtotime($item['waktu_selesai']);
            $durasi = ($end - $start) / 60;
            $totalMenit += $durasi;
        }

        $jam = floor($totalMenit / 60);
        $menit = $totalMenit % 60;
        $total_jam = $jam . ' Jam ' . $menit . ' Menit';

        // Ambil nama sub kategori
        $this->db->select('nama_sub_kategori');
        $this->db->from('tbl_sub_kategori');
        $this->db->where('id_sub_kategori', $id_sub_kategori);
        $nama_sub_kategori = $this->db->get()->row('nama_sub_kategori');

        return [
            [
                'id_sub_kategori'   => $id_sub_kategori,
                'nama_sub_kategori' => $nama_sub_kategori,
                'total_jam'         => $total_jam,
                'detail_schedule'   => $schedules
            ]
        ];
    }

    public function total_jam_meeting_by_sub_kategori($id_sub_kategori)
    {
        $this->db->select('tbl_sub_kategori.id_sub_kategori,
        SUM((TIME_TO_SEC(STR_TO_DATE(tbl_schedule.waktu_selesai, "%H:%i")) 
             - TIME_TO_SEC(STR_TO_DATE(tbl_schedule.waktu_mulai, "%H:%i"))) / 3600) AS total_jam', false);
        $this->db->from('tbl_sub_kategori');
        $this->db->join('tbl_schedule', 'tbl_sub_kategori.id_sub_kategori = tbl_schedule.id_sub_kategori', 'left');
        $this->db->where('tbl_sub_kategori.id_sub_kategori', $id_sub_kategori);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function add_uraian($data)
    {
        $this->db->insert('tbl_uraian_catatan', $data);
        return $this->db->affected_rows();
    }

    public function update_uraian($data, $where)
    {
        $this->db->update('tbl_uraian_catatan', $data, $where);
    }


    public function get_all_catatan_sub_kategori($id_sub_kategori)
    {
        $this->db->select('*');
        $this->db->from('tbl_uraian_catatan');
        $this->db->join('tbl_pegawai', 'tbl_uraian_catatan.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->where('tbl_uraian_catatan.id_sub_kategori', $id_sub_kategori);
        $this->db->where('tbl_uraian_catatan.sts_checked !=', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_catatan_sub_kategori_done($id_sub_kategori)
    {
        $this->db->select('*');
        $this->db->from('tbl_uraian_catatan');
        $this->db->join('tbl_pegawai', 'tbl_uraian_catatan.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $this->db->where('tbl_uraian_catatan.id_sub_kategori', $id_sub_kategori);
        $this->db->where('tbl_uraian_catatan.sts_checked', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_row_uraian($id_uraian)
    {
        $this->db->select('*');
        $this->db->from('tbl_uraian_catatan');
        $this->db->where('tbl_uraian_catatan.id_uraian', $id_uraian);
        $this->db->join('tbl_pegawai', 'tbl_uraian_catatan.id_pegawai = tbl_pegawai.id_pegawai', 'left');
        $query = $this->db->get();
        return $query->row_array();
    }
}
