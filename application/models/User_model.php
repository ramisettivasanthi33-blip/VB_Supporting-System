<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get($id) {
        return $this->db->where('id', $id)->get('users')->row();
    }

    public function get_by_email($email) {
        return $this->db->where('email', $email)->get('users')->row();
    }

    public function get_agents() {
        $this->db->where_in('role', ['support', 'helpdesk', 'hr', 'admin']);
        return $this->db->get('users')->result();
    }
}
