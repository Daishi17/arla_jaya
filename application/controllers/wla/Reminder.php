<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reminder extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database(); // pastikan database autoload atau load manual
    }

    public function kirim_wa()
    {
        $hari_ini = date('Y-m-d');

        $this->db->select('*');
        $this->db->from('tbl_sertifikasi');
        $this->db->join('tbl_pegawai', 'tbl_pegawai.id_pegawai = tbl_sertifikasi.id_pegawai', 'left');
        $this->db->where('tanggal_expired', $hari_ini);
        $query = $this->db->get();

        $data = $query->result();

        foreach ($data as $d) {
            $nomor_wa = $this->_format_nomor_wa($d->telepone);
            $pesan = "Halo *{$d->nama_pegawai}*, sertifikat *{$d->nama_sertifikasi}* dengan nomor *{$d->nomor_sertifikasi}* telah *expired* pada tanggal *{$d->tanggal_expired}*. Mohon segera diperbarui.";
            $this->_kirim_wa_fonnte($nomor_wa, $pesan);
        }

        file_put_contents(FCPATH . 'cron_log.txt', date('Y-m-d H:i:s') . " | Reminder WA sertifikasi dijalankan\n", FILE_APPEND);
        echo "Reminder WA untuk sertifikasi dikirim.";
    }

    private function _format_nomor_wa($nomor)
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        if (substr($nomor, 0, 1) == '0') {
            $nomor = '62' . substr($nomor, 1);
        }
        return $nomor;
    }

    private function _kirim_wa_fonnte($target, $pesan)
    {
        $token = 'DLa2NhH3jBxrLMaJsX4F';

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => array(
                'target' => $target,
                'message' => $pesan,
                'delay' => '2',
            ),
            CURLOPT_HTTPHEADER => array(
                "Authorization: $token"
            ),
        ));

        $response = curl_exec($curl);
        curl_close($curl);

        file_put_contents(FCPATH . 'wa_log.txt', date('Y-m-d H:i:s') . " | $target => $response\n", FILE_APPEND);
    }
}
