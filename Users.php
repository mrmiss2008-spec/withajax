<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('User_model');
    }

    public function index()
    {
        $data['users'] = $this->User_model->getUsers();

        $this->load->view('users/index', $data);
    }

    public function store()
    {
        $this->validationRules();

        if ($this->form_validation->run() == FALSE) {

            echo json_encode([
                'status' => false,
                'errors' => [
                    'first_name' => form_error('first_name'),
                    'last_name' => form_error('last_name'),
                    'email' => form_error('email'),
                    'phone' => form_error('phone'),
                    'gender' => form_error('gender'),
                    'status_field' => form_error('status')
                ]
            ]);

        } else {

            $image = $this->uploadImage();

            $data = [
                'first_name' => $this->input->post('first_name', true),
                'last_name' => $this->input->post('last_name', true),
                'email' => $this->input->post('email', true),
                'phone' => $this->input->post('phone', true),
                'gender' => $this->input->post('gender', true),
                'status' => $this->input->post('status', true),
                'image' => $image
            ];

            $this->User_model->insertUser($data);

            echo json_encode([
                'status' => true,
                'message' => 'User added successfully'
            ]);
        }
    }

    public function edit($id)
    {
        $user = $this->User_model->getUser($id);

        echo json_encode($user);
    }
    
    private function validationRules()
    {
        $this->form_validation->set_rules(
            'first_name',
            'First Name',
            'required|min_length[2]'
        );

        $this->form_validation->set_rules(
            'last_name',
            'Last Name',
            'required|min_length[2]'
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email'
        );

        $this->form_validation->set_rules(
            'phone',
            'Phone',
            'required|numeric|exact_length[10]'
        );

        $this->form_validation->set_rules(
            'gender',
            'Gender',
            'required'
        );

        $this->form_validation->set_rules(
            'status',
            'Status',
            'required'
        );

        $this->form_validation->set_error_delimiters(
            '<small class="text-danger">',
            '</small>'
        );
    }

    private function uploadImage()
    {
        if (empty($_FILES['image']['name'])) {
            return null;
        }

        if (!is_dir('./uploads/users')) {
            mkdir('./uploads/users', 0777, true);
        }

        $config['upload_path'] = './uploads/users/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('image')) {

            return null;
        }

        return $this->upload->data('file_name');
    }
}