<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        } else {
            $this->login();
        }
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            $user = $this->User_model->login($username, $password);

            if ($user) {
                $session_data = array(
                    'user_id' => $user->id,
                    'user_name' => $user->user_name,
                    'full_name' => $user->full_name,
                    'employee_id' => $user->employee_id,
                    'role_id' => $user->role_id,
                    'role_name' => $user->role_name,
                    'menu_ids' => $user->menu_id,
                    'path_pass_photo' => $user->path_pass_photo,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($session_data);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau Password salah!');
                redirect('auth/login');
            }
        }
    }

    public function forgot_password() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('employee_id', 'Register ID (No. Karyawan)', 'required|trim');
        $this->form_validation->set_rules('new_password', 'Password Baru', 'required|min_length[5]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/forgot_password');
        } else {
            $username = $this->input->post('username');
            $employee_id = $this->input->post('employee_id');
            $new_password = $this->input->post('new_password');

            $user = $this->User_model->get_user_by_username($username);

            if ($user && $user->employee_id === $employee_id) {
                
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $this->User_model->update_password($username, $hashed_password);
                $this->session->set_flashdata('success', 'Password berhasil direset! Silakan login.');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', 'Verifikasi data gagal! Username atau Register ID tidak cocok.');
                redirect('auth/forgot_password');
            }
        }
    }

    public function change_password() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $this->form_validation->set_rules('old_password', 'Password Lama', 'required');
        $this->form_validation->set_rules('new_password', 'Password Baru', 'required|min_length[5]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password Baru', 'required|matches[new_password]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Ganti Password Mandiri';
            $this->load->view('layout/header', $data);
            $this->load->view('auth/change_password');
            $this->load->view('layout/footer');
        } else {
            $username = $this->session->userdata('user_name');
            $old_password = $this->input->post('old_password');
            $new_password = $this->input->post('new_password');

            $user = $this->User_model->get_user_by_username($username);

            if ($user && password_verify($old_password, $user->password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                if ($this->User_model->update_password($username, $hashed_password)) {
                    $this->session->set_flashdata('success', 'Password Anda berhasil diperbarui!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui password!');
                }
            } else {
                $this->session->set_flashdata('error', 'Password lama yang Anda masukkan salah!');
            }
            redirect('auth/change_password');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
