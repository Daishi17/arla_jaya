<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set("Asia/Jakarta");

class Role_login
{
	protected $ci;

	public function __construct()
	{
		$this->ci = &get_instance();
		$this->ci->load->model('Auth_model');
		$this->ci->load->model('Paket/Paket_model');
		$this->ci->load->helper('string');
	}

	public function login($username, $password)
	{
		$cek = $this->ci->Auth_model->login($username);
		if ($cek) {
			if ($cek && password_verify($password, $cek->password)) {
				$username = $cek->username;
				$role = $cek->role;
				$nama_pegawai = $cek->nama_pegawai;
				$id_pegawai = $cek->id_pegawai;
				$foto = $cek->foto;
				$jabatan = $cek->jabatan;
				$divisi = $cek->divisi;
				$hak_akses = $cek->hak_akses;
				$alamat = $cek->alamat;
				$this->ci->session->set_userdata('username', $username);
				$this->ci->session->set_userdata('nama_pegawai', $nama_pegawai);
				$this->ci->session->set_userdata('id_pegawai', $id_pegawai);
				$this->ci->session->set_userdata('role', $role);
				$this->ci->session->set_userdata('foto', $foto);
				$this->ci->session->set_userdata('jabatan', $jabatan);
				$this->ci->session->set_userdata('divisi', $divisi);
				$this->ci->session->set_userdata('hak_akses', $hak_akses);
				$this->ci->session->set_userdata('alamat', $alamat);
				if ($this->ci->session->userdata('role')) {
					// redirect('wla/wla_master/dashboard');
					redirect('arla/layanan_kami');
				} else {
					$this->ci->session->unset_userdata('username');
					$this->ci->session->unset_userdata('nama_pegawai');
					$this->ci->session->unset_userdata('id_pegawai');
					$this->ci->session->unset_userdata('role');
					$this->ci->session->unset_userdata('hak_akses');
					$this->ci->session->unset_userdata('alamat');
					$this->ci->session->set_flashdata('tidak_bisa', 'Anda Tidak Diperkenankan untuk login di aplikasi ini');
					redirect('auth');
				}
			} else {
				$this->ci->session->set_flashdata('salah', 'Username Atau Password Salah');
				redirect('auth');
			}
		} else {
			$this->ci->session->set_flashdata('salah', 'Username Tidak Terdaftar');
			redirect('auth');
		}
	}
	public function cek_login()
	{
		if ($this->ci->session->userdata('username') == "") {
			$this->ci->session->set_flashdata('pesan', 'Anda Belom Login !!!');
			redirect('auth');
		}
	}
	public function logout()
	{
		$this->ci->session->unset_userdata('username');
		$this->ci->session->unset_userdata('foto');
		$this->ci->session->unset_userdata('jabatan');
		$this->ci->session->unset_userdata('divisi');
		$this->ci->session->unset_userdata('id_pegawai');
		$this->ci->session->unset_userdata('role');
		$this->ci->session->unset_userdata('hak_akses');
		$this->ci->session->unset_userdata('alamat');
		$this->ci->session->set_flashdata('berhasil', 'Anda Berhasil Logout');
		redirect('auth');
	}
}
