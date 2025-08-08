<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Landing_musang extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Home_model');
        $this->load->model('About_model');
        $this->load->model('Service_model');
        $this->load->model('Slider_model');
        $this->load->model('Riview_model');
        $this->load->model('Contact_model');
        $this->load->model('Product_model');
        $this->load->model('Global/Global_model');
    }
    public function index()
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $this->load->view('landing/index', $data);
    }

    public function detail_product($id_product)
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['product_detail'] = $this->Global_model->by_id_product($id_product);
        $data['component'] = $this->Global_model->result_product_component($id_product);
        $data['product_image_fungsionalitas'] = $this->Global_model->result_product_image_fungsionalitas($id_product);
        $data['komentar'] = $this->Global_model->get_all_komentar();
        $this->load->view('landing/detail_product2', $data);
    }

    public function product()
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product();
        $data['master_kategori'] = $this->Global_model->get_master_kategori();
        $this->load->view('landing/product2', $data);
    }


    public function product_filter($id_product_kategori)
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product_kategori($id_product_kategori);
        $data['master_kategori'] = $this->Global_model->get_master_kategori();
        $this->load->view('landing/product2', $data);
    }

    public function about()
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product();
        $this->load->view('landing/about', $data);
    }


    public function detail_our_product($id_our_product)
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['komentar'] = $this->Global_model->get_all_komentar();
        $data['our_product'] = $this->Global_model->get_our_product();
        $data['our_product_detail'] = $this->Global_model->by_id_our_product($id_our_product);
        $this->load->view('landing/product_detail2', $data);
    }


    public function contact()
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product();
        $this->load->view('landing/contact', $data);
    }

    public function news()
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product();
        $data['komentar'] = $this->Global_model->get_all_komentar();
        $this->load->view('landing/news', $data);
    }


    public function services()
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product();
        $data['komentar'] = $this->Global_model->get_all_komentar();
        $this->load->view('landing/services', $data);
    }


    public function news_detail($id_news)
    {

        $data['homes'] = $this->Home_model->get_homes();
        $data['homex'] = $this->Home_model->get_text_homes();
        $data['about'] = $this->About_model->get_abouts();
        $data['text'] = $this->About_model->get_abouts_text();
        $data['service'] = $this->Service_model->get_services();
        $data['product'] = $this->Product_model->get_products();
        $data['slider'] = $this->Slider_model->get_sliders();
        $data['riview'] = $this->Riview_model->get_riviews();
        $data['contact'] = $this->Contact_model->get_contacts();
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['product'] = $this->Global_model->get_product();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['our_product'] = $this->Global_model->get_our_product();
        $data['komentar'] = $this->Global_model->get_all_komentar();
        $data['news_detail'] = $this->Global_model->get_row_news($id_news);
        $data['news_komentar'] = $this->Global_model->get_all_news_komentar($id_news);
        $data['total_komentar'] = $this->Global_model->get_count_komentar_news($id_news);
        $this->load->view('landing/news_detail', $data);
    }



    
}
