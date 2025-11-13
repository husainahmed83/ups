<?php

function authenticate()
{
    $CI =& get_instance();
    $CI->load->model('Users_model');

    $api_key = $CI->input->get_request_header('X-API-KEY'); // Get API key from request headers

    if (!$api_key) {
        echo json_encode(['status' => false, 'message' => 'API Key is required']);
        http_response_code(401);
        exit;
    }

    $user = $CI->Users_model->get_user_by_api_key($api_key);
    if (!$user) {
        echo json_encode(['status' => false, 'message' => 'Invalid API Key']);
        http_response_code(401);
        exit;
    }

    return $user; // Return the authenticated user
}

?>