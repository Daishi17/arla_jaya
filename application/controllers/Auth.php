<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('url', 'form'));
		$this->load->model('Paket/Paket_model');
		$this->load->model('Auth_model');
		$this->load->library(array('form_validation', 'recaptcha'));
	}

	public function index()
	{
		$this->form_validation->set_rules('username', 'Username', 'required|trim');
		$this->form_validation->set_rules('password', 'Password', 'required|trim');
		$recaptcha = $this->input->post('g-recaptcha-response');
		if (!empty($recaptcha)) {
			$response = $this->recaptcha->verifyResponse($recaptcha);
			if (isset($response['success']) and $response['success'] === true) {
				if ($this->form_validation->run() == false) {
					$data['title'] = 'LOGIN';
					$this->load->view('auth/v_login', $data);
					$this->load->view('auth/ajax', $data);
					$this->session->set_flashdata('salah', 'Username Atau Password Salah');
					redirect('auth');
				} else {
					$username = $this->input->post('username');
					$password = $this->input->post('password');
					// $qrcode = random_string('numeric', 4);
					$this->role_login->login($username, $password);
				}
			}
		}
		$data['widget'] = $this->recaptcha->getWidget();
		$data['script'] = $this->recaptcha->getScriptTag();
		$this->load->view('auth/v_login', $data);
	}

	public function logout()
	{
		$this->role_login->logout();
	}

	public function registrasi()
	{
		// Validasi input
		$this->form_validation->set_rules('nama_pegawai', 'Nama Lengkap', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[tbl_pegawai.email]');
		if ($this->form_validation->run() == FALSE) {
			$this->session->set_flashdata('error', validation_errors());
			redirect('auth'); // sesuaikan dengan route halaman login
		} else {

			// Data valid, simpan ke database
			$data = [
				'nama_pegawai' => htmlspecialchars($this->input->post('nama_pegawai', true)),
				'email'        => htmlspecialchars($this->input->post('email', true)),
				'telepone'   => htmlspecialchars($this->input->post('telepone', true)),
				'username'     => htmlspecialchars($this->input->post('username', true)),
				'role' => 2,
				'hak_akses' => 'admin',
				'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
			];
			$this->Auth_model->add_pegawai($data);
			$this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
			redirect('auth'); // arahkan ke halaman login setelah daftar
		}
	}
}
