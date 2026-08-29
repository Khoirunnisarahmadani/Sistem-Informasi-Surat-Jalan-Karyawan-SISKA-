<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permit_model extends CI_Model {

    public function get_all_permits($filters = array()) {
        $this->db->select("tp_permit_letter.*, tm_user.full_name, tm_user.employee_id, CONCAT(tm_user.mess, ' - ', tm_user.room) AS room_name, tm_departement.departement_name", FALSE);
        $this->db->from('tp_permit_letter');
        $this->db->join('tm_user', 'tp_permit_letter.employee_id = tm_user.employee_id');
        $this->db->join('tm_departement', 'tm_user.departement_id = tm_departement.id', 'left');

        if (!empty($filters['start_date'])) {
            $this->db->where('tp_permit_letter.start_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $this->db->where('tp_permit_letter.end_date <=', $filters['end_date']);
        }
        if (isset($filters['is_verification'])) {
            $this->db->where('tp_permit_letter.is_verification', $filters['is_verification']);
        }
        if (isset($filters['is_approval'])) {
            $this->db->where('tp_permit_letter.is_approval', $filters['is_approval']);
        }
        if (!empty($filters['departement_id'])) {
            $this->db->where('tm_user.departement_id', $filters['departement_id']);
        }

        $this->db->order_by('tp_permit_letter.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_permits_by_employee_id($employee_id) {
        $this->db->select("tp_permit_letter.*, tm_user.full_name, tm_user.employee_id, tm_departement.departement_name, CONCAT(tm_user.mess, ' - ', tm_user.room) AS room_name", FALSE);
        $this->db->from('tp_permit_letter');
        $this->db->join('tm_user', 'tp_permit_letter.employee_id = tm_user.employee_id');
        $this->db->join('tm_departement', 'tm_user.departement_id = tm_departement.id', 'left');
        $this->db->where('tp_permit_letter.employee_id', $employee_id);
        $this->db->order_by('tp_permit_letter.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_permit_by_id($id) {
        $this->db->select("tp_permit_letter.*, tm_user.full_name, tm_user.employee_id, tm_departement.departement_name, CONCAT(tm_user.mess, ' - ', tm_user.room) AS room_name", FALSE);
        $this->db->from('tp_permit_letter');
        $this->db->join('tm_user', 'tp_permit_letter.employee_id = tm_user.employee_id');
        $this->db->join('tm_departement', 'tm_user.departement_id = tm_departement.id', 'left');
        $this->db->where('tp_permit_letter.id', $id);
        return $this->db->get()->row();
    }

    public function create_permit($data) {
        return $this->db->insert('tp_permit_letter', $data);
    }

    public function update_permit($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tp_permit_letter', $data);
    }

    public function delete_permit($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tp_permit_letter');
    }

    // Dashboard Statistics
    public function count_permits_this_month() {
        $start_of_month = date('Y-m-01');
        $end_of_month = date('Y-m-t');
        $this->db->where('created_at >=', $start_of_month);
        $this->db->where('created_at <=', $end_of_month);
        return $this->db->count_all_results('tp_permit_letter');
    }

    public function count_approved_permits() {
        $this->db->where('is_approval', 1);
        return $this->db->count_all_results('tp_permit_letter');
    }

    public function get_mudik_stats_per_month() {
        // Return 12 months data for current year
        $year = date('Y');
        $results = array_fill(1, 12, 0);

        $this->db->select('MONTH(start_date) as month, COUNT(*) as count');
        $this->db->from('tp_permit_letter');
        $this->db->where('YEAR(start_date)', $year);
        // Include "Mudik" reason
        $this->db->group_start();
        $this->db->like('leave_reason', 'mudik');
        $this->db->or_like('leave_reason', 'pulang');
        $this->db->group_end();
        $this->db->group_by('month');
        $query = $this->db->get()->result();

        foreach ($query as $row) {
            $results[(int)$row->month] = (int)$row->count;
        }
        return array_values($results);
    }
}
