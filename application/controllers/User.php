<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation', 'session']);
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'warehouse_model', 'product_model', 'storage_model']);
		$this->lang->load('info', 'english');

		// Fetch orders for the authenticated user  == $user->id
		$this->user_id      =  $user = $this->session->userdata('userid');
		$this->warehouseid  =  $this->global_model->getItem('warehouse_access', 'user_id', $user, 'warehouse_id');
	}

	public function index()
	{
		$data = array();
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		//restrict users to go back to login if session has been set

		if ($this->session->userdata('userid')) {
			redirect('home');
		} else {
			$this->load->view('inc/header-login');
			$this->load->view('loggin', $data);
			$this->load->view('inc/footer-login');
		}
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	//SANITIZE THE SQL REQUEST
	public function sanitizeString($value = '')
	{
		if ($value !== null) {
			$value = trim($value);
			$value = strtr($value, array_flip(get_html_translation_table(HTML_ENTITIES)));
			$value = strip_tags($value);
			$value = mysqli_real_escape_string($this->get_mysqli(), $value);
			$value = htmlspecialchars($value);
		}
		return $value;
	}

	public function get_mysqli()
	{
		$db = (array)get_instance()->db;
		return mysqli_connect($db['hostname'], $db['username'], $db['password'], $db['database']);
	}

	//check if user exists
	public function user_exist($userEmail)
	{
		$this->db->where('userEmail', $userEmail);
		if ($this->db->get('users')->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	// Email format validation
	public function validateEmail($email)
	{
		if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	public function register()
	{
		//load session library
		$this->load->library('session');
		//restrict users to go back to login if session has been set
		if ($this->session->userdata('userid')) {
			redirect('home');
		} else {
			$this->load->view('inc/header-login');
			$this->load->view('register');
			$this->load->view('inc/footer-login');
		}
	}

	public function saveNewUser()
	{
		$userName = $this->global_model->sanitizeString($this->input->post('userName'));
		$userUsername = $this->global_model->sanitizeString($this->input->post('userUsername'));
		$email = $this->global_model->sanitizeString($this->input->post('email'));
		$password = $this->global_model->sanitizeString($this->input->post('password'));
		$rePassword = $this->global_model->sanitizeString($this->input->post('rePassword'));
		$verificationCode = uniqid();
		$activation_key = urlencode(base64_encode($verificationCode));
		$verificationLink = base_url() . 'register/email-confirmation/' . $activation_key;
		$expiryDate = date('Y-m-d H:i:s', strtotime(' + 24 hours'));

		if ($this->global_model->itemExist('users', 'email', $id) && $this->global_model->getItem('users', 'activation_key', $id, 'status') == 1) {
			$this->session->set_flashdata("emailExist", '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('email_exist') . '</div>');
			redirect('login');
		} elseif ($password != $rePassword) {
			$this->session->set_flashdata("passwordNotMatch", '<div class="alert alert-warning"><i class=" fa fa-exclamation-triangle"></i> ' . $this->lang->line('password_not_match') . '</div>');
			redirect('register');
		} else {

			$hashedPass = password_hash($password, PASSWORD_DEFAULT);
			$data = array(
				'fullName' => $this->global_model->sanitizeString($this->input->post('userName')),
				'username' => $this->global_model->sanitizeString($this->input->post('userUsername')),
				'email' => $this->global_model->sanitizeString($this->input->post('email')),
				'password' => $hashedPass,
				'activation_key' => $activation_key,
				'activation_expiry' => $expiryDate
			);
			$this->db->insert('users', $data);
			$registerId = $this->db->insert_id();
			if ($registerId) {
				$from_email = "admin@mywarehouse.com";
				$to_email = $email;
				//Load email library
				$this->load->library('email');
				$this->email->from($from_email, 'AWMS Administrator');
				$this->email->to($to_email);
				$this->email->subject('AWMS - ' . $this->lang->line('confirm_registration'));
				$this->email->message($this->lang->line('welcome') . strtoupper($this->global_model->sanitizeString($this->input->post('userName'))) . '<br/>' . $this->lang->line('body_part1') . '<br/><div class="text-center mt-3 mb-3"><a href="' . $verificationLink . '" class="btn btn-info" >' . $this->lang->line('body_part2') . '</a></div><br/>' . $this->lang->line('body_part3'));
				$this->email->set_mailtype("html");
				//Send mail
				if ($this->email->send()) {
					$this->session->set_flashdata("confirmation_msg", '<div class="alert alert-success"><i class="fa fa-check-circle"></i>' . $this->lang->line('confirmation_success') . '</div>');
					redirect('login');
				} else {
					$this->session->set_flashdata("confirmation_msg", '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i>' . $this->lang->line('confirmation_failure') . '</div>');
					redirect('register');
				}
			}
		}
	}

	public function confirnEmail($id)
	{
		$expiryDate = strtotime('Y-m-d H:i:s', $this->global_model->getItem('users', 'activation_key', $id, 'activation_expiry'));
		$todayDate = date('Y-m-d H:i:s');
		if ($this->global_model->getItem('users', 'activation_key', $id, 'status') == 1) {
			$data["result"] = '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('email_already_activated') . '</div>';
		} elseif (!$this->global_model->itemExist('users', 'activation_key', $id)) {
			$data["result"] = '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('key_not_found') . '</div>';
		} elseif ($todayDate > $expiryDate) {
			$data["result"] = '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('activation_expired') . '</div>';
		} else {
			$data["result"] = '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('email_confirmed_1') . '</div><br><div class="row justify-content-md-center mb-5"><a class="btn btn-info text-white" href="' . base_url() . '">' . $this->lang->line('login_account') . '</a></div>';
		}
		$this->load->view('inc/header-login');
		$this->load->view('registrationconfirm', $data);
	}

	public function login()
	{

		$email    = $this->sanitizeString($this->input->post('email'));
		$password = $this->sanitizeString($this->input->post('password'));

		/* check the user login data */
		$data = $this->users_model->login($email, $password);

		if ($data['logged'] == TRUE) {
			//if Login with default username -> should change email & password
			if ($email == 'admin@awms.com') {
				// redirect to the page of changing user details
				$this->session->set_userdata('oldemail', $email);
				$this->session->set_userdata('userid', $data['userId']);
				$this->session->set_userdata('username', $data['username']);
				$this->session->set_userdata('name', $data['name']);
				redirect('update-user-infos');

				/* } else if ($email == 'sela@whms.com') { // sela@whms.com

					$warhId = 6;
					$this->session->set_userdata('userid', $data['userId']);
					$this->session->set_userdata('username', $data['username']);
					$this->session->set_userdata('name', $data['name']);
					$this->session->set_userdata('warehouseid', $warhId);

					$warehouseName = $this->global_model->getItem('warehouses', 'id', $warhId, 'warehouseName');
					$data['activemenu'] = 'dash';
					$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
					$data['title'] = $warehouseName;

					$this->load->view('inc/header', $data);
					$this->load->view('inc/topheader', $data);
					$this->load->view('inc/sidebar', $data);
					$this->load->view('warehouse/index');
					$this->load->view('inc/footer'); */
			} else {
				// session
				$this->session->set_userdata('userid', $data['userId']);
				$this->session->set_userdata('username', $data['username']);
				$this->session->set_userdata('name', $data['name']);

				// remember me
				if ($this->input->post("rememberme")) {
					set_cookie("loginId", $email, time() + (3 * 60 * 60));
					set_cookie("loginPass", $password,  time() + (3 * 60 * 60));
				} else {
					set_cookie("loginId", "");
					set_cookie("loginPass", "");
				}
				($data['userType'] == '1') ? redirect('admin/dashboard') : redirect('home');
			}
		} else {

			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$data['loginError'] = '<div class="alert alert-danger text-center"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("login_invalid") . '</div>';
			$this->load->view('inc/header-login');
			$this->load->view('loggin', $data);
		}
	}

	//CHANGE USER PASSWORD
	public function changeuserpassword()
	{
		$data['title'] = $this->lang->line('change_password');
		$data['userEmail'] = $this->global_model->getItem('users', 'id', $this->session->userdata('userid'), 'email');
		$data['userName'] = $this->global_model->getItem('users', 'id', $this->session->userdata('userid'), 'fullName');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader');
		$this->load->view('inc/sidebar');
		$this->load->view('users/changepassword', $data);
		$this->load->view('inc/footer');
	}

	//SAVE NEW PASSWORD
	public function saveLoginPassword()
	{

		$newUserName = $this->global_model->sanitizeString($this->input->post('cup_name'));
		$newPassword1 = $this->global_model->sanitizeString($this->input->post('cup_newPassword1'));
		$newPassword2 = $this->global_model->sanitizeString($this->input->post('cup_newPassword2'));
		if ($newPassword1 != $newPassword2) {
			$this->session->set_flashdata('changePasswordError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i>  ' . $this->lang->line('password_error') . '</div>');
			redirect('user/change-password');
		} else {
			$hashedPass = password_hash($newPassword1, PASSWORD_DEFAULT);
			$data = array(
				'fullName' => $newUserName,
				'password' => $hashedPass
			);
			//update user password
			$this->db->where(['id' => $this->session->userdata('userid')])->update('users', $data);
			$this->session->set_flashdata('changePasswordSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i>  ' . $this->lang->line('password_change_error') . '</div>');
			redirect('user/change-password');
		}
	}

	//UPDATE USER INFO -- FIRST TIME USE 
	public function updateLoginInfos()
	{
		$data['title'] = $this->lang->line('update_user_details');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('users/updateLoginDetails', $data);
		$this->load->view('inc/footer-login');
	}

	//SAVE UPDATED USER INFO -- FIRST TIME USE 
	public function saveLoginInfos()
	{
		$oldEmail = $this->global_model->sanitizeString($this->input->post('uu_oldEmail'));
		$newEmail = $this->global_model->sanitizeString($this->input->post('uu_newEmail'));
		$newPassword1 = $this->global_model->sanitizeString($this->input->post('uu_newPassword1'));
		$newPassword2 = $this->global_model->sanitizeString($this->input->post('uu_newPassword2'));
		if ($oldEmail == $newEmail) {
			$this->session->set_flashdata('sameEmailError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i>  ' . $this->lang->line('same_email_error') . '</div>');
			redirect('update-user-infos');
		} elseif ($newPassword1 != $newPassword2) {
			$this->session->set_flashdata('passwordError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i>  ' . $this->lang->line('password_error') . '</div>');
			redirect('update-user-infos');
		} else {
			$hashedPass = password_hash($newPassword1, PASSWORD_DEFAULT);
			$data = array(
				'fullName' => $this->global_model->sanitizeString($this->input->post('uu_name')),
				'email' => $this->global_model->sanitizeString($this->input->post('uu_newEmail')),
				'password' => $hashedPass
			);
			//update user infos
			$this->db->where(['id' => 1])->update('users', $data);
			$this->logout();
		}
	}

	public function logout()
	{
		$this->load->library('session');

		// Unset all user-related session data at once
		$this->session->unset_userdata([
			'userid',
			'username',
			'name',
			'oldemail',
			'warehouseid'
		]);

		// Redirect to home
		redirect('/');
	}

	public function userList()
	{
		$data['activedrop']     = 'users';
		$data['activemenu']     = 'allusers';
		$data['title']          = $this->lang->line('list_of_users');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/index', $data);
		$this->load->view('inc/footer');
	}

	public function getUsersAjax()
	{
		$start  = $this->input->post('start');
		$length = $this->input->post('length');
		$draw   = $this->input->post('draw');
		$search = $this->input->post('search')['value'];

		$usersData     = $this->users_model->getUsers($search, $length, $start, false);
		$totalCount    = $this->users_model->getUsers('', null, null, true);
		$filteredCount = $this->users_model->getUsers($search, null, null, true);

		$data = [];
		foreach ($usersData as $index => $user) {
			$img = '<div class="row-img"><img src="' . base_url() . 'assets/application/avatar.png" class="img-thumbnail" alt="' . $user->fullName . '"></div>';

			if ($user->profileImage && $_SERVER['SERVER_NAME'] != 'localhost') {
				$url = is_remote_file_exists(generateSignedUrl('uploads/users/' . $user->profileImage));
				$image_url = generateSignedUrl('uploads/users/' . $user->profileImage);
				if ($url) {
					$img = '<div class="row-img img-zoom"><img src="' . $image_url . '" class="img-fluid" alt="' . $user->profileImage . '"></div>';
				}
			}

			$status = ($user->status == 1) ? '<span class="text-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("active") . '</span>' : '<span class="text-danger"><i class="fa fa-times-circle"></i> ' . $this->lang->line("banned") . '</span>';

			$userType = $this->global_model->getItem('user_types', 'id', $user->user_type, 'user_type');

			$ct = $start + $index + 1; // or any unique counter

			$actionHtml = $this->load->view('users/user_action', [
				'user' => $user,
				'ct' => $ct
			], TRUE);

			$data[] = [
				$img,
				decodeHtmlEntity(ucfirst($user->fullName)),
				$user->username,
				$user->email,
				$status,
				$userType,
				date('d-m-Y', strtotime($user->registerDate)),
				$actionHtml
			];
		}

		$output = [
			"draw" => intval($draw),
			"recordsTotal" => $totalCount,
			"recordsFiltered" => $filteredCount,
			"data" => $data
		];

		header('Content-Type: application/json');
		echo json_encode($output);
		exit;
	}

	public function createUser()
	{
		$data['activedrop'] = 'users';
		$data['activemenu'] = 'newuser';
		$data['title'] = $this->lang->line('new_user');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$user = $this->global_model->getSingleRow('users', ['id' => $this->user_id], ['user_type', 'created_by']);  // safer to get entire row once

		if ( in_array($user->user_type,getCustomerAndCustomTypeIds()) ) {

			if ($this->users_model->isCustomUser($this->user_id)) {
				$getUserCreatedBy = $user->created_by;
				$data['user_types'] = $this->global_model->RetreiveData('user_types', ['id <>' => 1, 'status' => 1, 'is_custom_role' => 1, 'created_by' => $getUserCreatedBy]);
			} else {
				$data['user_types'] = $this->global_model->RetreiveData('user_types', ['id <>' => 1, 'status' => 1, 'is_custom_role' => 1, 'created_by' => $this->user_id]);
			}

			// Step 1: Get warehouse IDs the user has access to
			$warehouseAccess = $this->db->select('warehouse_id')
				->where('user_id', $this->user_id)
				->get('warehouse_access')
				->result_array();

			// Step 2: Extract only the warehouse_id values into a flat array
			$warehouseIds = array_column($warehouseAccess, 'warehouse_id');

			// Step 3: Use the flat array in the WHERE IN clause
			if (!empty($warehouseIds)) {
				$this->db->where_in('id', $warehouseIds);
				$data['warehouses'] = $this->db->get('warehouses')->result();
			}
		} else {
			$this->db->where('id !=', 1);
			$this->db->where('status', 1);
			$this->db->where('is_custom_role IS NULL', null, false);
			$this->db->or_where('is_custom_role', 0);

			$data['user_types'] = $this->db->get('user_types')->result();
			$data['warehouses'] = $this->global_model->RetreiveData('warehouses', '');
		}

		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/create', $data);
		$this->load->view('inc/footer');
	}

	//SAVE NEW USER TYPE -- NEW USER PAGE
	public function saveNewUserType()
	{

		$user = $this->global_model->getSingleRow('users', ['id' => $this->user_id], ['user_type']);  // safer to get entire row once
		$typ = array(
			'user_type' => $this->global_model->sanitizeString($this->input->post('newUserType')),
			'type_description' => $this->global_model->sanitizeString($this->input->post('newUserTypeDescription')),
			'warehouse_id' => $this->session->userdata('warehouseid'),
			'created_by' => $this->user_id,
		);

		if (in_array($user->user_type, getCustomRoleIds())) {
			$typ['is_custom_role'] = 1;
		} else {
			$typ['is_custom_role'] = 0;
		}

		//insert
		$this->db->insert('user_types', $typ);
		$result['rowId'] = $this->db->insert_id();

		echo json_encode($result);
	}

	public function saveUser()
	{

		// Form validation
		$this->form_validation->set_rules('newuser_username', 'Username', 'trim|required|is_unique[users.username]', array(
			'is_unique' => $this->lang->line('already_exists')
		));
		$this->form_validation->set_rules('newuser_email', 'Email', 'trim|required|valid_email|is_unique[users.email]', array(
			'is_unique' => $this->lang->line('already_exists')
		));
		$this->form_validation->set_rules('new_user_user_type', $this->lang->line('user_type'), 'trim|required');
		$this->form_validation->set_rules('new_user_warehouse[]', $this->lang->line('warehouse'), 'trim|required');

		// Array to store form data
		$data = array(
			'userFullname' => $this->global_model->sanitizeString($this->input->post('userFullname')),
			'new_user_user_type' => $this->global_model->sanitizeString($this->input->post('new_user_user_type')),
			'new_user_warehouse' => $this->input->post('new_user_warehouse'),
			'newuser_username' => $this->global_model->sanitizeString($this->input->post('newuser_username')),
			'newuser_email' => $this->global_model->sanitizeString($this->input->post('newuser_email')),
			'password1' => $this->input->post('newuser_password1'),
			'password2' => $this->input->post('newuser_password2')
		);

		if ($this->form_validation->run()) {
			// Check password match
			if ($data['password1'] != $data['password2']) {
				$this->session->set_flashdata('passwordError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('password_error') . '</div>');
				$this->session->set_flashdata('data', $data);
				redirect(base_url('user/createUser'));
			} else {
				$fileName    = NULL;
				if (!empty($_FILES['userImageFile']['name'])) {

					// UPLOAD THE FILE
					$fileName0 = $_FILES['userImageFile']['name'];
					$phrase    = substr(md5(uniqid(rand(), true)), 16, 16);

					// Get extension
					$ext = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);

					// File path
					$fileName    = $phrase . $ext;
					$destination = 'uploads/users/' . $fileName;

					$filePath    = $_FILES['userImageFile']['tmp_name']; // Image file from form upload

					upload_to_gcp($filePath, $destination);
				}

				// Hash Password
				$hashedPass      = password_hash($data['password1'], PASSWORD_DEFAULT);

				$warehouseData   = $this->input->post('new_user_warehouse');
				$warehouseString = is_array($warehouseData) ? implode(',', $warehouseData) : $warehouseData;

				$user = array(
					'fullName' => $data['userFullname'],
					'username' => $data['newuser_username'],
					'email' => $data['newuser_email'],
					'password' => $hashedPass,
					'profileImage' => $fileName,
					'status' => 1,
					'user_type' => $data['new_user_user_type'],
					'warehouse_id' => $warehouseString,
					'created_by' => $this->session->userdata('userid')
				);

				$this->db->insert('users', $user);
				$userId = $this->db->insert_id();

				if ($userId) {

					foreach ($data['new_user_warehouse'] as $warehouse_id) {
						$warehouse_access = array(
							'user_id' => $userId,
							'warehouse_id' => $warehouse_id,
						);
						$this->db->insert('warehouse_access', $warehouse_access);
					}

					// give permissions to customer
					$getTaskIds =  $this->global_model->getSingleRow('user_types', ['id' => $data['new_user_user_type']], 'role_permissions');

					if (!empty($getTaskIds->role_permissions)) {

						// Convert comma-separated string to array
						$taskIds = explode(',', $getTaskIds->role_permissions);

						foreach ($taskIds as $taskId) {
							$permissionData = [
								'user_id' => $userId, // make sure this is defined
								'task_id' => $taskId,
								'status'  => 1
							];

							$this->db->insert('user_permissions', $permissionData);
						}
					}
				}

				$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('new_user_added_success') . '</div>');
			}
		} else {
			$this->session->set_flashdata('errors', validation_errors());
			$this->session->set_flashdata('data', $data);
			redirect(base_url('user/createUser'));
		}

		redirect('users/list');
	}

	//EDIT USER
	public function editUser($id)
	{
		if (!$this->global_model->itemExist('users', 'id', $id)) {
			$this->session->set_flashdata('usernotexist', '<div class="alert alert-danger"> ' . $this->lang->line('user_not_exist') . '</div>');
			redirect('users');
		} else {

			$data['title'] = $this->lang->line('edit_user');
			$data['user']  = $this->db->where(['id' => $id])->get('users')->row();
			 
			$user = $this->global_model->getSingleRow('users', ['id' => $this->user_id], ['user_type','created_by']);  // safer to get entire row once
			//=============
			if (in_array($user->user_type, getCustomerAndCustomTypeIds()) ) {

				if ($this->users_model->isCustomUser($this->user_id)) {
					$getUserCreatedBy = $user->created_by;
					$data['user_types'] = $this->global_model->RetreiveData('user_types', ['id <>' => 1, 'status' => 1, 'is_custom_role' => 1, 'created_by' => $getUserCreatedBy]);
				} else {
					$data['user_types'] = $this->global_model->RetreiveData('user_types', ['id <>' => 1, 'status' => 1, 'is_custom_role' => 1, 'created_by' => $this->user_id]);
				}

				// Step 1: Get warehouse IDs the user has access to
				$warehouseAccess = $this->db->select('warehouse_id')
					->where('user_id', $this->user_id)
					->get('warehouse_access')
					->result_array();

				// Step 2: Extract only the warehouse_id values into a flat array
				$warehouseIds = array_column($warehouseAccess, 'warehouse_id');

				// Step 3: Use the flat array in the WHERE IN clause
				if (!empty($warehouseIds)) {
					$this->db->where_in('id', $warehouseIds);
					$data['warehouses'] = $this->db->get('warehouses')->result();
				}
			} else {
				$this->db->where('id !=', 1);
				$this->db->where('status', 1);
				$this->db->where('is_custom_role IS NULL', null, false);
				$this->db->or_where('is_custom_role', 0);

				$data['user_types'] = $this->db->get('user_types')->result();
				$data['warehouses'] = $this->global_model->RetreiveData('warehouses', '');
			}
			//=============
			$accessData = $this->global_model->RetreiveData('warehouse_access', ['user_id' => $id]);
			$data['warehouse_ids'] = array_column($accessData, 'warehouse_id');  // this will be an array
			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('users/edit');
			$this->load->view('inc/footer');
		}
	}

	//ACTIVATE/DEACTIVATE USER
	public function activationAction()
	{
		$userId = $this->global_model->sanitizeString($this->input->post('userId'));
		$currentStatus = $this->global_model->getItem('users', 'id', $userId, 'status');
		if ($currentStatus == 0) {
			//if current status=0 ( banned ) => activate the user
			//by changing status to 1
			$status = 1;
			//$newaction reserved for the displaying the alert
			$newaction = $this->lang->line('activated');
		} else {
			//if current status=1 ( active ) => bann the user
			//by changing status to 0
			$status = 0;
			//$newaction reserved for the displaying the alert
			$newaction = $this->lang->line('banned');
		}
		$action = array(
			'status' => $status
		);
		$this->db->where(['id' => $userId])->update('users', $action);

		$this->session->set_flashdata('userbanned', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('user_successfully') . $newaction . '</div>');
		$result = 'action';
		echo json_encode($result);
	}

	public function bannedUsers()
	{
		$data['activedrop'] = 'users';
		$data['activemenu'] = 'banned';
		$data['title'] = $this->lang->line('banned_users');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id = $this->session->userdata('userid');
		$user = $this->global_model->getSingleRow('users', ['id' => $user_id], ['user_type']);

		$customTypeIds = [];
		// Step 1: Get custom role type IDs
		$customTypes = $this->global_model->RetreiveData('user_types', ['is_custom_role' => 1], 'id');
		if (!empty($customTypes)) {
			$customTypeIds = array_column($customTypes, 'id');
		}
		$con1 = in_array($user->user_type, getCustomerTypeIds());
		$this->db->select('users.*')
			->from('warehouse_access')
			->join('users', 'users.id = warehouse_access.user_id')
			->where('warehouse_access.warehouse_id', $warehouse_id)
			->where('users.user_type <>', 1)
			->where('users.status', 0);

		// If logged-in user is of type 10, filter only custom user types
		if ($user && $con1 && !empty($customTypeIds)) {
			$this->db->where_in('users.user_type', $customTypeIds);
		}
		$this->db->order_by('users.id', 'desc')
			->group_by('users.id');
		$query = $this->db->get();
		$data['users'] = $query->result();

		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/banned', $data);
		$this->load->view('inc/footer');
	}

	public function userroles()
	{

		$data['activedrop'] = 'users';
		$data['activemenu'] = 'roles';
		$data['title'] = $this->lang->line('user_permission');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id = $this->session->userdata('userid');
		$user = $this->global_model->getSingleRow('users', ['id' => $user_id], ['user_type']);
		$customTypeIds = [];

		// Step 1: Get custom role type IDs
		$customTypes = $this->global_model->RetreiveData('user_types', ['is_custom_role' => 1], 'id');
		if (!empty($customTypes)) {
			$customTypeIds = array_column($customTypes, 'id');
		}

		$con1 = in_array($user->user_type, getCustomerTypeIds());
		 
		$query = $this->db->select('users.id, users.user_type, fullName, username, user_types.user_type as role_name')
			->from('warehouse_access')
			->join('users', 'users.id = warehouse_access.user_id')
			->join('user_types', 'user_types.id = users.user_type')
			->where('warehouse_access.warehouse_id', $warehouse_id)
			->where('users.user_type <>', 1)
			->where('users.status', 1);
			
		// If logged-in user is of type 10, filter only custom user types
		if ($user && $con1) {
			$this->db->where_in('users.user_type', !empty($customTypeIds) ? $customTypeIds : [0]); // 0 as fallback to avoid empty array
		} else {
			$this->db->where_not_in('users.user_type', !empty($customTypeIds) ? $customTypeIds : [0]);
		}
		$this->db->order_by('users.id', 'desc')->group_by('users.id');

		$query = $this->db->get();
		$data['users'] = $query->result();
		$data['modules'] = $this->global_model->RetreiveData('application_modules', ['status' => 1]);

		if ($this->input->post('roles_users')) {
			$data['userId'] = $userIid = $this->global_model->sanitizeString($this->input->post('roles_users'));
			$userType = $this->global_model->getSingleRow('users', ['id' => $userIid], ['user_type']);

			if (in_array($userType->user_type, getCustomerAndCustomTypeIds())) {
				$data['modules'] = $this->global_model->RetreiveData('application_modules', ['status' => 1, 'for_customer' => 1]);
			}
		}

		if ($this->input->get('users_id_roles')) {
			$data['users_id_roles'] = $this->global_model->sanitizeString($this->input->get('users_id_roles'));
		}

		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/userroles', $data);
		$this->load->view('inc/footer');
	}

	//ADD USER PERMISSION
	public function addUserPermission()
	{
		$userId = $this->global_model->sanitizeString($this->input->post('user_id'));
		$taskId = $this->global_model->sanitizeString($this->input->post('task_id'));
		$permissionExist = $this->global_model->itemExistMultiConditions('user_permissions', ['user_id' => $userId, 'task_id' => $taskId]);
		$newaction = '';
		if ($permissionExist) {
			//If there was already a permission for the user to the task => update the permission
			$currentStatus = $this->global_model->getItemMultiConditions('user_permissions', ['user_id' => $userId, 'task_id' => $taskId], 'status');
			if ($currentStatus == 0) {
				$status = 1;
			} else {
				$status = 0;
			}
			$action = array(
				'status' => $status
			);
			$this->db->where(['user_id' => $userId, 'task_id' => $taskId])->update('user_permissions', $action);
			$newaction = $this->lang->line('permission_updated');
		} else {
			// Permission not exist before , so we should add it
			$user_permission = array(
				'user_id' => $userId,
				'task_id' => $taskId,
				'status' => 1
			);
			$this->db->insert('user_permissions', $user_permission);
			$newaction = $this->lang->line('permission_added');
		}
		$result = $newaction;
		echo json_encode($result);
	}

	//UPDATE EDITED USER
	public function update($id)
	{
		// ---------- 1. Validation ----------
		$this->form_validation->set_rules('edituserFullname', 'Full Name', 'trim|required');
		$this->form_validation->set_rules('edit_user_user_type', $this->lang->line('user_type'), 'trim|required');
		$this->form_validation->set_rules('edit_user_warehouse[]', $this->lang->line('warehouse'), 'trim|required');

		if (!$this->form_validation->run()) {
			$this->session->set_flashdata(
				'errors',
				'<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . validation_errors() . '</div>'
			);
			$this->session->set_flashdata('data', $this->input->post());
			return redirect(base_url('users/editUser/' . $id));
		}

		// ---------- 2. Collect Input ----------
		$fullname     = $this->global_model->sanitizeString($this->input->post('edituserFullname'));
		$userType     = $this->global_model->sanitizeString($this->input->post('edit_user_user_type'));
		$warehouses   = $this->input->post('edit_user_warehouse') ?? [];
		$warehouseStr = is_array($warehouses) ? implode(',', $warehouses) : $warehouses;

		$pass1 = $this->global_model->sanitizeString($this->input->post('edituser_password1'));
		$pass2 = $this->global_model->sanitizeString($this->input->post('edituser_password2'));

		// ---------- 3. Password Validation ----------
		if (!empty($pass1) && $pass1 !== $pass2) {
			$this->session->set_flashdata(
				'passwordError',
				'<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('password_error') . '</div>'
			);
			$this->session->set_flashdata('data', $this->input->post());
			return redirect(base_url('users/edit/' . $id));
		}

		// ---------- 4. Handle Profile Image ----------
		$fileName = $this->input->post('old_image');
		if (!empty($_FILES['edituserImageFile']['name'])) {
			$ext      = pathinfo($_FILES['edituserImageFile']['name'], PATHINFO_EXTENSION);
			$fileName = substr(md5(uniqid(rand(), true)), 16, 16) . '.' . $ext;

			$destination = 'uploads/users/' . $fileName;
			$filePath    = $_FILES['edituserImageFile']['tmp_name'];

			upload_to_gcp($filePath, $destination);
		}

		// ---------- 5. Build User Update ----------
		$userUpdateData = [
			'fullName'     => $fullname,
			'profileImage' => $fileName,
			'status'       => 1,
			'warehouse_id' => $warehouseStr,
			'user_type'    => $userType
		];
		if (!empty($pass1)) {
			$userUpdateData['password'] = password_hash($pass1, PASSWORD_DEFAULT);
		}

		// ---------- 6. Sync Warehouses ----------
		if (!empty($warehouses)) {
			$this->db->where('user_id', $id)->delete('warehouse_access');
			$warehouseRows = array_map(fn($w) => ['user_id' => $id, 'warehouse_id' => $w], $warehouses);
			$this->db->insert_batch('warehouse_access', $warehouseRows);
		}

		// ---------- 7. Update User ----------
		$updated = $this->db->where('id', $id)->update('users', $userUpdateData);

		// ---------- 8. Update Permissions ----------
		$getTaskIds =  $this->global_model->getSingleRow('user_types', ['id' => $userType], 'role_permissions');
		if (!empty($getTaskIds->role_permissions)) {
			// Convert comma-separated string to array
			$taskIds = explode(',', $getTaskIds->role_permissions);
			foreach ($taskIds as $taskId) {
				$permissionData = ['user_id' => $id, 'task_id' => $taskId, 'status'  => 1];
				$this->db->insert('user_permissions', $permissionData);
			}
		}
		// -------------------------------------------

		if ($updated) {
			$this->session->set_flashdata(
				'editsuccess',
				'<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('user_update_success') . '</div>'
			);
			redirect('users/list');
		} else {
			$this->session->set_flashdata(
				'editerror',
				'<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line('user_update_failure') . '</div>'
			);
			redirect(base_url('users/editUser/' . $id));
		}
	}

	public function delete_user()
	{
		$this->db->where('id', $this->input->post('userid'))->delete('users');
		$this->db->where('user_id', $this->input->post('userid'))->delete('warehouse_access');
		echo json_encode(["success" => true]);
	}

	public function fetch_user()
	{
		$products = $this->db->where('client_id', $this->input->post('product_id'))->get('products')->result_array();
		echo json_encode(['success' => true, 'products' => $products]);
	}

	public function typesUsers()
	{
		$data['activedrop'] = 'users';
		$data['activemenu'] = 'types';
		$data['title'] = $this->lang->line('user_roles');
		$user = $this->global_model->getSingleRow('users', ['id' => $this->user_id], ['user_type']);  // safer to get entire row once

		if (in_array($user->user_type, getCustomerAndCustomTypeIds())) {  
			$data['user_types'] = $this->global_model->RetreiveData('user_types', ['is_custom_role' => 1, 'created_by' => $this->user_id]);
		} else {echo 'elseeeeeee'; exit;
			$data['user_types'] = $this->db
				->group_start()
				->where('is_custom_role', NULL)
				->or_where('is_custom_role', 0)
				->group_end()
				->get('user_types')
				->result();
		}
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/types', $data);
		$this->load->view('inc/footer');
	}

	public function typeUserEdit($id)
	{
		$data['user_type'] = $this->db->where(['id' => $id])->get('user_types')->row();
		$data['title'] = $this->lang->line('edit_user_type');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/editUserType');
		$this->load->view('inc/footer');
	}

	public function updateUserType()
	{
		$id   = $this->global_model->sanitizeString($this->input->post('catId'));
		$data = array(
			'user_type' => $this->global_model->sanitizeString($this->input->post('user_type')),
			'status'    => $this->global_model->sanitizeString($this->input->post('status'))
		);

		$this->db->where(['id' => $id])->update('user_types', $data);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('user_type_updated_success') . '</div>');

		redirect('users/types');
	}

	public function delete_user_type()
	{
		$this->db->where('id', $this->input->post('type_id'))->delete('user_types');
		echo json_encode(["success" => true]);
	}

	public function permission_module()
	{
		$data['activedrop'] = 'users';
		$data['activemenu']     = 'roles';
		$data['title']          = $this->lang->line('permission_module');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['modules']        = $this->global_model->RetreiveData('application_modules');

		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/permission_module', $data);
		$this->load->view('inc/footer');
	}

	public function permission_module_edit($id)
	{
		$data['activedrop'] = 'users';
		$data['activemenu']     = 'roles';
		$data['title']          = $this->lang->line('permission_module');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['module']         = $this->global_model->RetreiveRow('application_modules', ['id' => $id]);
		$data['module_tasks']   = $this->global_model->RetreiveData('module_tasks', ['module_id' => $id]);

		$this->load->view('inc/header');
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('users/permission_module_edit', $data);
		$this->load->view('inc/footer');
	}

	public function update_task()
	{
		$module_id   = $this->global_model->sanitizeString($this->input->post('module_id'));
		$id   = $this->global_model->sanitizeString($this->input->post('task_id'));
		$data = array(
			'task_name' => $this->global_model->sanitizeString($this->input->post('task_name')),
			'status'    => $this->global_model->sanitizeString($this->input->post('task_status'))
		);

		$this->db->where(['id' => $id])->update('module_tasks', $data);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('module_updated_success') . '</div>');

		redirect('permission/module/edit/' . $module_id);
	}

	public function update_module()
	{
		$module_id   = $this->global_model->sanitizeString($this->input->post('module_id'));

		$data = array(
			'module_name' => $this->global_model->sanitizeString($this->input->post('module_name')),
			'status' => $this->global_model->sanitizeString($this->input->post('module_status')),
			'for_customer' => $this->global_model->sanitizeString($this->input->post('for_customer'))
		);

		$this->db->where(['id' => $module_id])->update('application_modules', $data);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('module_updated_success') . '</div>');

		redirect('permission/module/edit/' . $module_id);
	}

	// View USER
	public function viewUser($id)
	{
		if (!$this->global_model->itemExist('users', 'id', $id)) {
			$this->session->set_flashdata('usernotexist', '<div class="alert alert-danger"> ' . $this->lang->line('user_not_exist') . '</div>');
			redirect('users');
		} else {

			$data['title'] = $this->lang->line('edit_user');
			$data['user'] = $this->db->where(['id' => $id])->get('users')->row();
			$data['user_types'] = $this->global_model->RetreiveData('user_types', ['id <>' => 1]);
			$data['warehouses'] = $this->global_model->RetreiveData('warehouses', '');

			$accessData = $this->global_model->RetreiveData('warehouse_access', ['user_id' => $id]);
			$data['warehouse_ids'] = array_column($accessData, 'warehouse_id');  // this will be an array

			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('users/view_user');
			$this->load->view('inc/footer');
		}
	}

	public function getCustomUsersAjax($id)
	{
		$start  = $this->input->post('start');
		$length = $this->input->post('length');
		$draw   = $this->input->post('draw');
		$search = $this->input->post('search')['value'];

		$usersData     = $this->users_model->getCustomUsers($id, $search, $length, $start, false);
		$totalCount    = $this->users_model->getCustomUsers($id, '', null, null, true);
		$filteredCount = $this->users_model->getCustomUsers($id, $search, null, null, true);

		$data = [];
		foreach ($usersData as $index => $user) {
			$img = '<div class="row-img"><img src="' . base_url() . 'assets/application/avatar.png" class="img-thumbnail" alt="' . $user->fullName . '"></div>';


			if ($user->profileImage && $_SERVER['SERVER_NAME'] != 'localhost') {

				$url = is_remote_file_exists(generateSignedUrl('uploads/users/' . $user->profileImage));
				$image_url = generateSignedUrl('uploads/users/' . $user->profileImage);
				if ($url) {
					$img = '<div class="row-img img-zoom"><img src="' . $image_url . '" class="img-fluid" alt="' . $user->profileImage . '"></div>';
				}
			}

			$status = ($user->status == 1) ? '<span class="text-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("active") . '</span>' : '<span class="text-danger"><i class="fa fa-times-circle"></i> ' . $this->lang->line("banned") . '</span>';

			$userType = $this->global_model->getItem('user_types', 'id', $user->user_type, 'user_type');

			$ct = $start + $index + 1; // or any unique counter

			$actionHtml = $this->load->view('users/user_action', [
				'user' => $user,
				'ct' => $ct
			], TRUE);

			$data[] = [
				$img,
				decodeHtmlEntity(trim(ucfirst($user->fullName))),
				$user->username,
				$user->email,
				$status,
				$userType,
				date('d-m-Y', strtotime($user->registerDate)),
				//$actionHtml
			];
		}

		$output = [
			"draw" => intval($draw),
			"recordsTotal" => $totalCount,
			"recordsFiltered" => $filteredCount,
			"data" => $data
		];

		header('Content-Type: application/json');
		echo json_encode($output);
		exit;
	}
}
