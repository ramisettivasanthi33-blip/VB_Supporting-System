<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            redirect('tickets');
        }
        $this->load->view('auth/login');
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            redirect('tickets');
        }

        if ($this->input->post()) {
            $email    = $this->input->post('email', TRUE);
            $password = $this->input->post('password');

            $user = $this->User_model->get_by_email($email);
            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'user_id'   => $user->id,
                    'user_name' => $user->name,
                    'user_role' => $user->role,
                    'user_email'=> $user->email,
                ]);
                redirect('tickets');
            } else {
                $this->session->set_flashdata('error', 'Invalid email or password.');
                redirect('login');
            }
        }

        $this->load->view('auth/login');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login');
    }
}
