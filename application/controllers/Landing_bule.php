<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Landing_bule extends CI_Controller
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
    function index()
    {
        $data['title'] = 'Landing';

        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['product'] = $this->Global_model->get_product();
        $this->load->view('landing_bule/index', $data);
    }

    function about()
    {
        $data['title'] = 'About';

        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['product'] = $this->Global_model->get_product();
        $this->load->view('bule/about', $data);
    }


    function contact()
    {
        $data['title'] = 'About';

        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['client'] = $this->Global_model->get_client();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['product'] = $this->Global_model->get_product();
        $this->load->view('bule/contact', $data);
    }

    
    function news_detail($id_news)
    {
        $data['title'] = 'news_detail';
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['komentar_news'] = $this->Global_model->get_komentar_news($id_news);
        $data['news_detail'] = $this->Global_model->by_id_news($id_news);
        $data['client'] = $this->Global_model->get_client();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['product'] = $this->Global_model->get_product();
        $this->load->view('bule/news_detail', $data);
    }

    function product_detail($id_product)
    {
        $data['title'] = 'news_detail';
        // musang
        $data['news'] = $this->Global_model->get_news();
        $data['komentar_news'] = $this->Global_model->get_komentar_product($id_product);
        $data['product_detail'] = $this->Global_model->by_id_product($id_product);
        $data['client'] = $this->Global_model->get_client();
        $data['banner_hero'] = $this->Global_model->get_banner_hero();
        $data['banner'] = $this->Global_model->get_banner();
        $data['banner_detail'] = $this->Global_model->get_banner_detail();
        $data['product'] = $this->Global_model->get_product();
        $this->load->view('bule/product_detail', $data);
    }
}
