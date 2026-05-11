<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ticket_model extends CI_Model {

    public function get_all($role, $user_id, $status = null, $priority = null, $search = null) {
        $this->db->select('t.*, u1.name as submitter_name, u2.name as assignee_name, u1.role as submitter_role, u2.role as assignee_role');
        $this->db->from('tickets t');
        $this->db->join('users u1', 'u1.id = t.submitted_by');
        $this->db->join('users u2', 'u2.id = t.assigned_to', 'left');

        // Role-based filtering
        if ($role === 'employee') {
            $this->db->where('t.submitted_by', $user_id);
        } elseif ($role === 'support') {
            $this->db->where('t.assigned_to', $user_id);
        }

        if ($status)   $this->db->where('t.status', $status);
        if ($priority) $this->db->where('t.priority', $priority);
        if ($search)   $this->db->like('t.title', $search);

        $this->db->order_by('t.updated_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get($id) {
        $this->db->select('t.*, u1.name as submitter_name, u2.name as assignee_name');
        $this->db->from('tickets t');
        $this->db->join('users u1', 'u1.id = t.submitted_by');
        $this->db->join('users u2', 'u2.id = t.assigned_to', 'left');
        $this->db->where('t.id', $id);
        return $this->db->get()->row();
    }

    public function create($data) {
        $this->db->insert('tickets', $data);
        return $this->db->insert_id();
    }

    public function get_last_ticket_number() {
        $this->db->select('id');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $row = $this->db->get('tickets')->row();
        return $row ? $row->id : 1000;
    }

    public function update_status($id, $status, $priority = null, $assigned_to = null) {
        $update = ['status' => $status];
        if ($priority)    $update['priority']    = $priority;
        if ($assigned_to) $update['assigned_to'] = $assigned_to;
        $this->db->where('id', $id)->update('tickets', $update);
    }

    public function add_level($ticket_id, $level, $data) {
        $insert = array_merge(['ticket_id' => $ticket_id, 'level' => $level], $data);
        $this->db->insert('ticket_levels', $insert);
    }

    public function get_levels($ticket_id) {
        $this->db->select('tl.*, u.name as submitted_by_name, ua.name as assigned_to_name');
        $this->db->from('ticket_levels tl');
        $this->db->join('users u', 'u.id = tl.submitted_by');
        $this->db->join('users ua', 'ua.id = tl.assign_to', 'left');
        $this->db->where('tl.ticket_id', $ticket_id);
        $this->db->order_by('tl.level', 'ASC');
        return $this->db->get()->result();
    }

    // Analytics
    public function count_by_status() {
        $this->db->select('status, COUNT(*) as total');
        $this->db->from('tickets');
        $this->db->group_by('status');
        return $this->db->get()->result();
    }

    public function count_by_category() {
        $this->db->select('t.category, COUNT(*) as total, GROUP_CONCAT(t.title SEPARATOR "||") as ticket_names');
        $this->db->from('tickets t');
        $this->db->group_by('t.category');
        return $this->db->get()->result();
    }

    public function tickets_over_time() {
        $this->db->select("DATE(created_at) as date, status, COUNT(*) as total");
        $this->db->from('tickets');
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->group_by("DATE(created_at), status");
        $this->db->order_by('date', 'ASC');
        return $this->db->get()->result();
    }
}
