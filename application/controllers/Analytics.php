<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Ticket_model', 'User_model']);
        $this->load->library('session');
        $this->load->helper('url');
        if (!$this->session->userdata('user_id')) redirect('login');
    }

    public function index() {
        $date_range = $this->input->get('range') ?: 'May 18, 2024 - May 24, 2024';

        $data['by_status']     = $this->Ticket_model->count_by_status();
        $data['by_category']   = $this->Ticket_model->count_by_category();
        $data['over_time']     = $this->Ticket_model->tickets_over_time();
        $data['date_range']    = $date_range;
        $data['title']         = 'Ticket Analytics';
        $data['user']          = $this->User_model->get($this->session->userdata('user_id'));

        $this->load->view('layouts/header', $data);
        $this->load->view('analytics/index', $data);
        $this->load->view('layouts/footer');
    }
}
