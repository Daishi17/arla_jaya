<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Wla_master extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->model('Wla/Wla_model');
        $this->load->library(array('form_validation', 'recaptcha'));
    }
    function index()
    {
        $data['title'] = 'Dashboard';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/ajax');
    }

    function annalis()
    {
        $data['title'] = 'Annalis';
        $data['pegawai'] = $this->Wla_model->get_table_pegawai_result();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/annalis/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/annalis/ajax');
    }

    public function get_pegawai_row($id_pegawai)
    {

        $get_pegawai = $this->Wla_model->by_id_pegawai($id_pegawai);
        $total_jam = $this->Wla_model->total_jam_meeting_by_pegawai($id_pegawai);
        $meeting_yang_diikuti = $this->Wla_model->meeting_yang_diikuti($id_pegawai);
        $output = [
            "get_pegawai" => $get_pegawai,
            "total_jam" => $total_jam,
            "meeting_yang_diikuti" => $meeting_yang_diikuti

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function upload_foto_pegawai()
    {
        $id_pegawai = $this->input->post('id_pegawai');
        $config['upload_path'] = './foto_iklan/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['max_size'] = 0;
        $this->load->library('upload', $config);
        if ($this->upload->do_upload('foto')) {
            $fileData = $this->upload->data();
            $where = [
                'id_pegawai' => $id_pegawai,
            ];
            $upload = [
                'foto' => $fileData['file_name'],
            ];
            $this->Wla_model->update_pegawai($upload, $where);
            redirect('wla/wla_master/annalis');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect(base_url('upload'));
        }
    }

    // ini untuk pegawai 

    function pegawai()
    {
        $data['title'] = 'Pegawai';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/pegawai/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/pegawai/ajax');
    }

    public function get_table_pegawai()
    {
        $resultss = $this->Wla_model->get_table_pegawai();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_pegawai;
            $row[] =  $angga->telepone;
            $row[] =  $angga->alamat;
            if ($angga->role == 1) {
                $row[] = '<small class="badge badge-success"> Admin</small>';
            } else {
                $row[] = '<small class="badge badge-info"> Anggota</small>';
            }
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id_pegawai(' . "'" . $angga->id_pegawai . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id_pegawai(' . "'" . $angga->id_pegawai . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Wla_model->count_all_data_pegawai(),
            "recordsFiltered" => $this->Wla_model->count_filtered_data_pegawai(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function by_id_pegawai($id_pegawai)
    {

        $get_pegawai = $this->Wla_model->by_id_pegawai($id_pegawai);
        $output = [
            "get_pegawai" => $get_pegawai,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function tambah_pegawai()
    {
        $nama_pegawai = $this->input->post('nama_pegawai');
        $telepone = $this->input->post('telepone');
        $alamat = $this->input->post('alamat');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $role = $this->input->post('role');
        $data = [
            'nama_pegawai' => $nama_pegawai,
            'telepone' => $telepone,
            'alamat' => $alamat,
            'username' => $username,
            'role' => $role,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $this->Wla_model->add_pegawai($data);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function hapus_pegawai($id_pegawai)
    {
        $this->Wla_model->delete_pegawai($id_pegawai);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    function edit_pegawai($id_pegawai)
    {
        $data['title'] = 'Edit Pegawai';
        $data['row_pegawai'] = $this->Wla_model->by_id_pegawai($id_pegawai);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/pegawai/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/pegawai/ajax');
    }
    public function edit_pegawai_post()
    {
        $where = [
            'id_pegawai' => $this->input->post('id_pegawai')
        ];

        $nama_pegawai = $this->input->post('nama_pegawai');
        $telepone = $this->input->post('telepone');
        $alamat = $this->input->post('alamat');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $role = $this->input->post('role');
        $data = [
            'nama_pegawai' => $nama_pegawai,
            'telepone' => $telepone,
            'alamat' => $alamat,
            'username' => $username,
            'role' => $role,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $this->Wla_model->update_pegawai($data, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    //  ini untuk kategori 

    function kategori()
    {
        $data['title'] = 'Kategori';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/kategori/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/kategori/ajax');
    }


    public function get_table_kategori()
    {
        $resultss = $this->Wla_model->get_table_kategori();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_kategori;
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id_kategori(' . "'" . $angga->id_kategori . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id_kategori(' . "'" . $angga->id_kategori . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Wla_model->count_all_data_kategori(),
            "recordsFiltered" => $this->Wla_model->count_filtered_data_kategori(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function by_id_kategori($id_kategori)
    {

        $get_kategori = $this->Wla_model->by_id_kategori($id_kategori);
        $output = [
            "get_kategori" => $get_kategori,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function tambah_kategori()
    {
        $nama_kategori = $this->input->post('nama_kategori');
        $data = [
            'nama_kategori' => $nama_kategori,
        ];
        $this->Wla_model->add_kategori($data);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    public function hapus_kategori($id_kategori)
    {
        $this->Wla_model->delete_kategori($id_kategori);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    function edit_kategori($id_kategori)
    {
        $data['title'] = 'Edit kategori';
        $data['row_kategori'] = $this->Wla_model->by_id_kategori($id_kategori);
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/kategori/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/kategori/ajax');
    }
    public function edit_kategori_post()
    {
        $where = [
            'id_kategori' => $this->input->post('id_kategori')
        ];
        $nama_kategori = $this->input->post('nama_kategori');
        $data = [
            'nama_kategori' => $nama_kategori,
        ];
        $this->Wla_model->update_kategori($data, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    //  ini untuk sub_kategori 

    function sub_kategori()
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['title'] = 'Sub Kategori';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/sub_kategori/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/sub_kategori/ajax');
    }


    public function get_table_sub_kategori()
    {
        $resultss = $this->Wla_model->get_table_sub_kategori();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_sub_kategori;
            $row[] =  $angga->nama_kategori;
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id_sub_kategori(' . "'" . $angga->id_sub_kategori . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id_sub_kategori(' . "'" . $angga->id_sub_kategori . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Wla_model->count_all_data_sub_kategori(),
            "recordsFiltered" => $this->Wla_model->count_filtered_data_sub_kategori(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function by_id_sub_kategori($id_sub_kategori)
    {

        $get_sub_kategori = $this->Wla_model->by_id_sub_kategori($id_sub_kategori);
        $output = [
            "get_sub_kategori" => $get_sub_kategori,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_sub_kategori_schedule($id_sub_kategori)
    {

        $get_sub_kategori = $this->Wla_model->by_id_sub_kategori($id_sub_kategori);
        $meeting_yang_diikuti = $this->Wla_model->meeting_yang_diikuti_by_sub_kategori($id_sub_kategori);
        $total_jam = $this->Wla_model->total_jam_meeting_by_sub_kategori($id_sub_kategori);
        $get_catatan = $this->Wla_model->get_all_catatan_sub_kategori($id_sub_kategori);
        $get_catatan_done = $this->Wla_model->get_all_catatan_sub_kategori_done($id_sub_kategori);
        $output = [
            "get_sub_kategori" => $get_sub_kategori,
            "meeting_yang_diikuti" => $meeting_yang_diikuti,
            "total_jam" => $total_jam,
            "get_catatan" => $get_catatan,
            "get_catatan_done" => $get_catatan_done

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_sub_kategori()
    {
        $nama_sub_kategori = $this->input->post('nama_sub_kategori');
        $id_kategori = $this->input->post('id_kategori');
        $warna_sub_kategori = $this->input->post('warna_sub_kategori');
        $text_sub_kategori = $this->input->post('text_sub_kategori');
        $data = [
            'warna_sub_kategori' => $warna_sub_kategori,
            'text_sub_kategori' => $text_sub_kategori,
            'nama_sub_kategori' => $nama_sub_kategori,
            'id_kategori' => $id_kategori,
        ];
        $this->Wla_model->add_sub_kategori($data);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    public function hapus_sub_kategori($id_sub_kategori)
    {
        $this->Wla_model->delete_sub_kategori($id_sub_kategori);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }
    function edit_sub_kategori($id_sub_kategori)
    {
        $data['title'] = 'Edit Sub Kategori';
        $data['row_sub_kategori'] = $this->Wla_model->by_id_sub_kategori($id_sub_kategori);
        $data['kategori'] = $this->Wla_model->result_kategori();
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/sub_kategori/edit', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/sub_kategori/ajax');
    }
    public function edit_sub_kategori_post()
    {
        $where = [
            'id_sub_kategori' => $this->input->post('id_sub_kategori')
        ];
        $nama_sub_kategori = $this->input->post('nama_sub_kategori');
        $warna_sub_kategori = $this->input->post('warna_sub_kategori');
        $text_sub_kategori = $this->input->post('text_sub_kategori');
        $id_kategori = $this->input->post('id_kategori');
        $data = [
            'nama_sub_kategori' => $nama_sub_kategori,
            'warna_sub_kategori' => $warna_sub_kategori,
            'text_sub_kategori' => $text_sub_kategori,
            'id_kategori' => $id_kategori,
        ];
        $this->Wla_model->update_sub_kategori($data, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }



    function kategori_list()
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['pegawai'] = $this->Wla_model->get_table_pegawai_result();
        $data['title'] = 'Sub Kategori';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/kategori_list/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/kategori_list/ajax');
    }


    function agenda()
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['title'] = 'Sub Kategori';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/agenda/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/agenda/ajax');
    }

    function list_agenda()
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['pegawai'] = $this->Wla_model->result_pegawai();
        $data['title'] = 'List Agenda';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/list_agenda/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/list_agenda/ajax');
    }


    function dashboard()
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['pegawai'] = $this->Wla_model->result_pegawai();
        $data['title'] = 'Dashboard';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/dashboard/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/dashboard/ajax');
    }

    public function simpan_agenda()
    {
        $data = [
            'id_kategori' => $this->input->post('id_kategori'),
            'id_sub_kategori' => $this->input->post('id_sub_kategori'),
            'id_pegawai' => $this->session->userdata('id_pegawai'),
            'quadrant' => $this->input->post('quadrant'),
            'agenda' => $this->input->post('agenda'),
            'tanggal' => $this->input->post('tanggal'),
            'lokasi' => $this->input->post('lokasi'),
            'waktu_selesai' => $this->input->post('waktu_selesai'),
            'waktu_mulai' => $this->input->post('waktu_mulai'),
            'sts_pengajuan' => 1,
        ];
        $id_schedule = $this->Wla_model->insert_agenda($data);
        if ($id_schedule) {
            $peserta = explode(',', $this->input->post('peserta_terpilih'));
            if (!empty($peserta)) {
                $this->Wla_model->insert_peserta($id_schedule, $peserta);
            }
            $peserta_lain = explode(',', $this->input->post('peserta_lain_terpilih'));
            if (!empty($peserta_lain)) {
                $this->Wla_model->insert_peserta_lain($id_schedule, $peserta_lain);
            }

            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode('error'));
        }
    }


    public function edit_agenda()
    {
        $id_schedule = $this->input->post('id_schedule_edit');
        $where = [
            'id_schedule' => $id_schedule,
        ];
        $data = [
            'id_kategori' => $this->input->post('id_kategori'),
            'id_sub_kategori' => $this->input->post('id_sub_kategori'),
            'quadrant' => $this->input->post('quadrant'),
            'agenda' => $this->input->post('agenda'),
            'tanggal' => $this->input->post('tanggal'),
            'lokasi' => $this->input->post('lokasi'),
            'waktu_selesai' => $this->input->post('waktu_selesai'),
            'waktu_mulai' => $this->input->post('waktu_mulai'),
        ];
        $this->Wla_model->update_agenda($data, $where);
        if ($id_schedule) {
            $peserta = explode(',', $this->input->post('peserta_terpilih2'));
            if (!empty($peserta)) {
                $existing_peserta = $this->Wla_model->get_existing_peserta($id_schedule);
                $new_peserta = array_diff($peserta, $existing_peserta);
                if (!empty($new_peserta)) {
                    $this->Wla_model->insert_peserta($id_schedule, $new_peserta);
                }
            }
            $peserta_lain = explode(',', $this->input->post('peserta_lain_terpilih2'));
            if (!empty($peserta_lain)) {
                $existing_peserta_lain = $this->Wla_model->get_existing_peserta_lain($id_schedule);
                $new_peserta_lain = array_diff($peserta_lain, $existing_peserta_lain);
                if (!empty($new_peserta_lain)) {
                    $this->Wla_model->insert_peserta_lain($id_schedule, $new_peserta_lain);
                }
            }
            $this->output->set_content_type('application/json')->set_output(json_encode('success'));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode('error'));
        }
    }



    function schedule()
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['pegawai'] = $this->Wla_model->result_pegawai();
        $data['title'] = 'Schedule';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/schedule/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/schedule/ajax');
    }

    function filter_schedule($id_pegawai)
    {
        $data['kategori'] = $this->Wla_model->result_kategori();
        $data['pegawai'] = $this->Wla_model->result_pegawai();
        $data['id_pegawai'] = $id_pegawai;
        $data['title'] = 'Schedule';
        $this->load->view('template/header', $data);
        $this->load->view('template/navbar');
        $this->load->view('template/sidebar');
        $this->load->view('wla/filter_schedule/index', $data);
        $this->load->view('template/footer');
        $this->load->view('wla/filter_schedule/ajax', $data);
    }


    public function get_events()
    {
        $events = $this->Wla_model->get_events();
        $data = [];
        foreach ($events as $event) {
            $data[] = [
                'id_schedule' => $event['id_schedule'],
                'agenda' => $event['agenda'],
                'title' => $event['nama_sub_kategori'],
                'nama_kategori' => $event['nama_kategori'],
                'nama_sub_kategori' => $event['nama_sub_kategori'],
                'waktu_mulai' => $event['waktu_mulai'],
                'waktu_selesai' => $event['waktu_selesai'],
                'start' => $event['tanggal'] . 'T' . $event['waktu_mulai'],
                'end' => $event['tanggal'] . 'T' . $event['waktu_selesai'],
                'backgroundColor' => $event['warna_sub_kategori'],
                'borderColor' => '#f8b400',
                'textColor' => $event['text_sub_kategori'],
                'description' => $event['agenda'], // Deskripsi acara
                'lokasi' => $event['lokasi'], // Deskripsi acara
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function get_events_filter($id_pegawai)
    {
        $events = $this->Wla_model->get_events_filter($id_pegawai);
        $data = [];
        foreach ($events as $event) {
            $data[] = [
                'id_schedule' => $event['id_schedule'],
                'agenda' => $event['agenda'],
                'title' => $event['nama_sub_kategori'],
                'nama_kategori' => $event['nama_kategori'],
                'nama_sub_kategori' => $event['nama_sub_kategori'],
                'waktu_mulai' => $event['waktu_mulai'],
                'waktu_selesai' => $event['waktu_selesai'],
                'start' => $event['tanggal'] . 'T' . $event['waktu_mulai'],
                'end' => $event['tanggal'] . 'T' . $event['waktu_selesai'],
                'backgroundColor' => $event['warna_sub_kategori'],
                'borderColor' => '#f8b400',
                'textColor' => $event['text_sub_kategori'],
                'description' => $event['agenda'], // Deskripsi acara
                'lokasi' => $event['lokasi'], // Deskripsi acara
                'key_point' => $event['key_point'],
            ];
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function get_events_row($id_shcedule)
    {
        $event = $this->Wla_model->get_events_row($id_shcedule);
        $get_peserta_terpilih = $this->Wla_model->get_all_peserta_terpilih($id_shcedule);
        $get_peserta_terpilih_lain = $this->Wla_model->get_all_peserta_terpilih_lain($id_shcedule);
        $get_table_file_schedule = $this->Wla_model->get_all_table_file_schedule($id_shcedule);
        $get_table_foto_schedule = $this->Wla_model->get_all_table_foto_schedule($id_shcedule);
        $output = [
            "event" => $event,
            "get_peserta_terpilih" => $get_peserta_terpilih,
            "get_peserta_terpilih_lain" => $get_peserta_terpilih_lain,
            "get_table_file_schedule" => $get_table_file_schedule,
            "get_table_foto_schedule" => $get_table_foto_schedule,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function hapus_agenda($id_shcedule)
    {
        $this->Wla_model->delete_agenda($id_shcedule);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function hapus_perserta_terpilih($id_perserta_ss_amtd)
    {
        $this->Wla_model->delete_perserta_terpilih($id_perserta_ss_amtd);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function hapus_perserta_terpilih_lain($id_peserta_lain)
    {
        $this->Wla_model->delete_perserta_terpilih_lain($id_peserta_lain);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function get_sub_kategori()
    {
        $id_kategori = $this->input->post('id_kategori');
        $sub_kategori = $this->Wla_model->get_sub_kategori($id_kategori);
        $this->output->set_content_type('application/json')->set_output(json_encode($sub_kategori));
    }


    public function get_table_schedule()
    {
        $resultss = $this->Wla_model->get_table_schedule();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_pegawai;
            $row[] =  $angga->agenda;
            $row[] =  $angga->nama_sub_kategori;
            $row[] =  $angga->tanggal;
            if ($angga->sts_pengajuan == 1) {
                $row[] = '<small class="badge badge-warning">Pengajuan</small>';
            } else {
                $row[] = '<small class="badge badge-success">Approve</small>';
            }
            if ($this->session->userdata('role') == 1) {
                $row[] = '<a href="javascript:;"  class="btn btn-sm btn-success" onClick="by_id_schedule(' . "'" . $angga->id_schedule . "','approve'" . ')"><i class="fas fa fa-check"></i> Approve </a>
                <a href="javascript:;"  class="btn btn-sm btn-primary" onClick="by_id_schedule(' . "'" . $angga->id_schedule . "','detail'" . ')"><i class="fas fa fa-eye"></i> Detail </a>
                <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id_schedule(' . "'" . $angga->id_schedule . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            } else {
                $row[] = '
                <a href="javascript:;"  class="btn btn-sm btn-primary" onClick="by_id_schedule(' . "'" . $angga->id_schedule . "','detail'" . ')"><i class="fas fa fa-eye"></i> Detail </a>';
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Wla_model->count_all_data_schedule(),
            "recordsFiltered" => $this->Wla_model->count_filtered_data_schedule(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
    public function by_id_schedule($id_schedule)
    {

        $get_schedule = $this->Wla_model->by_id_schedule($id_schedule);
        $get_peserta_terpilih = $this->Wla_model->get_all_peserta_terpilih($id_schedule);
        $get_peserta_terpilih_lain = $this->Wla_model->get_all_peserta_terpilih_lain($id_schedule);
        $output = [
            "get_schedule" => $get_schedule,
            "get_peserta_terpilih" => $get_peserta_terpilih,
            "get_peserta_terpilih_lain" => $get_peserta_terpilih_lain,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    function approve_agenda($id_schedule)
    {
        $where = [
            'id_schedule' => $id_schedule,
        ];
        $data = [
            'sts_pengajuan' => 2,
        ];
        $this->Wla_model->update_agenda($data, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function upload_file_schedule()
    {
        $id_schedule = $this->input->post('id_schedule');
        $nama_file = $this->input->post('nama_file');
        if (!empty($_FILES['file_schedule']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['file_schedule']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_schedule')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $data = [
                    'id_schedule' => $id_schedule,
                    'nama_file' => $nama_file,
                    'file_schedule' => $file_name,
                ];
                $this->db->insert('tbl_file_schedule', $data);
                echo json_encode(
                    [
                        'status' => 'success',
                        'id_schedule' => $id_schedule,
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


    public function hapus_file_schedule($id_file_schedule)
    {
        $this->db->delete('tbl_file_schedule', ['id_file_schedule' => $id_file_schedule]);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }


    public function hapus_foto_schedule($id_foto_schedule)
    {
        $this->db->delete('tbl_foto_schedule', ['id_foto_schedule' => $id_foto_schedule]);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function update_key_point($id_schedule)
    {
        $where = [
            'id_schedule' => $id_schedule,
        ];
        $data = [
            'key_point' => $this->input->post('key_point'),
        ];
        $this->Wla_model->update_agenda($data, $where);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    public function upload_foto_schedule()
    {
        $id_schedule = $this->input->post('id_schedule');
        $files = $_FILES;
        $jumlah_file = count($files['foto_schedule']['name']);

        $upload_data = [];

        for ($i = 0; $i < $jumlah_file; $i++) {
            if (!empty($files['foto_schedule']['name'][$i])) {
                // Mapping satu file ke $_FILES['file']
                $_FILES['file']['name']     = $files['foto_schedule']['name'][$i];
                $_FILES['file']['type']     = $files['foto_schedule']['type'][$i];
                $_FILES['file']['tmp_name'] = $files['foto_schedule']['tmp_name'][$i];
                $_FILES['file']['error']    = $files['foto_schedule']['error'][$i];
                $_FILES['file']['size']     = $files['foto_schedule']['size'][$i];

                // Konfigurasi upload
                $config['upload_path']   = './foto_iklan/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 10000;
                $config['file_name']     = time() . '_' . rand(1000, 9999) . '_' . $_FILES['file']['name'];

                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('file')) {
                    $data = $this->upload->data();
                    $upload_data[] = [
                        'id_schedule'    => $id_schedule,
                        'foto_schedule'  => $data['file_name'],
                    ];
                }
            }
        }

        // Simpan ke database jika ada file yang berhasil diupload
        if (!empty($upload_data)) {
            $this->db->insert_batch('tbl_foto_schedule', $upload_data);
            echo json_encode(['status' => 'success', 'id_schedule' => $id_schedule]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Tidak ada file berhasil diupload']);
        }
    }


    public function tambah_uraian()
    {

        $id_sub_kategori = $this->input->post('id_sub_kategori_uraian');
        $uraian = $this->input->post('uraian');
        $id_pegawai = $this->input->post('id_pegawai');
        $jadwal = $this->input->post('jadwal');
        $keterangan = $this->input->post('keterangan');
        $data = [
            'id_sub_kategori' => $id_sub_kategori,
            'uraian' => $uraian,
            'id_pegawai' => $id_pegawai,
            'jadwal' => $jadwal,
            'keterangan' => $keterangan,
            'sts_checked' => 0,
        ];
        $this->Wla_model->add_uraian($data);
        $get_catatan = $this->Wla_model->get_all_catatan_sub_kategori($id_sub_kategori);
        $get_catatan_done = $this->Wla_model->get_all_catatan_sub_kategori_done($id_sub_kategori);
        $output = [
            "get_catatan" => $get_catatan,
            "get_catatan_done" => $get_catatan_done
        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function update_status_uraian()
    {

        $id_uraian = $this->input->post('id_uraian');
        $get_uraian = $this->Wla_model->get_row_uraian($id_uraian);
        $sts_checked = $this->input->post('sts_checked');
        $id_sub_kategori = $get_uraian['id_sub_kategori'];
        if ($get_uraian['sts_checked'] == 1) {
            $where = [
                'id_uraian' => $id_uraian,
            ];
            $data = [
                'sts_checked' => 0,
            ];
            $this->Wla_model->update_uraian($data, $where);
        } else {
            $where = [
                'id_uraian' => $id_uraian,
            ];
            $data = [
                'sts_checked' => 1,
            ];
            $this->Wla_model->update_uraian($data, $where);
        }


        $get_catatan = $this->Wla_model->get_all_catatan_sub_kategori($id_sub_kategori);
        $get_catatan_done = $this->Wla_model->get_all_catatan_sub_kategori_done($id_sub_kategori);
        $output = [
            "get_catatan" => $get_catatan,
            "get_catatan_done" => $get_catatan_done
        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }
}
