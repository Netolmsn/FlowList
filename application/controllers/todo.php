<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Todo extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (empty($this->session->userdata('user_id'))) {
            $this->_recover_from_cookie();
        }
        if (empty($this->session->userdata('user_id'))) {
            redirect('auth');
        }
        $this->load->model('todo_model');
        $this->load->model('user_model');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['todos'] = $this->todo_model->list_by_user($user_id);
        $data['user'] = $this->user_model->find($user_id);
        $this->load->view('todo/index', $data);
    }

    public function create()
    {
        $this->load->view('todo/form');
    }

    public function store()
    {
        $this->_validate_form();
        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('todo/form');
        }

        $status = $this->normalize_status($this->input->post('status') ?: 'backlog');

        $this->todo_model->create([
            'user_id' => $this->session->userdata('user_id'),
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'due_date' => $this->input->post('due_date') ?: null,
            'status' => $status,
        ]);
        redirect('todo');
    }

    public function edit($id)
    {
        $todo = $this->todo_model->find($id, $this->session->userdata('user_id'));
        if (!$todo) {
            show_404();
        }
        $this->load->view('todo/form', ['todo' => $todo]);
    }

    public function update($id)
    {
        $todo = $this->todo_model->find($id, $this->session->userdata('user_id'));
        if (!$todo) {
            show_404();
        }

        $this->_validate_form();
        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('todo/form', ['todo' => $todo]);
        }

        $status = $this->normalize_status($this->input->post('status') ?: 'backlog');

        $this->todo_model->update_item($id, $this->session->userdata('user_id'), [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'due_date' => $this->input->post('due_date') ?: null,
            'status' => $status,
        ]);
        redirect('todo');
    }

    public function delete($id)
    {
        $this->todo_model->delete_item($id, $this->session->userdata('user_id'));
        redirect('todo');
    }

    private function _validate_form()
    {
        $this->form_validation->set_rules('title', 'Titulo', 'required|min_length[3]');
        $this->form_validation->set_rules('status', 'Status', 'in_list[backlog,doing,review,blocked,done,pending]');
        $due = $this->input->post('due_date');
        if ($due !== null && $due !== '') {
            $this->form_validation->set_rules('due_date', 'Prazo', 'regex_match[/^\d{4}-\d{2}-\d{2}$/]');
        }
    }

    private function normalize_status($status)
    {
        $map = [
            'pending' => 'backlog',
            'backlog' => 'backlog',
            'doing'   => 'doing',
            'review'  => 'review',
            'blocked' => 'blocked',
            'done'    => 'done',
        ];
        return $map[$status] ?? 'backlog';
    }

    private function _recover_from_cookie()
    {
        $cookie = $this->input->cookie('flow_user', true);
        if (!$cookie || strpos($cookie, '.') === false) {
            return false;
        }
        [$data, $mac] = explode('.', $cookie, 2);
        $expected = hash_hmac('sha256', $data, $this->config->item('encryption_key'));
        if (!hash_equals($expected, $mac)) {
            return false;
        }
        $payload = json_decode(base64_decode($data), true);
        if (!is_array($payload) || empty($payload['user_id'])) {
            return false;
        }
        $this->session->set_userdata([
            'user_id' => $payload['user_id'],
            'user_name' => $payload['user_name'] ?? '',
            'user_email' => $payload['user_email'] ?? '',
        ]);
        return true;
    }
}
