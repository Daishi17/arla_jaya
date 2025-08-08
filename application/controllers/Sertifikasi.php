<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sertifikasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->model('Sertifikasi/Sertifikasi_model');
        $this->load->library(array('form_validation', 'recaptcha'));
    }
    function index()
    {
        $data['title'] = 'Dashboard';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/dashboard/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/dashboard/ajax');
    }


    function pegawai()
    {
        $data['title'] = 'PEGAWAI';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pegawai/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pegawai/ajax');
    }

    public function get_table_pegawai()
    {
        $resultss = $this->Sertifikasi_model->get_table_pegawai();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_pegawai;
            $row[] =  $angga->telepone;
            $row[] =  $angga->alamat;
            $row[] =  $angga->jabatan;
            if ($angga->hak_akses == 'user') {
                $row[] =  ' <span class="badge badge-warning">' . $angga->hak_akses . '</span>';
            } else {
                $row[] =  ' <span class="badge badge-success">' . $angga->hak_akses . '</span>';
            }
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_pegawai . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pegawai . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_pegawai(),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_pegawai(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_pegawai($id_pegawai)
    {

        $get_pegawai = $this->Sertifikasi_model->by_id_pegawai($id_pegawai);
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
        $jabatan = $this->input->post('jabatan');
        $hak_akses = $this->input->post('hak_akses');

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
                    'nama_pegawai' => $nama_pegawai,
                    'telepone' => $telepone,
                    'alamat' => $alamat,
                    'username' => $username,
                    'jabatan' => $jabatan,
                    'hak_akses' => $hak_akses,
                    'role' => 1,
                    'akses' => 'sertifikasi',
                    'foto' => $file_name,
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ];
                $this->Sertifikasi_model->add_pegawai($data);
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

    public function hapus_pegawai($id_pegawai)
    {
        $this->Sertifikasi_model->delete_pegawai($id_pegawai);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_pegawai($id_pegawai)
    {
        $data['title'] = 'Edit Pegawai';
        $data['row_user'] = $this->Sertifikasi_model->by_id_pegawai($id_pegawai);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pegawai/edit', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pegawai/ajax', $data);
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
        $jabatan = $this->input->post('jabatan');
        $hak_akses = $this->input->post('hak_akses');
        if (!empty($_FILES['foto']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['foto']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('foto')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                if ($password == null) {
                    $data = [
                        'nama_pegawai' => $nama_pegawai,
                        'telepone' => $telepone,
                        'alamat' => $alamat,
                        'username' => $username,
                        'jabatan' => $jabatan,
                        'hak_akses' => $hak_akses,
                        'role' => 1,
                        'akses' => 'sertifikasi',
                        'foto' => $file_name,
                    ];
                } else {
                    $data = [
                        'nama_pegawai' => $nama_pegawai,
                        'telepone' => $telepone,
                        'alamat' => $alamat,
                        'username' => $username,
                        'jabatan' => $jabatan,
                        'hak_akses' => $hak_akses,
                        'role' => 1,
                        'akses' => 'sertifikasi',
                        'foto' => $file_name,
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                    ];
                }
                $this->Sertifikasi_model->update_pegawai($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            } else {
                if ($password == null) {
                    $data = [
                        'nama_pegawai' => $nama_pegawai,
                        'telepone' => $telepone,
                        'alamat' => $alamat,
                        'username' => $username,
                        'jabatan' => $jabatan,
                        'hak_akses' => $hak_akses,
                        'role' => 1,
                        'akses' => 'sertifikasi',
                    ];
                } else {
                    $data = [
                        'nama_pegawai' => $nama_pegawai,
                        'telepone' => $telepone,
                        'alamat' => $alamat,
                        'username' => $username,
                        'jabatan' => $jabatan,
                        'hak_akses' => $hak_akses,
                        'role' => 1,
                        'akses' => 'sertifikasi',
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                    ];
                }
                $this->Sertifikasi_model->update_pegawai($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            }
        } else {
            if ($password == null) {
                $data = [
                    'nama_pegawai' => $nama_pegawai,
                    'telepone' => $telepone,
                    'alamat' => $alamat,
                    'username' => $username,
                    'jabatan' => $jabatan,
                    'hak_akses' => $hak_akses,
                    'role' => 1,
                    'akses' => 'sertifikasi',
                ];
            } else {
                $data = [
                    'nama_pegawai' => $nama_pegawai,
                    'telepone' => $telepone,
                    'alamat' => $alamat,
                    'username' => $username,
                    'jabatan' => $jabatan,
                    'hak_akses' => $hak_akses,
                    'role' => 1,
                    'akses' => 'sertifikasi',
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                ];
            }
            $this->Sertifikasi_model->update_pegawai($data, $where);
            echo json_encode(
                [
                    'status' => 'success',
                    'message' => 'File berhasil diupload.'
                ]
            );
        }
    }



    function kelola_sertifikasi()
    {
        $data['title'] = 'SERTIFIKASI';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/kelola_sertifikasi/ajax');
    }


    function monitoring_sertifikasi()
    {

        $data['title'] = 'MONITORING SERTIFIKASI';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/monitoring', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/kelola_sertifikasi/ajax');
    }

    function logging_sertifikasi()
    {
        $data['logging'] = $this->Sertifikasi_model->result_logging();
        $data['title'] = 'LOGGING SERTIFIKASI';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/logging', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/kelola_sertifikasi/ajax');
    }

    function profile()
    {
        $data['row_user'] = $this->Sertifikasi_model->row_user($this->session->userdata('id_pegawai'));
        $data['title'] = 'PROFILE DAN SETTING';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/profile', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pegawai/ajax');
    }


    function dashboard()
    {
        $data['row_user'] = $this->Sertifikasi_model->row_user($this->session->userdata('id_pegawai'));
        $data['count_sertifikasi_aktif'] = $this->Sertifikasi_model->count_sertifikasi_by_status();
        $data['title'] = 'DASHBOARD PENGAJUAN';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/dashboard', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/kelola_sertifikasi/ajax');
    }

    public function grafik_status_sertifikasi()
    {
        $data = [
            'aktif' => $this->Sertifikasi_model->count_sertifikasi_by_status('Aktif'),
            'mau_habis' => $this->Sertifikasi_model->count_sertifikasi_by_status('Mau Habis'),
            'expired' => $this->Sertifikasi_model->count_sertifikasi_by_status('Expired'),
        ];

        // Kirim data dalam format JSON (misal untuk AJAX)
        echo json_encode($data);
    }



    public function get_table_logging_sertifikasi()
    {
        $resultss = $this->Sertifikasi_model->get_table_logging_sertifikasi();
        $today = date('Y-m-d');
        $thirty_days_ahead = date('Y-m-d', strtotime('+30 days'));
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_pegawai;
            $row[] =  $angga->nama_sertifikasi;
            $row[] =  $angga->nomor_sertifikasi;
            // Tentukan warna berdasarkan status tanggal expired
            $tanggal_expired = $angga->tanggal_expired;

            if ($tanggal_expired >= $thirty_days_ahead) {
                // Masih aman
                $badge_class = 'badge-success'; // Hijau
                $status = 'Aktif'; // Hijau
            } elseif ($tanggal_expired >= $today && $tanggal_expired < $thirty_days_ahead) {
                // Akan expired dalam 30 hari
                $badge_class = 'badge-warning'; // Kuning
                $status = 'Mau Habis'; // Hijau
            } else {
                // Sudah expired
                $badge_class = 'badge-danger'; // Merah
                $status = 'Expired'; // Hijau
            }

            $row[] = '<span class="badge badge-sm ' . $badge_class . '">' . $tanggal_expired . ' || ' . $status . '</span>';
            $row[] =  $angga->waktu_ubah;
            $row[] =  $angga->keterangan_berubah;
        }
        $data[] = $row;
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_logging_sertifikasi(),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_logging_sertifikasi(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    public function get_table_sertifikasi()
    {
        $resultss = $this->Sertifikasi_model->get_table_sertifikasi();
        $today = date('Y-m-d');
        $thirty_days_ahead = date('Y-m-d', strtotime('+30 days'));
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_sertifikasi;
            $row[] =  $angga->nomor_sertifikasi;
            // Tentukan warna berdasarkan status tanggal expired
            $tanggal_expired = $angga->tanggal_expired;

            if ($tanggal_expired >= $thirty_days_ahead) {
                // Masih aman
                $badge_class = 'badge-success'; // Hijau
                $status = 'Aktif'; // Hijau
            } elseif ($tanggal_expired >= $today && $tanggal_expired < $thirty_days_ahead) {
                // Akan expired dalam 30 hari
                $badge_class = 'badge-warning'; // Kuning
                $status = 'Mau Habis'; // Hijau
            } else {
                // Sudah expired
                $badge_class = 'badge-danger'; // Merah
                $status = 'Expired'; // Hijau
            }

            $row[] = '<span class="badge badge-sm ' . $badge_class . '">' . $tanggal_expired . ' || ' . $status . '</span>';

            $row[] =  $angga->penanggung_jawab;
            $row[] =  $angga->divisi;
            if ($angga->status_permintaan == 1) {
                $row[] =  ' <span class="badge badge-warning">Pemeriksaan</span>';
            } else if ($angga->status_permintaan == 2) {
                $row[] =  ' <span class="badge badge-success">Approved</span>';
            } else if ($angga->status_permintaan == 4) {
                $row[] =  ' <span class="badge badge-success">Approved</span>';
            } else {
                $row[] =  ' <span class="badge badge-danger">Revisi</span>';
            }
            if ($this->session->userdata('hak_akses') == 'admin') {
                if ($angga->status_permintaan == 1) {
                    $row[] = '
                <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle btn-block" type="button" id="dropdownMenuButton' . $angga->id_sertifikasi . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton' . $angga->id_sertifikasi . '">
                <a class="dropdown-item text-success" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'akses\')"><i class="fas fa-eye"></i> Approve</a>
                    <a class="dropdown-item text-primary" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'detail\')"><i class="fas fa-eye"></i> Detail</a>
                    <a class="dropdown-item text-warning" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'edit\')"><i class="fas fa-edit"></i> Edit</a>
                    <a class="dropdown-item text-danger" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'hapus\')"><i class="fas fa-trash"></i> Hapus</a>
                </div>
                </div>';
                } else if ($angga->status_permintaan == 2) {
                    $row[] = '
                <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle btn-block" type="button" id="dropdownMenuButton' . $angga->id_sertifikasi . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton' . $angga->id_sertifikasi . '">
                    <a class="dropdown-item text-primary" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'detail\')"><i class="fas fa-eye"></i> Detail</a>
                    <a class="dropdown-item text-warning" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'edit\')"><i class="fas fa-edit"></i> Edit</a>
                    <a class="dropdown-item text-danger" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'hapus\')"><i class="fas fa-trash"></i> Hapus</a>
                </div>
                </div>';
                } else {
                    $row[] = '
                <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle btn-block" type="button" id="dropdownMenuButton' . $angga->id_sertifikasi . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton' . $angga->id_sertifikasi . '">
                <a class="dropdown-item text-success" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'akses\')"><i class="fas fa-eye"></i> Permintaan Update</a>
                    <a class="dropdown-item text-primary" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'detail\')"><i class="fas fa-eye"></i> Detail</a>
                    <a class="dropdown-item text-warning" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'edit\')"><i class="fas fa-edit"></i> Edit</a>
                    <a class="dropdown-item text-danger" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'hapus\')"><i class="fas fa-trash"></i> Hapus</a>
                </div>
                </div>';
                }
            } else {
                if ($angga->status_permintaan == 1) {
                    $row[] = '
                <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle btn-block" type="button" id="dropdownMenuButton' . $angga->id_sertifikasi . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton' . $angga->id_sertifikasi . '">
                    <a class="dropdown-item text-primary" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'detail\')"><i class="fas fa-eye"></i> Detail</a>
                    <a class="dropdown-item text-warning" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'edit\')"><i class="fas fa-edit"></i> Edit</a>
                    <a class="dropdown-item text-danger" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'hapus\')"><i class="fas fa-trash"></i> Hapus</a>
                </div>
                </div>';
                } else if ($angga->status_permintaan == 4) {
                    $row[] = '
                <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle btn-block" type="button" id="dropdownMenuButton' . $angga->id_sertifikasi . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton' . $angga->id_sertifikasi . '">
                    <a class="dropdown-item text-primary" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'detail\')"><i class="fas fa-eye"></i> Detail</a>
                    <a class="dropdown-item text-warning" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'edit\')"><i class="fas fa-edit"></i> Edit</a>
                    <a class="dropdown-item text-danger" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'hapus\')"><i class="fas fa-trash"></i> Hapus</a>
                </div>
                </div>';
                } else {
                    $row[] = '
                <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle btn-block" type="button" id="dropdownMenuButton' . $angga->id_sertifikasi . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Aksi
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton' . $angga->id_sertifikasi . '">
                    <a class="dropdown-item text-primary" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'detail\')"><i class="fas fa-eye"></i> Detail</a>
                    <a class="dropdown-item text-warning" href="javascript:;" onClick="by_id(\'' . $angga->id_sertifikasi . '\', \'akses\')"><i class="fas fa-edit"></i> Minta Akses Sertifikasi</a>
                </div>
                </div>';
                }
            }
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_sertifikasi(),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_sertifikasi(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_sertifikasi($id_sertifikasi)
    {

        $get_sertifikasi = $this->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $output = [
            "get_sertifikasi" => $get_sertifikasi,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_sertifikasi()
    {

        $nama_sertifikasi = $this->input->post('nama_sertifikasi');
        $nomor_sertifikasi = $this->input->post('nomor_sertifikasi');
        $penanggung_jawab = $this->input->post('penanggung_jawab');
        $tanggal_terbit = $this->input->post('tanggal_terbit');
        $tanggal_expired = $this->input->post('tanggal_expired');
        $kategori = $this->input->post('kategori');

        if (!empty($_FILES['file_dokumen']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg|pdf';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['file_dokumen']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_dokumen')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $data = [
                    'nama_sertifikasi' => $nama_sertifikasi,
                    'nomor_sertifikasi' => $nomor_sertifikasi,
                    'penanggung_jawab' => $penanggung_jawab,
                    'tanggal_terbit' => $tanggal_terbit,
                    'tanggal_expired' => $tanggal_expired,
                    'kategori' => $kategori,
                    'status_permintaan' => 1,
                    'id_pegawai' => $this->session->userdata('id_pegawai'),
                    'file_dokumen' => $file_name,
                ];
                $id_sertifikasi_insert =  $this->Sertifikasi_model->add_sertifikasi($data);
                $data_log = [
                    'id_sertifikasi' => $id_sertifikasi_insert,
                    'waktu_ubah' => date('Y-m-d H:i:s'),
                    'keterangan_berubah' => 'Baru Buat Dokumen' . $nama_sertifikasi . ' - ' . $nomor_sertifikasi,
                ];
                $this->Sertifikasi_model->add_ke_log_sertifikasi($data_log);
                $this->kirim_wa->kirim_wa_user($id_sertifikasi_insert);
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

    public function hapus_sertifikasi($id_sertifikasi)
    {
        $this->Sertifikasi_model->delete_sertifikasi($id_sertifikasi);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_sertifikasi($id_sertifikasi)
    {
        $data['title'] = 'EDIT SERTIFIKASI';
        $data['row_sertifikasi'] = $this->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/edit', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/kelola_sertifikasi/ajax', $data);
    }

    function detail_sertifikasi($id_sertifikasi)
    {
        $data['title'] = 'DETAIL SERTIFIKASI';
        $data['row_sertifikasi'] = $this->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/kelola_sertifikasi/detail', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/kelola_sertifikasi/ajax', $data);
    }

    function permintaan_askses_sertifikasi_post()
    {
        $keterangan = $this->input->post('keterangan_perubahan');
        $where = [
            'id_sertifikasi' => $this->input->post('id_sertifikasi_akses')
        ];
        if ($this->session->userdata('hak_akses') == 'user') {
            $data = [
                'status_permintaan' => 3,
                'keterangan_perubahan' => $keterangan,
            ];
            $this->Sertifikasi_model->update_sertifikasi($data, $where);
            $this->kirim_wa->kirim_wa_user_perubahan_dokumen($this->input->post('id_sertifikasi_akses'));
        } else {
            $get_sertifikasi = $this->Sertifikasi_model->by_id_sertifikasi($this->input->post('id_sertifikasi_akses'));
            if ($get_sertifikasi['status_permintaan'] == 3) {
                $data = [
                    'status_permintaan' => 4,
                    'keterangan_perubahan' => '',
                ];
                $this->kirim_wa->kirim_wa_user_approve_status_permintaan_dokumen($this->input->post('id_sertifikasi_akses'));
                $data_log = [
                    'id_sertifikasi' => $get_sertifikasi['id_sertifikasi'],
                    'waktu_ubah' => date('Y-m-d H:i:s'),
                    'keterangan_berubah' => $get_sertifikasi['keterangan_perubahan'],
                ];
                $this->Sertifikasi_model->add_ke_log_sertifikasi($data_log);
                $this->Sertifikasi_model->update_sertifikasi($data, $where);
            } else {
                $data = [
                    'status_permintaan' => 2,
                    'keterangan_perubahan' => '',
                ];
                $this->kirim_wa->kirim_wa_user_approve_awal_dokumen($this->input->post('id_sertifikasi_akses'));
                $this->Sertifikasi_model->update_sertifikasi($data, $where);
            }
        }

        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }

    public function edit_sertifikasi_post()
    {
        $where = [
            'id_sertifikasi' => $this->input->post('id_sertifikasi')
        ];

        $get_sertifikasi = $this->Sertifikasi_model->by_id_sertifikasi($this->input->post('id_sertifikasi'));
        $nama_sertifikasi = $this->input->post('nama_sertifikasi');
        $nomor_sertifikasi = $this->input->post('nomor_sertifikasi');
        $penanggung_jawab = $this->input->post('penanggung_jawab');
        $tanggal_terbit = $this->input->post('tanggal_terbit');
        $tanggal_expired = $this->input->post('tanggal_expired');
        $kategori = $this->input->post('kategori');

        if (!empty($_FILES['file_dokumen']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg|pdf';
            $config['max_size']      = '';
            $config['file_name']     = time() . '_' . $_FILES['file_dokumen']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_dokumen')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                if ($get_sertifikasi['status_permintaan'] == 4) {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 2,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                        'file_dokumen' => $file_name,
                    ];
                } else {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 1,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                        'file_dokumen' => $file_name,
                    ];
                }


                $this->Sertifikasi_model->update_sertifikasi($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            } else {
                if ($get_sertifikasi['status_permintaan'] == 4) {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 2,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                    ];
                } else {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 1,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                    ];
                }
                $this->Sertifikasi_model->update_sertifikasi($data, $where);
                echo json_encode(
                    [
                        'status' => 'success',
                        'message' => 'File berhasil diupload.'
                    ]
                );
            }
        } else {
            if ($nama_sertifikasi == null) {
                if ($get_sertifikasi['status_permintaan'] == 4) {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 2,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                    ];
                } else {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 1,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                    ];
                }
            } else {
                if ($get_sertifikasi['status_permintaan'] == 4) {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 2,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                    ];
                } else {
                    $data = [
                        'nama_sertifikasi' => $nama_sertifikasi,
                        'nomor_sertifikasi' => $nomor_sertifikasi,
                        'penanggung_jawab' => $penanggung_jawab,
                        'tanggal_terbit' => $tanggal_terbit,
                        'tanggal_expired' => $tanggal_expired,
                        'kategori' => $kategori,
                        'status_permintaan' => 1,
                        'id_pegawai' => $this->session->userdata('id_pegawai'),
                    ];
                }
            }
            $this->Sertifikasi_model->update_sertifikasi($data, $where);
            echo json_encode(
                [
                    'status' => 'success',
                    'message' => 'File berhasil diupload.'
                ]
            );
        }
    }


    // pengajuan SKRIPSI BSI
    function pengajuan()
    {
        $data['title'] = 'PENGAJUAN';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax');
    }

    function laporan()
    {
        $data['title'] = 'LAPORAN';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/laporan', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax');
    }


    function print_laporan()
    {
        $data['title'] = 'PRINT LAPORAN';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/print', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax');
    }




    public function get_table_pengajuan()
    {
        $resultss = $this->Sertifikasi_model->get_table_pengajuan();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();

            $row[] = ++$no;
            $row[] =  $angga->nama_pegawai;
            $row[] =  $angga->jabatan;
            if ($angga->morelles == 1) {
                $row[] =  $angga->project . '<label class="badge badge-sm badge-warning">Morelles</label>';
            } else {
                $row[] =  $angga->project;
            }
            $row[] =  $angga->subject;
            if ($angga->total_keperluan_rupiah) {
                $row[] =   "Rp " . number_format($angga->total_keperluan_rupiah, 2, ',', '.');
            } else {
                $row[] =  ' <span class="badge badge-danger">Belum Buat DKH</span>';
            }

            if ($angga->status_pengajuan == 1) {
                $row[] =  ' <span class="badge badge-warning">Persetujuan Kasir</span>';
            } else if ($angga->status_pengajuan == 2) {
                $row[] =  ' <span class="badge badge-info">Persetujuan Finance</span>';
            } else if ($angga->status_pengajuan == 3) {
                $row[] =  ' <span class="badge badge-primary">Dalam Proses Pencairan</span>';
            } else if ($angga->status_pengajuan == 4) {
                $row[] =  ' <span class="badge badge-success">Sudah Cair</span>';
            }

            if ($this->session->userdata('hak_akses') == 'staf') {
                if ($angga->status_pengajuan == 1) {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Buat DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pengajuan . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
                } else if ($angga->status_pengajuan == 2) {
                    $row[] = '<badge  class="badge-block badge badge-sm badge-warning disable" >Dalam Prosess </badge>';
                } else if ($angga->status_pengajuan == 3) {
                    $row[] = '<badge  class="badge-block badge badge-sm badge-warning disable" >Dalam Prosess </badge>';
                } else if ($angga->status_pengajuan == 4) {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Add Morelles </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_pengajuan . "','detail_pencairan'" . ')"><i class="fas fa fa-eye"></i> Detail Pencairan</a>';
                } else {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Update DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pengajuan . "','pembatalan'" . ')"><i class="fas fa fa-eye"></i> Detail Pembatalan</a>';
                }
            } else  if ($this->session->userdata('hak_akses') == 'kasir') {
                if ($angga->status_pengajuan == 1) {
                    $row[] = ' <a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-eye"></i> Detail </a><a href="javascript:;"  class="btn-block btn btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_pengajuan . "','approve'" . ')"> Approve </a>
                    <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')">Batal Approve </a>';
                } else if ($angga->status_pengajuan == 2) {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Detail DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')"><i class="fas fa fa-eye"></i> Detail Pengajuan</a>';
                } else if ($angga->status_pengajuan == 3) {
                    $row[] = '<a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-eye"></i> Detail </a>';
                } else if ($angga->status_pengajuan == 4) {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Detail DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_pengajuan . "','detail_pencairan'" . ')"><i class="fas fa fa-eye"></i> Detail Pencairan</a>';
                } else {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Detail DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pengajuan . "','pembatalan'" . ')"><i class="fas fa fa-eye"></i> Detail Pembatalan</a>';
                }
            } else {
                if ($angga->status_pengajuan == 1) {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Detail DKH </a><a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')"><i class="fas fa fa-eye"></i> Detail Pengajuan</a>';
                } else if ($angga->status_pengajuan == 2) {
                    $row[] = '<a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-eye"></i> Detail DKH </a><a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')"><i class="fas fa fa-eye"></i> Detail Pengajuan</a><a href="javascript:;"  class="btn-block btn btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_pengajuan . "','approve'" . ')"> Approve </a>
                    <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')">Batal Approve </a>';
                } else if ($angga->status_pengajuan == 3) {
                    $row[] = '<a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-eye"></i> Detail DKH </a><a href="javascript:;"  class="btn-block btn btn-sm btn-info" onClick="by_id(' . "'" . $angga->id_pengajuan . "','edit'" . ')"><i class="fas fa fa-eye"></i> Detail Pengajuan</a><a href="javascript:;"  class="btn-block btn btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_pengajuan . "','pencairan'" . ')"> Kirim Bukti Pencairan </a>';
                } else if ($angga->status_pengajuan == 4) {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Detail DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-success" onClick="by_id(' . "'" . $angga->id_pengajuan . "','detail_pencairan'" . ')"><i class="fas fa fa-eye"></i> Detail Pencairan</a>';
                } else {
                    $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id(' . "'" . $angga->id_pengajuan . "','dkh'" . ')"><i class="fas fa fa-edit"></i> Detail DKH </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id(' . "'" . $angga->id_pengajuan . "','pembatalan'" . ')"><i class="fas fa fa-eye"></i> Detail Pembatalan</a>';
                }
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_pengajuan(),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_pengajuan(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_pengajuan($id_pengajuan)
    {

        $get_pengajuan = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        $output = [
            "get_pengajuan" => $get_pengajuan,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_pengajuan()
    {
        $id_pegawai = $this->input->post('id_pegawai');
        $project = $this->input->post('project');
        $subject = $this->input->post('subject');
        $costcenter = $this->input->post('costcenter');
        $noadvandce = $this->input->post('noadvandce');

        $data = [
            'id_pegawai' => $id_pegawai,
            'project' => $project,
            'subject' => $subject,
            'costcenter' => $costcenter,
            'noadvandce' => $noadvandce,
            'status_pengajuan' => 1,
            'tgl_pengajuan' => date('Y-m-d H:i:s')
        ];
        $this->Sertifikasi_model->add_pengajuan($data);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }

    public function hapus_pengajuan($id_pengajuan)
    {
        $this->Sertifikasi_model->delete_pengajuan($id_pengajuan);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_pengajuan($id_pengajuan)
    {
        $data['title'] = 'Edit pengajuan';
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/edit', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax', $data);
    }

    function detail_pencairan($id_pengajuan)
    {
        $data['title'] = 'Edit pengajuan';
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/pencairan', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax', $data);
    }
    public function edit_pengajuan_post()
    {
        $project = $this->input->post('project');
        $subject = $this->input->post('subject');
        $costcenter = $this->input->post('costcenter');
        $noadvandce = $this->input->post('noadvandce');

        $where = [
            'id_pengajuan' => $this->input->post('id_pengajuan')
        ];
        $data = [
            'project' => $project,
            'subject' => $subject,
            'costcenter' => $costcenter,
            'noadvandce' => $noadvandce,
            'tgl_pengajuan' => $this->input->post('tgl_pengajuan')
        ];
        $this->Sertifikasi_model->update_pengajuan($data, $where);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }


    public function approve_pengajuan()
    {
        $keterangan_pengajuan = $this->input->post('keterangan_pengajuan');
        $type = $this->input->post('type');
        $where = [
            'id_pengajuan' => $this->input->post('id_pengajuan')
        ];
        if ($type == 'approve') {
            if ($this->session->userdata('hak_akses') == 'kasir') {
                $data = [
                    'keterangan_pengajuan' => 'Kasir : ' . $keterangan_pengajuan,
                    'status_pengajuan' => 2,
                ];
            } else {
                $data = [
                    'keterangan_pengajuan' => 'Finance : ' . $keterangan_pengajuan,
                    'status_pengajuan' => 3,
                ];
            }
        } else {
            if ($this->session->userdata('hak_akses') == 'kasir') {
                $data = [
                    'keterangan_pengajuan' => 'Kasir : ' . $keterangan_pengajuan,
                    'status_pengajuan' => 5,
                ];
            } else {
                $data = [
                    'keterangan_pengajuan' => 'Finance : ' . $keterangan_pengajuan,
                    'status_pengajuan' => 5,
                ];
            }
        }
        $this->Sertifikasi_model->update_pengajuan($data, $where);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }




    // aplikasi beda

    function tambah_aset()
    {
        $this->db->truncate('rfid_log');

        $data['title'] = 'ASET';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/aset/index', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/aset/ajax');
    }

    public function get_row_rfid()
    {

        $get_rfid = $this->Sertifikasi_model->get_row_rfid();
        $output = [
            "rfid" => $get_rfid,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function get_row_rfid_2($rfidku)
    {
        $get_rfid = $this->Sertifikasi_model->get_row_rfid_2($rfidku);
        $output = [
            "rfid" => $get_rfid,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function simpan_aset()
    {

        $rfid = $this->input->post('rfid');
        $latitude = $this->input->post('latitude');
        $longitude = $this->input->post('longitude');
        $nama_aset = $this->input->post('nama_aset');
        $jenis_aset = $this->input->post('jenis_aset');
        $lokasi_gudang = $this->input->post('lokasi_gudang');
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
                    'rfid' => $rfid,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'nama_aset' => $nama_aset,
                    'jenis_aset' => $jenis_aset,
                    'lokasi_gudang' => $lokasi_gudang,
                    'foto_aset' => $file_name
                ];
                $this->Sertifikasi_model->add_aset($data);
                $this->db->truncate('rfid_log');
                redirect('sertifikasi/rekap');
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
            }
        } else {
            redirect('sertifikasi/rekap');
        }
    }

    public function get_table_rfid()
    {
        $resultss = $this->Sertifikasi_model->get_table_rfid();
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            $row[] =  $angga->nama_aset;
            $row[] =  $angga->rfid;
            $row[] =  $angga->latitude;
            $row[] =  $angga->longitude;
            $row[] =  $angga->jenis_aset;
            $row[] = '<a href="javascript:;"  class="btn btn-sm btn-warning" onClick="by_id(' . "'" . $angga->rfid . "','edit'" . ')"><i class="fas fa fa-edit"></i> Detail';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_rfid(),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_rfid(),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }


    function rekap()
    {
        $data['title'] = 'MONITORING ASET';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/aset/rekap', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/aset/ajax');
    }


    function lokasi_aset()
    {
        $this->db->truncate('rfid_log');
        $data['title'] = 'ASET';
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/aset/lokasi', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/aset/ajax_beda');
    }

    function edit_aset($rfidku)
    {
        $data['title'] = 'Edit Pegawai';
        $data['row_rfid'] = $this->Sertifikasi_model->get_row_rfid_2($rfidku);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/aset/edit_aset', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/aset/ajax', $data);
    }




    function dkh_pengajuan($id_pengajuan)
    {
        $data['title'] = 'DKH PENGAJUAN';
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/dkh', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax_dkh', $data);
    }

    function print_dkh($id_pengajuan)
    {
        $data['title'] = 'DKH PENGAJUAN';
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        $data['result_dkh'] = $this->Sertifikasi_model->result_dkh($id_pengajuan);
        $this->load->view('sertifikasi/pengajuan/print_dkh', $data);
    }

    // dkh
    public function get_table_dkh()
    {
        $id_pengajuan = $this->input->post('id_pengajuan');
        $resultss = $this->Sertifikasi_model->get_table_dkh($id_pengajuan);
        $total_dkh =  $this->Sertifikasi_model->count_total_dkh($id_pengajuan);
        $where = [
            'id_pengajuan' => $this->input->post('id_pengajuan')
        ];
        $data2 = [
            'total_keperluan_rupiah' => $total_dkh['total'],
        ];
        $this->Sertifikasi_model->update_pengajuan($data2, $where);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            if ($angga->status_kelebihan == 1) {
                $row[] =  $angga->uraian . ' <label class="badge badge-warning">Morelles</label>';
            } else {
                $row[] =  $angga->uraian;
            }
            $row[] =  $angga->qty;
            $row[] =  $angga->satuan;
            $row[] =  "Rp " . number_format($angga->harga_satuan, 2, ',', '.');
            $row[] =  "Rp " . number_format($angga->total, 2, ',', '.');
            if ($this->session->userdata('hak_akses') == 'staf') {
                $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id_dkh(' . "'" . $angga->id_dkh . "','ahs'" . ')"><i class="fas fa fa-edit"></i> Buat AHS </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-warning" onClick="by_id_dkh(' . "'" . $angga->id_dkh . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id_dkh(' . "'" . $angga->id_dkh . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            } else  if ($this->session->userdata('hak_akses') == 'kasir') {
                $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id_dkh(' . "'" . $angga->id_dkh . "','ahs'" . ')"><i class="fas fa fa-edit"></i> Detail AHS </a>';
            } else {
                $row[] = '<a href="javascript:;"  class="btn btn-sm btn-info btn-block" onClick="by_id_dkh(' . "'" . $angga->id_dkh . "','ahs'" . ')"><i class="fas fa fa-edit"></i> Detail AHS </a>';
            }

            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_dkh($id_pengajuan),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_dkh($id_pengajuan),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_dkh($id_dkh)
    {

        $get_dkh = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $output = [
            "get_dkh" => $get_dkh,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_dkh()
    {
        $id_pengajuan = $this->input->post('id_pengajuan');
        $uraian = $this->input->post('uraian');
        $qty = $this->input->post('qty');
        $satuan = $this->input->post('satuan');
        $harga_satuan = $this->input->post('harga_satuan');
        $row_pengajuan = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        if ($row_pengajuan['status_pengajuan'] == 4) {
            $data = [
                'id_pengajuan' => $id_pengajuan,
                'uraian' => $uraian,
                'qty' => $qty,
                'satuan' => $satuan,
                'harga_satuan' => $harga_satuan,
                'status_kelebihan' => 1,
                'total' => $harga_satuan * $qty,
            ];
        } else {
            $data = [
                'id_pengajuan' => $id_pengajuan,
                'uraian' => $uraian,
                'qty' => $qty,
                'satuan' => $satuan,
                'harga_satuan' => $harga_satuan,
                'total' => $harga_satuan * $qty,
            ];
        }
        $this->Sertifikasi_model->add_dkh($data);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }

    public function hapus_dkh($id_dkh)
    {
        $this->Sertifikasi_model->delete_dkh($id_dkh);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_dkh($id_dkh)
    {
        $data['title'] = 'EDIT DKH';
        $data['row_dkh'] = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/edit_dkh', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax_dkh', $data);
    }
    public function edit_dkh_post()
    {
        $where = [
            'id_dkh' => $this->input->post('id_dkh')
        ];
        $uraian = $this->input->post('uraian');
        $qty = $this->input->post('qty');
        $satuan = $this->input->post('satuan');
        $harga_satuan = $this->input->post('harga_satuan');
        $data = [
            'uraian' => $uraian,
            'qty' => $qty,
            'satuan' => $satuan,
            'harga_satuan' => $harga_satuan,
            'total' => $harga_satuan * $qty,
        ];
        $this->Sertifikasi_model->update_dkh($data, $where);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }


    function ahs_dkh($id_dkh)
    {
        $data['title'] = 'AHS DKH';
        $data['row_dkh'] = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $data['row_ahs'] = $this->Sertifikasi_model->by_id_ahs($id_dkh);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/edit_ahs', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax_ahs', $data);
    }

    function print_ahs($id_dkh)
    {
        $data['title'] = 'AHS PRINT';
        $data['row_dkh'] = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_dkh($id_dkh);
        $data['result_ahs'] = $this->Sertifikasi_model->result_ahs($id_dkh);
        $this->load->view('sertifikasi/pengajuan/print_ahs', $data);
    }


    // ahs
    public function get_table_ahs()
    {
        $id_dkh = $this->input->post('id_dkh');
        $resultss = $this->Sertifikasi_model->get_table_ahs($id_dkh);
        $data = [];
        $no = $_POST['start'];
        foreach ($resultss as $angga) {
            $row = array();
            $row[] = ++$no;
            if ($angga->status_kelebihan_ahs == 1) {
                $row[] =  $angga->uraian . ' <label class="badge badge-warning">Morelles</label>';
            } else {
                $row[] =  $angga->uraian;
            }
            $row[] =  $angga->type;
            $row[] =  $angga->tanggal_ahs;
            $row[] =  "Rp " . number_format($angga->total_ahs, 2, ',', '.');
            $row[] = '<a href="javascript:;"  class="btn-block btn btn-sm btn-warning" onClick="by_id_ahs(' . "'" . $angga->id_ahs . "','edit'" . ')"><i class="fas fa fa-edit"></i> Edit </a> <a href="javascript:;"  class="btn-block btn btn-sm btn-danger" onClick="by_id_ahs(' . "'" . $angga->id_ahs . "','hapus'" . ')"><i class="fas fa fa-trash"></i> Hapus </a>';
            $data[] = $row;
        }
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Sertifikasi_model->count_all_data_ahs($id_dkh),
            "recordsFiltered" => $this->Sertifikasi_model->count_filtered_data_ahs($id_dkh),
            "data" => $data
        );
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function by_id_ahs($id_ahs)
    {

        $get_ahs = $this->Sertifikasi_model->by_id_ahs($id_ahs);
        $output = [
            "get_ahs" => $get_ahs,

        ];
        $this->output->set_content_type('application/json')->set_output(json_encode($output));
    }

    public function tambah_ahs()
    {
        $id_dkh = $this->input->post('id_dkh');
        $id_pengajuan = $this->input->post('id_pengajuan');
        $uraian = $this->input->post('uraian');
        $type = $this->input->post('type');
        $tanggal_ahs = $this->input->post('tanggal_ahs');
        $total_ahs = $this->input->post('total_ahs');

        $row_pengajuan = $this->Sertifikasi_model->by_id_pengajuan($id_pengajuan);
        if ($row_pengajuan['status_pengajuan'] == 4) {
            $where = [
                'id_pengajuan' => $id_pengajuan
            ];
            $data = [
                'morelles' => 1,
                'status_pengajuan' => 1,
            ];
            $this->Sertifikasi_model->update_pengajuan($data, $where);
            $data = [
                'id_dkh' => $id_dkh,
                'id_pengajuan' => $id_pengajuan,
                'uraian' => $uraian,
                'type' => $type,
                'status_kelebihan_ahs' => 1,
                'tanggal_ahs' => $tanggal_ahs,
                'total_ahs' => $total_ahs,
            ];
        } else {
            $data = [
                'id_dkh' => $id_dkh,
                'id_pengajuan' => $id_pengajuan,
                'uraian' => $uraian,
                'type' => $type,
                'tanggal_ahs' => $tanggal_ahs,
                'total_ahs' => $total_ahs,
            ];
        }
        $this->Sertifikasi_model->add_ahs($data);

        $total_ahs =  $this->Sertifikasi_model->count_total_ahs($id_dkh);
        $where = [
            'id_dkh' => $this->input->post('id_dkh')
        ];
        $data2 = [
            'total' => $total_ahs['total_ahs'],
        ];
        $this->Sertifikasi_model->update_dkh($data2, $where);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }

    public function hapus_ahs($id_ahs)
    {
        $this->Sertifikasi_model->delete_ahs($id_ahs);
        $this->output->set_content_type('application/json')->set_output(json_encode('success'));
    }

    function edit_ahs($id_ahs)
    {
        $data['title'] = 'EDIT AHS';
        $data['row_ahs'] = $this->Sertifikasi_model->by_id_ahs($id_ahs);
        $ahs = $this->Sertifikasi_model->by_id_ahs($id_ahs);
        $data['row_dkh'] = $this->Sertifikasi_model->by_id_dkh($ahs['id_dkh']);
        $data['row_pengajuan'] = $this->Sertifikasi_model->by_id_ahs($ahs['id_pengajuan']);
        $this->load->view('template_sertifikasi/header', $data);
        $this->load->view('template_sertifikasi/navbar');
        $this->load->view('template_sertifikasi/sidebar');
        $this->load->view('sertifikasi/pengajuan/edit_ahs_detail', $data);
        $this->load->view('template_sertifikasi/footer');
        $this->load->view('sertifikasi/pengajuan/ajax_ahs', $data);
    }
    public function edit_ahs_post()
    {
        $where = [
            'id_ahs' => $this->input->post('id_ahs')
        ];
        $id_dkh = $this->input->post('id_dkh');
        $id_pengajuan = $this->input->post('id_pengajuan');
        $uraian = $this->input->post('uraian');
        $type = $this->input->post('type');
        $tanggal_ahs = $this->input->post('tanggal_ahs');
        $total_ahs = $this->input->post('total_ahs');

        $data = [
            'id_dkh' => $id_dkh,
            'id_pengajuan' => $id_pengajuan,
            'uraian' => $uraian,
            'type' => $type,
            'tanggal_ahs' => $tanggal_ahs,
            'total_ahs' => $total_ahs,
        ];
        $this->Sertifikasi_model->update_ahs($data, $where);
        $total_ahs =  $this->Sertifikasi_model->count_total_ahs($id_dkh);
        $where = [
            'id_dkh' => $this->input->post('id_dkh')
        ];
        $data2 = [
            'total' => $total_ahs['total_ahs'],
        ];
        $this->Sertifikasi_model->update_dkh($data2, $where);
        echo json_encode(
            [
                'status' => 'success',
                'message' => 'File berhasil diupload.'
            ]
        );
    }

    public function pencairan()
    {
        $id_pengajuan = $this->input->post('id_pengajuan');
        $keterangan_pengajuan_pencairan = $this->input->post('keterangan_pengajuan_pencairan');
        if (!empty($_FILES['file_pencairan']['name'])) {
            $config['upload_path'] = './foto_iklan/';
            $config['allowed_types'] = 'png|jpeg|jpg';
            $config['max_size']      = 50000;
            $config['file_name']     = time() . '_' . $_FILES['file_pencairan']['name'];

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('file_pencairan')) {
                $uploadData = $this->upload->data();
                $file_name = $uploadData['file_name'];
                $where = [
                    'id_pengajuan' => $id_pengajuan
                ];
                $data = [
                    'keterangan_pengajuan_pencairan' => $keterangan_pengajuan_pencairan,
                    'status_pengajuan' => 4,
                    'file_pencairan' => $file_name
                ];
                $this->Sertifikasi_model->update_pengajuan($data, $where);
                redirect('sertifikasi/pengajuan');
            } else {
                echo json_encode(['status' => 'error', 'message' => $this->upload->display_errors()]);
            }
        } else {
            redirect('sertifikasi/pengajuan');
        }
    }
}
