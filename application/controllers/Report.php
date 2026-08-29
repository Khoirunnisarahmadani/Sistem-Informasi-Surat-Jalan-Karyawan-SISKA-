<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $role_id = $this->session->userdata('role_id');
        if ($role_id == 3) { // Karyawan cannot view reports
            show_error('Akses Ditolak! Karyawan tidak diizinkan mengakses laporan.', 403, 'Akses Ditolak');
        }
        $this->load->model('Permit_model');
        $this->load->model('User_model');
    }

    public function index() {
        $this->permit_report();
    }

    public function permit_report() {
        $data['title'] = 'Laporan Surat Jalan SISKA';
        
        $filters = array(
            'start_date' => $this->input->get('start_date'),
            'end_date' => $this->input->get('end_date'),
            'departement_id' => $this->input->get('departement_id'),
            'is_approval' => 1 // Only approved exit permits in report
        );

        $data['permits'] = $this->Permit_model->get_all_permits($filters);
        $data['departments'] = $this->User_model->get_all_departments();
        
        // Retain filters for form fields
        $data['start_date'] = $filters['start_date'];
        $data['end_date'] = $filters['end_date'];
        $data['departement_id'] = $filters['departement_id'];

        $this->load->view('layout/header', $data);
        $this->load->view('report/permit_report', $data);
        $this->load->view('layout/footer');
    }

    // Export Excel - Permit (CSV format is the most robust and standard way for PHP 8 without external libs)
    public function export_permit_excel() {
        $filters = array(
            'start_date' => $this->input->get('start_date'),
            'end_date' => $this->input->get('end_date'),
            'departement_id' => $this->input->get('departement_id'),
            'is_approval' => 1
        );

        $data = $this->Permit_model->get_all_permits($filters);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_Surat_Jalan_'.date('YmdHis').'.csv');
        
        $output = fopen('php://output', 'w');
        
        // Print BOM for Excel Indonesian charset encoding
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, array('No', 'No. Register', 'Nama Karyawan', 'Departemen', 'Mess / Kamar', 'Tujuan', 'Alasan Keluar', 'Tanggal Berangkat', 'Tanggal Kembali', 'TTD Wali', 'Status Kehadiran', 'Waktu Hadir Kembali'));

        $i = 1;
        foreach ($data as $row) {
            $ttd_wali = $row->path_sign_parent ? 'Sudah Ttd' : 'Belum Ttd';
            $kehadiran = $row->is_present == 1 ? 'Sudah Tiba' : 'Belum Kembali';
            $waktu_kembali = $row->actual_return_time ? date('d-M-Y H:i', strtotime($row->actual_return_time)) : '-';

            fputcsv($output, array(
                $i++,
                $row->employee_id,
                $row->full_name,
                $row->departement_name ? $row->departement_name : '-',
                $row->room_name ? $row->room_name : '-',
                $row->destination_area,
                $row->leave_reason,
                date('d-M-Y', strtotime($row->start_date)),
                date('d-M-Y', strtotime($row->end_date)),
                $ttd_wali,
                $kehadiran,
                $waktu_kembali
            ));
        }
        fclose($output);
    }

    // Print Report Stays/Permit
    public function print_permit_report() {
        $filters = array(
            'start_date' => $this->input->get('start_date'),
            'end_date' => $this->input->get('end_date'),
            'departement_id' => $this->input->get('departement_id'),
            'is_approval' => 1
        );

        $data['permits'] = $this->Permit_model->get_all_permits($filters);
        $this->load->view('report/print_permit_report', $data);
    }
}
