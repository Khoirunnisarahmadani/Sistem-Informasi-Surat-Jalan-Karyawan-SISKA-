<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $role_id = $this->session->userdata('role_id');
        if ($role_id != 1) { // Only Admin (Personalia)
            show_error('Akses Ditolak! Hanya Admin (Personalia) yang diizinkan mengakses Master Data.', 403, 'Akses Ditolak');
        }
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $this->user();
    }

    // CRUD User
    public function user() {
        $data['title'] = 'Master Data Pengguna (User)';
        $data['users'] = $this->User_model->get_all_users();
        $data['roles'] = $this->User_model->get_all_roles();
        $data['departments'] = $this->User_model->get_all_departments();

        $this->load->view('layout/header', $data);
        $this->load->view('master/user', $data);
        $this->load->view('layout/footer');
    }

    public function user_create() {
        $role_id = $this->input->post('role_id');

        $this->form_validation->set_rules('full_name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('user_name', 'Username', 'required|trim|is_unique[tm_user.user_name]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
        $this->form_validation->set_rules('role_id', 'Role Hak Akses', 'required');

        if ($role_id == 3) {
            $this->form_validation->set_rules('employee_id', 'No. Register ID', 'required|trim|is_unique[tm_user.employee_id]');
            $this->form_validation->set_rules('division', 'Divisi', 'required|trim');
            $this->form_validation->set_rules('mess', 'Mess', 'required|trim');
            $this->form_validation->set_rules('room', 'Kamar', 'required|trim');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/user');
        } else {
            $data_insert = array(
                'full_name' => $this->input->post('full_name'),
                'user_name' => $this->input->post('user_name'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'departement_id' => $this->input->post('departement_id') ? $this->input->post('departement_id') : NULL,
                'role_id' => $role_id
            );

            if ($role_id == 3) {
                $data_insert['employee_id'] = $this->input->post('employee_id');
                $data_insert['division'] = $this->input->post('division');
                $data_insert['mess'] = $this->input->post('mess');
                $data_insert['room'] = $this->input->post('room');
            } else {
                $data_insert['employee_id'] = NULL;
                $data_insert['division'] = NULL;
                $data_insert['mess'] = NULL;
                $data_insert['room'] = NULL;
            }

            if ($this->User_model->create_user($data_insert)) {
                $this->session->set_flashdata('success', 'User baru berhasil didaftarkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal mendaftarkan user baru!');
            }
            redirect('master/user');
        }
    }

    public function user_update() {
        $id = $this->input->post('id');
        $role_id = $this->input->post('role_id');

        $this->form_validation->set_rules('full_name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('role_id', 'Role Hak Akses', 'required');

        if ($role_id == 3) {
            $this->form_validation->set_rules('division', 'Divisi', 'required|trim');
            $this->form_validation->set_rules('mess', 'Mess', 'required|trim');
            $this->form_validation->set_rules('room', 'Kamar', 'required|trim');
        }

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master/user');
        } else {
            $data_update = array(
                'full_name' => $this->input->post('full_name'),
                'departement_id' => $this->input->post('departement_id') ? $this->input->post('departement_id') : NULL,
                'role_id' => $role_id
            );

            if ($role_id == 3) {
                $data_update['division'] = $this->input->post('division');
                $data_update['mess'] = $this->input->post('mess');
                $data_update['room'] = $this->input->post('room');
            } else {
                $data_update['employee_id'] = NULL;
                $data_update['division'] = NULL;
                $data_update['mess'] = NULL;
                $data_update['room'] = NULL;
            }

            // If password is changed
            $password = $this->input->post('password');
            if (!empty($password)) {
                $data_update['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            if ($this->User_model->update_user($id, $data_update)) {
                $this->session->set_flashdata('success', 'Data user berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data user!');
            }
            redirect('master/user');
        }
    }

    public function user_delete($id) {
        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user!');
        }
        redirect('master/user');
    }

    public function download_csv_template() {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=template_user_siska.csv');
        $output = fopen('php://output', 'w');
        
        // Write CSV headers
        fputcsv($output, array('full_name', 'user_name', 'password', 'employee_id', 'departement_id', 'division', 'mess', 'room'));
        
        // Write sample row
        fputcsv($output, array('Lucianah', 'lucianah', 'karyawan123', '809767', '3', 'Spinning 10', 'Mess A', 'Kamar 01'));
        
        fclose($output);
        exit();
    }

    public function user_upload_csv() {
        if (empty($_FILES['csv_file']['name'])) {
            $this->session->set_flashdata('error', 'Silakan pilih file CSV terlebih dahulu!');
            redirect('master/user');
        }

        $file_name = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file_name, 'r');
        
        if ($handle !== FALSE) {
            // Read header row
            $header = fgetcsv($handle, 1000, ',');
            
            // If header format is wrong or delimiter is semicolon
            if (count($header) == 1) {
                fclose($handle);
                // Try with semicolon
                $handle = fopen($file_name, 'r');
                $header = fgetcsv($handle, 1000, ';');
            }

            $success_count = 0;
            $error_count = 0;
            
            while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
                if (empty($row) || count($row) < 4) continue;
                
                // Map columns: full_name, user_name, password, employee_id, departement_id, division, mess, room
                $data_insert = array(
                    'full_name' => isset($row[0]) ? trim($row[0]) : '',
                    'user_name' => isset($row[1]) ? trim($row[1]) : '',
                    'password' => isset($row[2]) ? password_hash(trim($row[2]), PASSWORD_DEFAULT) : password_hash('karyawan123', PASSWORD_DEFAULT),
                    'employee_id' => isset($row[3]) ? trim($row[3]) : '',
                    'departement_id' => isset($row[4]) && is_numeric($row[4]) ? (int)$row[4] : NULL,
                    'division' => isset($row[5]) ? trim($row[5]) : '',
                    'mess' => isset($row[6]) ? trim($row[6]) : '',
                    'room' => isset($row[7]) ? trim($row[7]) : '',
                    'role_id' => 3 // default Karyawan
                );

                // Basic validation: user_name and employee_id must be unique
                $exists_user = $this->User_model->get_user_by_username($data_insert['user_name']);
                
                $exists_employee = NULL;
                if (!empty($data_insert['employee_id'])) {
                    $this->db->where('employee_id', $data_insert['employee_id']);
                    $exists_employee = $this->db->get('tm_user')->row();
                }

                if ($exists_user || $exists_employee) {
                    $error_count++;
                } else {
                    if ($this->User_model->create_user($data_insert)) {
                        $success_count++;
                    } else {
                        $error_count++;
                    }
                }
            }
            fclose($handle);
            
            $this->session->set_flashdata('success', "$success_count akun karyawan berhasil diunggah! ($error_count data gagal/duplikat)");
        } else {
            $this->session->set_flashdata('error', 'Gagal membaca file CSV!');
        }
        redirect('master/user');
    }
}
