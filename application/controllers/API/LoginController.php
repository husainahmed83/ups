<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class LoginController extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'auth']); // Load the authentication helper
        $this->load->library(['form_validation', 'session']);
        $this->load->database();
        $this->load->model('users_model');
        $this->lang->load('info', 'english');
    }

    public function staff_login()
    {


        header('Content-Type: application/json');

        $this->load->library('form_validation');

        // Get request headers
        $contentType = $this->input->server('CONTENT_TYPE');

        // Initialize input data
        $inputData = [];

        // Check if request is JSON
        if (strpos($contentType, 'application/json') !== false) {
            $jsonInput = file_get_contents("php://input");
            $inputData = json_decode($jsonInput, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                echo json_encode([
                    'status'  => false,
                    'message' => 'Invalid JSON format'
                ]);
                return;
            }
        } else {
            // If not JSON, use form-data (POST)
            $inputData = $this->input->post();
        }

        // Set validation rules
        $this->form_validation->set_data($inputData);
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $errors = $this->form_validation->error_array();
            echo json_encode([
                'status'  => false,
                'message' => reset($errors) // Get the first error message
            ]);
            return;
        }

        // Get email and password from validated data
        $email     = $inputData['email'];
        $password  = $inputData['password'];

        // Check user login data
        $data     = $this->users_model->staff_login($email, $password);

        $response = ['token' => $data['token']];

        if (!empty($data) && $data['logged'] === TRUE) {
            echo json_encode([
                'status'  => true,
                'message' => 'Success',
                'data'    => $response
            ]);
        } else {
            echo json_encode([
                'status'  => false,
                'message' => 'Invalid email or password'
            ]);
        }
        exit;
    }

}
