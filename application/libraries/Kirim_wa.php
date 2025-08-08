<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set("Asia/Jakarta");

class Kirim_wa
{
    protected $ci;

    public function __construct()
    {
        $this->ci = &get_instance();
        $this->ci->load->model('Auth_model');
        $this->ci->load->model('Global/Global_model');
        $this->ci->load->model('Sertifikasi/Sertifikasi_model');
        $this->ci->load->helper('string');
    }
    public function kirim_wa_user($id_sertifikasi)
    {
        $get_sertifikasi =  $this->ci->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $token = 'DLa2NhH3jBxrLMaJsX4F';
        // nomor_admin
        $target = '08978201075';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => '
NOTIFIKASI JMTM SERTIFIKASI !!
Ada Permintaan Approve Dokumen Sertifikasi

Nama Pegawai : ' . $get_sertifikasi['nama_pegawai'] . '
Jabatan : ' . $get_sertifikasi['jabatan'] . ' - ' . $get_sertifikasi['divisi'] . '
Nama Sertifikasi : ' . $get_sertifikasi['nama_sertifikasi'] . '
Nomor Sertifikasi : ' . $get_sertifikasi['nomor_sertifikasi'] . '
Tanggal Expired : ' . $get_sertifikasi['tanggal_expired'] . '

Cek Di http://localhost/wla_jmtm/sertifikasi/detail_sertifikasi/' . $get_sertifikasi['id_sertifikasi'] . '',
                'delay' => '2',
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
    }


    public function kirim_wa_user_perubahan_dokumen($id_sertifikasi)
    {
        $get_sertifikasi =  $this->ci->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $token = 'DLa2NhH3jBxrLMaJsX4F';
        // nomor_admin
        $target = '08978201075';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => '
NOTIFIKASI JMTM SERTIFIKASI !!
Ada Permintaan Approval Perubahan Dokumen Sertifikasi 

Keterangan Perubahan : ' . $get_sertifikasi['keterangan_perubahan'] . '

Nama Pegawai : ' . $get_sertifikasi['nama_pegawai'] . '
Jabatan : ' . $get_sertifikasi['jabatan'] . ' - ' . $get_sertifikasi['divisi'] . '
Nama Sertifikasi : ' . $get_sertifikasi['nama_sertifikasi'] . '
Nomor Sertifikasi : ' . $get_sertifikasi['nomor_sertifikasi'] . '
Tanggal Expired : ' . $get_sertifikasi['tanggal_expired'] . '

Cek Di http://localhost/wla_jmtm/sertifikasi/detail_sertifikasi/' . $get_sertifikasi['id_sertifikasi'] . '',
                'delay' => '2',
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
    }


    public function kirim_wa_user_approve_awal_dokumen($id_sertifikasi)
    {
        $get_sertifikasi =  $this->ci->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $token = 'DLa2NhH3jBxrLMaJsX4F';
        // nomor_admin
        $target = $get_sertifikasi['telepone'];

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => '
NOTIFIKASI JMTM SERTIFIKASI !!
Dokumen Anda Telah Di Approve

Dengan Keterangan Detail Sebagai Berikut :

Nama Pegawai : ' . $get_sertifikasi['nama_pegawai'] . '
Jabatan : ' . $get_sertifikasi['jabatan'] . ' - ' . $get_sertifikasi['divisi'] . '
Nama Sertifikasi : ' . $get_sertifikasi['nama_sertifikasi'] . '
Nomor Sertifikasi : ' . $get_sertifikasi['nomor_sertifikasi'] . '
Tanggal Expired : ' . $get_sertifikasi['tanggal_expired'] . '

Cek Di http://localhost/wla_jmtm/sertifikasi/detail_sertifikasi/' . $get_sertifikasi['id_sertifikasi'] . '',
                'delay' => '2',
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
    }

    public function kirim_wa_user_approve_status_permintaan_dokumen($id_sertifikasi)
    {
        $get_sertifikasi =  $this->ci->Sertifikasi_model->by_id_sertifikasi($id_sertifikasi);
        $token = 'DLa2NhH3jBxrLMaJsX4F';
        // nomor_admin
        $target = $get_sertifikasi['telepone'];

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => '
NOTIFIKASI JMTM SERTIFIKASI !!
Dokumen Anda Telah Di Approve

Dengan Keterangan Perubahan : ' . $get_sertifikasi['keterangan_perubahan'] . '

Nama Pegawai : ' . $get_sertifikasi['nama_pegawai'] . '
Jabatan : ' . $get_sertifikasi['jabatan'] . ' - ' . $get_sertifikasi['divisi'] . '
Nama Sertifikasi : ' . $get_sertifikasi['nama_sertifikasi'] . '
Nomor Sertifikasi : ' . $get_sertifikasi['nomor_sertifikasi'] . '
Tanggal Expired : ' . $get_sertifikasi['tanggal_expired'] . '

Anda Dapat Melakukan Perubahan Apapun Sekarang Di Sertifikasi ini.

Cek Di http://localhost/wla_jmtm/sertifikasi/detail_sertifikasi/' . $get_sertifikasi['id_sertifikasi'] . '',
                'delay' => '2',
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);
    }
}
