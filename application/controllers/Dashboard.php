<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Permit_model');
        $this->load->model('User_model');
    }

    public function index() {
        $data['title'] = 'Dashboard SISKA';
        $data['permits_this_month'] = $this->Permit_model->count_permits_this_month();
        $data['approved_permits'] = $this->Permit_model->count_approved_permits();
        
        $this->load->view('layout/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('layout/footer');
    }

    public function get_charts_data() {
        // AJAX endpoint for chart data
        $mudik_data = $this->Permit_model->get_mudik_stats_per_month();

        echo json_encode(array(
            'status' => 'success',
            'mudik' => $mudik_data
        ));
    }
}
