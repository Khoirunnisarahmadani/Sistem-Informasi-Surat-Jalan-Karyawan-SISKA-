<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($username, $password) {
        $this->db->select('tm_user.*, tm_role.role_name, tm_role.menu_id');
        $this->db->from('tm_user');
        $this->db->join('tm_role', 'tm_user.role_id = tm_role.id');
        $this->db->where('tm_user.user_name', $username);
        $query = $this->db->get();
        
        if ($query->num_rows() == 1) {
            $user = $query->row();
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return FALSE;
    }

    public function get_user_by_id($id) {
        $this->db->select("tm_user.*, tm_role.role_name, tm_departement.departement_name, CONCAT(tm_user.mess, ' - ', tm_user.room) AS room_name", FALSE);
        $this->db->from('tm_user');
        $this->db->join('tm_role', 'tm_user.role_id = tm_role.id');
        $this->db->join('tm_departement', 'tm_user.departement_id = tm_departement.id', 'left');
        $this->db->where('tm_user.id', $id);
        return $this->db->get()->row();
    }

    public function get_user_by_username($username) {
        $this->db->where('user_name', $username);
        return $this->db->get('tm_user')->row();
    }

    public function update_password($username, $hashed_password) {
        $this->db->where('user_name', $username);
        return $this->db->update('tm_user', array('password' => $hashed_password));
    }

    // CRUD Users
    public function get_all_users() {
        $this->db->select("tm_user.*, tm_role.role_name, tm_departement.departement_name, CONCAT(tm_user.mess, ' - ', tm_user.room) AS room_name", FALSE);
        $this->db->from('tm_user');
        $this->db->join('tm_role', 'tm_user.role_id = tm_role.id');
        $this->db->join('tm_departement', 'tm_user.departement_id = tm_departement.id', 'left');
        return $this->db->get()->result();
    }

    public function create_user($data) {
        return $this->db->insert('tm_user', $data);
    }

    public function update_user($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tm_user', $data);
    }

    public function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tm_user');
    }

    // Roles
    public function get_all_roles() {
        return $this->db->get('tm_role')->result();
    }

    public function get_role_by_id($id) {
        $this->db->where('id', $id);
        return $this->db->get('tm_role')->row();
    }

    public function create_role($data) {
        return $this->db->insert('tm_role', $data);
    }

    public function update_role($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tm_role', $data);
    }

    public function delete_role($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tm_role');
    }

    // Departments
    public function get_all_departments() {
        return $this->db->get('tm_departement')->result();
    }

    public function create_department($data) {
        return $this->db->insert('tm_departement', $data);
    }

    public function update_department($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tm_departement', $data);
    }

    public function delete_department($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tm_departement');
    }

    // Menus
    public function get_menus_by_ids($menu_ids) {
        if (empty($menu_ids)) return array();
        
        $ids = explode(',', $menu_ids);
        $this->db->where_in('id', $ids);
        return $this->db->get('tm_menu')->result();
    }

    public function get_all_menus() {
        return $this->db->get('tm_menu')->result();
    }
}
