<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('user_model');
    }

    public function index()
    {
        return $this->login();
    }

    public function login()
    {
        $data = ['auth_error' => null];
        $userId = $this->session->userdata('user_id');
        if (!empty($userId)) {
            return redirect('todo');
        }

        if ($this->input->method() === 'post') {
            // Validação básica (não bloqueia a tentativa de login em caso de aviso)
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Senha', 'required|min_length[6]');
            $this->form_validation->run(); // executa para popular mensagens, mas seguimos com a autenticação

            $email = $this->input->post('email');
            $password = $this->input->post('password');
            log_message('error', 'login attempt email='.$email.' lenPass='.strlen($password));

            $user = $this->user_model->verify_credentials($email, $password);
            log_message('error', 'login verify result='.($user ? 'ok' : 'fail'));
            if ($user) {
                $this->session->set_userdata([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                ]);
                // Cookie de recuperação para navegadores que perdem a sessão entre redirects
                $this->_set_remember_cookie($user);
                return redirect('todo');
            }
            $data['auth_error'] = 'Credenciais inválidas.';
        }

        $this->load->view('auth/login', $data);
    }

    public function register()
    {
        $userId = $this->session->userdata('user_id');
        if (!empty($userId)) {
            return redirect('todo');
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nome', 'required|min_length[3]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Senha', 'required|min_length[6]');
            $this->form_validation->set_rules('passconf', 'Confirmar senha', 'required|matches[password]');

            if ($this->form_validation->run() === TRUE) {
                $created = $this->user_model->create([
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'password' => $this->input->post('password'),
                ]);
                if ($created) {
                    $this->session->set_flashdata('auth_error', 'Conta criada! Faça login.');
                    return redirect('auth');
                }
                $this->session->set_flashdata('auth_error', 'Não foi possível criar a conta.');
                return redirect('auth/register');
            }
        }
        $this->load->view('auth/register');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        $this->_clear_remember_cookie();
        redirect('auth');
    }

    // Endpoint de teste para depuração rápida (remova em produção)
    public function debug_login()
    {
        $user = $this->user_model->verify_credentials('user1@flowlist.local', '123456');
        header('Content-Type: text/plain');
        echo $user ? 'ok user_id='.$user->id : 'fail';
    }

    public function debug_session()
    {
        $this->session->set_userdata([
            'user_id' => 999,
            'user_name' => 'Debug',
            'user_email' => 'debug@example.com',
        ]);
        session_write_close();
        header('Content-Type: text/plain');
        print_r($this->session->all_userdata());
    }

    private function _set_remember_cookie($user)
    {
        $payload = [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'ts' => time(),
        ];
        $data = base64_encode(json_encode($payload));
        $mac = hash_hmac('sha256', $data, $this->config->item('encryption_key'));
        $token = $data.'.'.$mac;
        setcookie('flow_user', $token, [
            'expires' => time() + 60*60*4,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private function _clear_remember_cookie()
    {
        setcookie('flow_user', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
