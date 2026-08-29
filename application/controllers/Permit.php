<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permit extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $this->load->model('Permit_model');
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $data['title'] = 'Pengajuan Surat SISKA';
        $role_id = $this->session->userdata('role_id');
        $employee_id = $this->session->userdata('employee_id');

        if ($role_id == 3) {
            // Karyawan
            $data['permits'] = $this->Permit_model->get_permits_by_employee_id($employee_id);
        } else {
            // Admin, Pengelola, Security
            $data['permits'] = $this->Permit_model->get_all_permits();
        }

        // Load departments for filtering if needed
        $data['departments'] = $this->User_model->get_all_departments();

        $this->load->view('layout/header', $data);
        $this->load->view('permit/index', $data);
        $this->load->view('layout/footer');
    }

    public function create_stay_permit() {
        $role_id = $this->session->userdata('role_id');
        if ($role_id != 3) {
            show_error('Hanya Karyawan yang dapat mengajukan surat inap!', 403, 'Akses Ditolak');
        }

        $this->form_validation->set_rules('holiday_info', 'Hari Libur', 'required|trim');
        $this->form_validation->set_rules('stay_duration', 'Durasi Menginap', 'required|integer');
        $this->form_validation->set_rules('start_date', 'Tanggal Mulai', 'required');
        $this->form_validation->set_rules('end_date', 'Tanggal Selesai', 'required');
        $this->form_validation->set_rules('stay_address', 'Alamat Selama Menginap', 'required|trim');
        $this->form_validation->set_rules('destination_area', 'Daerah Tujuan', 'required|trim');
        $this->form_validation->set_rules('leave_reason', 'Alasan Meninggalkan Mess', 'required|trim');
        $this->form_validation->set_rules('parent_name', 'Nama Orang Tua/Wali yang dituju', 'required|trim');
        $this->form_validation->set_rules('parent_relation', 'Hubungan dengan Karyawan', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Formulir Permohonan Menginap';
            $data['user'] = $this->User_model->get_user_by_id($this->session->userdata('user_id'));
            
            $this->load->view('layout/header', $data);
            $this->load->view('permit/create_stay', $data);
            $this->load->view('layout/footer');
        } else {
            $employee_id = $this->session->userdata('employee_id');
            $data_insert = array(
                'employee_id' => $employee_id,
                'holiday_info' => $this->input->post('holiday_info'),
                'stay_duration' => $this->input->post('stay_duration'),
                'start_date' => $this->input->post('start_date'),
                'end_date' => $this->input->post('end_date'),
                'stay_address' => $this->input->post('stay_address'),
                'destination_area' => $this->input->post('destination_area'),
                'leave_reason' => $this->input->post('leave_reason'),
                'parent_name' => $this->input->post('parent_name'),
                'parent_relation' => $this->input->post('parent_relation'),
                'is_verification' => 0,
                'is_approval' => 0,
                'is_present' => 0
            );

            if ($this->Permit_model->create_permit($data_insert)) {
                $this->session->set_flashdata('success', 'Permohonan menginap (Surat Inap & Surat Jalan) berhasil diajukan! Menunggu verifikasi Pengelola Mess.');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengajukan permohonan!');
            }
            redirect('permit');
        }
    }

    public function verify($id) {
        $role_id = $this->session->userdata('role_id');
        if ($role_id != 1 && $role_id != 2) {
            echo json_encode(array('status' => 'error', 'message' => 'Hanya Pengelola Mess atau Admin yang dapat memverifikasi!'));
            return;
        }

        $data_update = array(
            'is_verification' => 1
        );

        if ($this->Permit_model->update_permit($id, $data_update)) {
            echo json_encode(array('status' => 'success', 'message' => 'Surat Inap berhasil diverifikasi! Surat Jalan otomatis diterbitkan.'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Gagal memverifikasi data.'));
        }
    }

    public function approve($id) {
        $role_id = $this->session->userdata('role_id');
        if ($role_id != 1) { // Only Admin Personalia
            echo json_encode(array('status' => 'error', 'message' => 'Hanya Admin (Personalia) yang dapat menyetujui (approve) Surat Jalan!'));
            return;
        }

        $data_update = array(
            'is_approval' => 1
        );

        if ($this->Permit_model->update_permit($id, $data_update)) {
            echo json_encode(array('status' => 'success', 'message' => 'Surat Jalan berhasil disetujui (Approved) & Tanda Tangan Personalia ditempel otomatis!'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Gagal menyetujui surat jalan.'));
        }
    }

    public function save_parent_signature($id) {
        // Draw parent signature pad decoder
        $raw_image = $this->input->post('signature_data');
        if (empty($raw_image)) {
            echo json_encode(array('status' => 'error', 'message' => 'Data tanda tangan kosong!'));
            return;
        }

        // Decode Base64 PNG
        $raw_image = str_replace('data:image/png;base64,', '', $raw_image);
        $raw_image = str_replace(' ', '+', $raw_image);
        $decoded_data = base64_decode($raw_image);

        // Save folder
        $sig_dir = 'c:/xampp/htdocs/SISKA/assets/img/signatures';
        if (!is_dir($sig_dir)) {
            mkdir($sig_dir, 0777, true);
        }

        $filename = 'sig_parent_' . $id . '_' . time() . '.png';
        $filepath = 'assets/img/signatures/' . $filename;

        if (file_put_contents($sig_dir . '/' . $filename, $decoded_data)) {
            $data_update = array(
                'path_sign_parent' => $filepath
            );
            $this->Permit_model->update_permit($id, $data_update);
            echo json_encode(array('status' => 'success', 'message' => 'Tanda tangan orang tua/wali berhasil disimpan & ditempel otomatis!'));
        } else {
            echo json_encode(array('status' => 'error', 'message' => 'Gagal menyimpan tanda tangan ke server.'));
        }
    }

    public function confirm_presence($id) {
        // Radius Geolocator Matcher
        $lat = $this->input->post('latitude');
        $lng = $this->input->post('longitude');

        if (empty($lat) || empty($lng)) {
            echo json_encode(array('status' => 'error', 'message' => 'Data koordinat lokasi tidak terbaca!'));
            return;
        }

        // Corporate center coordinates (PT Indo-Rama Synthetics Tbk, Campaka, Purwakarta)
        $corp_lat = -6.499969;
        $corp_lng = 107.503025;
        $allowed_radius_m = 1000; // 1 km

        // Haversine formula
        $earth_radius = 6371000; // in meters
        $dLat = deg2rad($lat - $corp_lat);
        $dLng = deg2rad($lng - $corp_lng);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($corp_lat)) * cos(deg2rad($lat)) *
             sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earth_radius * $c;

        if ($distance > $allowed_radius_m) {
            echo json_encode(array(
                'status' => 'error', 
                'message' => 'Konfirmasi ditolak! Anda berada di luar radius perusahaan (Jarak Anda: ' . round($distance) . ' meter dari PT. Indo-Rama Synthetics Tbk).'
            ));
        } else {
            $data_update = array(
                'is_present' => 1,
                'actual_return_time' => date('Y-m-d H:i:s')
            );
            $this->Permit_model->update_permit($id, $data_update);
            echo json_encode(array(
                'status' => 'success',
                'message' => 'Konfirmasi kehadiran berhasil disetujui! Status kedatangan Anda diperbarui ke database.'
            ));
        }
    }

    public function print_stay_permit($id) {
        $data['permit'] = $this->Permit_model->get_permit_by_id($id);
        if (!$data['permit']) {
            show_404();
        }
        $this->load->view('permit/print_stay', $data);
    }

    public function print_exit_permit($id) {
        $data['permit'] = $this->Permit_model->get_permit_by_id($id);
        if (!$data['permit']) {
            show_404();
        }
        $this->load->view('permit/print_exit', $data);
    }

    public function view_valid_pass($id) {
        $data['title'] = 'Gate Pass - Perizinan Sah';
        $data['permit'] = $this->Permit_model->get_permit_by_id($id);
        if (!$data['permit']) {
            show_404();
        }
        
        // Ensure both verification and approval are complete
        if ($data['permit']->is_verification != 1 || $data['permit']->is_approval != 1) {
            show_error('Perizinan belum sah! Menunggu verifikasi Pengelola Mess dan persetujuan Personalia.', 403, 'Akses Ditolak');
        }
        
        $this->load->view('permit/view_valid_pass', $data);
    }
}
