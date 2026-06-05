<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form', 'security']);
        $this->load->model('M_auth', 'auth_model');
        $this->load->model('warehouse/M_audit_log', 'audit_log');
    }

    public function login()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('warehouse');
            return;
        }

        if ($this->input->method(TRUE) === 'POST') {
            if ($this->is_login_locked()) {
                $this->session->set_flashdata('error', 'Terlalu banyak percobaan login. Coba lagi beberapa menit lagi.');
                redirect('auth/login');
                return;
            }

            $this->form_validation->set_rules('username', 'Username', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required|trim');

            if ($this->form_validation->run() === TRUE) {
                $username = trim((string) $this->input->post('username', TRUE));
                $password = (string) $this->input->post('password', FALSE);

                $result = $this->auth_model->attempt_login($username, $password);

                if ($result['success']) {
                    $this->clear_login_attempts();
                    $this->session->sess_regenerate(TRUE);
                    $this->session->set_userdata($result['session']);
                    $this->audit_log->write('Auth', 'login_success', 'app_users', $result['session']['user_id'], null, ['username' => $username]);

                    redirect('warehouse');
                    return;
                }

                $this->record_failed_login();
                $this->audit_log->write('Auth', 'login_failed', 'app_users', null, null, ['username' => $username]);
                $this->session->set_flashdata('error', $result['message']);
                redirect('auth/login');
                return;
            }
        }

        $this->load->view('auth/login');
    }

    public function logout()
    {
        $user_id = warehouse_user_id();
        if ($user_id) {
            $this->audit_log->write('Auth', 'logout', 'app_users', $user_id, null, ['username' => $this->session->userdata('username')]);
        }

        $this->session->unset_userdata([
            'user_id',
            'role_id',
            'role_code',
            'role_name',
            'full_name',
            'username',
            'email',
            'permissions',
            'is_logged_in',
        ]);

        $this->session->sess_destroy();
        redirect('auth/login');
    }

    public function denied()
    {
        $this->output->set_status_header(403);
        $this->load->view('errors/custom/access_denied');
    }

    private function is_login_locked()
    {
        $locked_until = (int) $this->session->userdata('login_locked_until');
        return $locked_until > time();
    }

    private function record_failed_login()
    {
        $attempts = (int) $this->session->userdata('login_failed_attempts') + 1;
        $this->session->set_userdata('login_failed_attempts', $attempts);

        if ($attempts >= 5) {
            $this->session->set_userdata('login_locked_until', time() + 900);
        }
    }

    private function clear_login_attempts()
    {
        $this->session->unset_userdata(['login_failed_attempts', 'login_locked_until']);
    }
}
