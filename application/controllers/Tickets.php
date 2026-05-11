<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tickets extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Ticket_model', 'User_model']);
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);
        $this->_check_login();
    }

    private function _check_login() {
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    // ── Listing ─────────────────────────────────────────────────────────────
    public function index() {
        $role     = $this->session->userdata('user_role');
        $user_id  = $this->session->userdata('user_id');
        $status   = $this->input->get('status');
        $priority = $this->input->get('priority');
        $search   = $this->input->get('search');

        $data['tickets']  = $this->Ticket_model->get_all($role, $user_id, $status, $priority, $search);
        $data['title']    = 'Tickets Overview';
        $data['user']     = $this->User_model->get($user_id);
        $this->load->view('layouts/header', $data);
        $this->load->view('tickets/listing', $data);
        $this->load->view('layouts/footer');
    }

    // ── Level 1: Create ──────────────────────────────────────────────────────
    public function create() {
        $role = $this->session->userdata('user_role');
        $data['title'] = 'Create New Ticket';
        $data['user']  = $this->User_model->get($this->session->userdata('user_id'));
        $this->load->view('layouts/header', $data);
        $this->load->view('tickets/level1_create', $data);
        $this->load->view('layouts/footer');
    }

    public function store() {
        $user_id = $this->session->userdata('user_id');
        $last_id = $this->Ticket_model->get_last_ticket_number();
        $ticket_id = 'TK-' . str_pad($last_id + 1, 4, '0', STR_PAD_LEFT);

        $ticket_data = [
            'ticket_id'    => $ticket_id,
            'title'        => $this->input->post('title', TRUE),
            'description'  => $this->input->post('description', TRUE),
            'category'     => $this->input->post('category', TRUE),
            'priority'     => $this->input->post('priority', TRUE),
            'status'       => 'Open',
            'submitted_by' => $user_id,
        ];

        $id = $this->Ticket_model->create($ticket_data);
        $this->Ticket_model->add_level($id, 1, ['submitted_by' => $user_id]);
        $this->session->set_flashdata('success', 'Ticket ' . $ticket_id . ' created successfully!');
        redirect('tickets');
    }

    // ── View single ticket ───────────────────────────────────────────────────
    public function view($id) {
        $data['ticket']  = $this->Ticket_model->get($id);
        $data['levels']  = $this->Ticket_model->get_levels($id);
        $data['title']   = 'Ticket Detail';
        $data['user']    = $this->User_model->get($this->session->userdata('user_id'));
        $this->load->view('layouts/header', $data);
        $this->load->view('tickets/view', $data);
        $this->load->view('layouts/footer');
    }

    // ── Level 2: Review & Assignment ────────────────────────────────────────
    public function level2($id) {
        $this->_role_check(['helpdesk', 'hr', 'admin']);
        $data['ticket']  = $this->Ticket_model->get($id);
        $data['agents']  = $this->User_model->get_agents();
        $data['title']   = 'Continue Ticket – Level 2';
        $data['user']    = $this->User_model->get($this->session->userdata('user_id'));
        $this->load->view('layouts/header', $data);
        $this->load->view('tickets/level2', $data);
        $this->load->view('layouts/footer');
    }

    public function level2_store($id) {
        $this->_role_check(['helpdesk', 'hr', 'admin']);
        $status_raw = $this->input->post('status_update', TRUE);
        $new_status = ($status_raw === 'Open → Assigned') ? 'Assigned' : 'Rejected';
        $priority   = $this->input->post('priority', TRUE);
        $assign_to  = $this->input->post('assign_to', TRUE) ?: NULL;
        $notes      = $this->input->post('internal_notes', TRUE);
        $user_id    = $this->session->userdata('user_id');

        $this->Ticket_model->update_status($id, $new_status, $priority, $assign_to);
        $this->Ticket_model->add_level($id, 2, [
            'assign_to'      => $assign_to,
            'internal_notes' => $notes,
            'priority'       => $priority,
            'status_update'  => $status_raw,
            'submitted_by'   => $user_id,
        ]);
        $this->session->set_flashdata('success', 'Ticket updated to ' . $new_status);
        redirect('tickets');
    }

    // ── Level 3: Resolution ──────────────────────────────────────────────────
    public function level3($id) {
        $this->_role_check(['support', 'admin']);
        $data['ticket'] = $this->Ticket_model->get($id);
        $data['title']  = 'Continue Ticket – Level 3';
        $data['user']   = $this->User_model->get($this->session->userdata('user_id'));
        $this->load->view('layouts/header', $data);
        $this->load->view('tickets/level3', $data);
        $this->load->view('layouts/footer');
    }

    public function level3_store($id) {
        $this->_role_check(['support', 'admin']);
        $status_raw = $this->input->post('status_update', TRUE);
        $new_status = strpos($status_raw, 'Resolved') !== FALSE ? 'Resolved' : 'In Progress';
        $user_id    = $this->session->userdata('user_id');

        // Handle file upload
        $attachments = '';
        if (!empty($_FILES['attachments']['name'][0])) {
            $upload_path = FCPATH . 'uploads/';
            if (!is_dir($upload_path)) mkdir($upload_path, 0777, TRUE);
            $names = [];
            foreach ($_FILES['attachments']['tmp_name'] as $k => $tmp) {
                $ext  = pathinfo($_FILES['attachments']['name'][$k], PATHINFO_EXTENSION);
                $fname = uniqid() . '.' . $ext;
                move_uploaded_file($tmp, $upload_path . $fname);
                $names[] = $fname;
            }
            $attachments = implode(',', $names);
        }

        $this->Ticket_model->update_status($id, $new_status);
        $this->Ticket_model->add_level($id, 3, [
            'remarks'            => $this->input->post('remarks', TRUE),
            'attachments'        => $attachments,
            'resolution_details' => $this->input->post('resolution_details', TRUE),
            'status_update'      => $status_raw,
            'submitted_by'       => $user_id,
        ]);
        $this->session->set_flashdata('success', 'Ticket updated to ' . $new_status);
        redirect('tickets');
    }

    // ── Level 4: Closure ────────────────────────────────────────────────────
    public function level4($id) {
        $this->_role_check(['hr', 'admin']);
        $data['ticket'] = $this->Ticket_model->get($id);
        $data['title']  = 'Continue Ticket – Level 4';
        $data['user']   = $this->User_model->get($this->session->userdata('user_id'));
        $this->load->view('layouts/header', $data);
        $this->load->view('tickets/level4', $data);
        $this->load->view('layouts/footer');
    }

    public function level4_store($id) {
        $this->_role_check(['hr', 'admin']);
        $user_id = $this->session->userdata('user_id');
        $this->Ticket_model->update_status($id, 'Closed');
        $this->Ticket_model->add_level($id, 4, [
            'remarks'       => $this->input->post('remarks', TRUE),
            'status_update' => 'Resolved → Closed',
            'submitted_by'  => $user_id,
        ]);
        $this->session->set_flashdata('success', 'Ticket has been closed.');
        redirect('tickets');
    }

    private function _role_check($allowed_roles) {
        $role = $this->session->userdata('user_role');
        if (!in_array($role, $allowed_roles)) {
            show_error('You do not have permission to access this page.', 403);
        }
    }
}
