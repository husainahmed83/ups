<?php
class Global_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->database();
	}

	//SANITIZE THE SQL REQUEST
	public function sanitizeString($value = '')
	{
		if (!is_string($value)) {
			return '';
		}

		$value = trim($value);
		$value = strtr($value, array_flip(get_html_translation_table(HTML_ENTITIES, ENT_QUOTES, 'UTF-8')));
		$value = strip_tags($value);
		$value = mysqli_real_escape_string($this->get_mysqli(), $value);
		$value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');

		return $value;
	}

	//SET DATE FORMAT
	public function setDateFormat($date, $format)
	{

		if ($format == 'mm-dd-yyyy') {
			return date('m-d-Y', strtotime($date));
		} elseif ($format == 'dd-mm-yyyy') {
			return date('d-m-Y', strtotime($date));
		} elseif ($format == 'mm/dd/yyyy') {
			return date('m/d/Y', strtotime($date));
		} elseif ($format == 'dd/mm/yyyy') {
			return date('d/m/Y', strtotime($date));
		} elseif ($format == 'yyyy-mm-dd') {
			return date('Y-m-d', strtotime($date));
		} elseif ($format == 'yyyy/mm/dd') {
			return date('Y/m/d', strtotime($date));
		} else {
			return date('d-m-Y', strtotime($date));
		}
	}


	public function setNumberFormat($number)
	{
		$result = "";
		$decimals = 0;
		$strdecimals = $this->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'decimalDigits');

		if ($strdecimals == '') {
			$decimals = 0;
		} else {
			$decimals = $strdecimals;
		}

		$useSeperator = $this->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'useThSep');
		$seperator = $this->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'thSepChar');

		if ($useSeperator == 1) {
			if ($seperator == 1) {
				$result = number_format((float)$number, $decimals, '.', ' ');
			} elseif ($seperator == 2) {
				$result = number_format((float)$number, $decimals, '.', ',');
			} else {
				$result = number_format((float)$number, $decimals, '.', '');
			}
		} else {
			$result = number_format((float)$number, $decimals, '.', '');
		}

		return $result;
	}


	public function setNumberFormatWithoutDecimals($number)
	{
		$result = "";
		$decimals = 0;
		$useSeperator = $this->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'useThSep');
		$seperator = $this->getItem('settings', 'warehouseId', $this->session->userdata('warehouseid'), 'thSepChar');
		if ($useSeperator == 1) {
			if ($seperator == 1) {
				$result = number_format($number, $decimals, '.', ' ');
			} elseif ($seperator == 2) {
				$result = number_format($number, $decimals, '.', ',');
			} else {
				$result = number_format($number, $decimals, '.', '');
			}
		} else {
			$result = number_format($number, $decimals, '.', '');
		}

		return $result;
	}

	// TIME ZONE LIST
	function timezone_list()
	{
		$time_Zones_arr = array();
		$live_timestamp = time();
		foreach (timezone_identifiers_list() as $key => $zone) {
			date_default_timezone_set($zone);
			$time_Zones_arr[$key]['zone'] = $zone;
			$time_Zones_arr[$key]['diff_from_GMT'] = 'UTC/GMT ' . date('P', $live_timestamp);
		}
		return $time_Zones_arr;
	}

	public function get_mysqli()
	{
		$db = (array)get_instance()->db;
		return mysqli_connect($db['hostname'], $db['username'], $db['password'], $db['database']);
	}

	// EMAIL FORMAT VALIDATION
	public function validateEmail($email)
	{
		if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	//TEST SMTP CONNECTION
	public function testSmtpConnection($smtpServer)
	{
		$f = fsockopen($smtpServer, 25);
		if ($f !== false) {
			$res = fread($f, 1024);
			if (strlen($res) > 0 && strpos($res, '220') === 0) {
				return "true";
			} else {
				//return "Error: " . $res ;
				throw new Exception("Error: " . $res);
			}
		}
		fwrite($f, 'QUIT' . "\r\n");
		fclose($f);
	}

	public function send()
	{
		// Load PHPMailer library
		$this->load->library('phpmailer_lib');

		// PHPMailer object
		$mail = $this->phpmailer_lib->load();

		// SMTP configuration
		$mail->SMTPDebug = 4;
		$mail->isSMTP();
		$mail->Host     = 'mail.your-domain.com';
		$mail->SMTPAuth = true;
		$mail->Username = 'user-name@your-domain.com';
		$mail->Password = 'your-password';
		$mail->SMTPSecure = 'ssl';
		$mail->Port     = 465;  // change the port number if necessary

		$mail->mailer = "smtp";

		$mail->setFrom('user-name@your-domain.com', 'YOUR-NAME');
		$mail->addReplyTo('user-name@domain.com', 'YOUR-NAME');

		// Add a recipient
		$mail->addAddress('info@your-domain.com');

		// Add cc or bcc 
		$mail->addCC('info@your-domain.com');
		$mail->addBCC('info@your-domain.com');

		// Email subject
		$mail->Subject = 'Send Email via SMTP using PHPMailer in CodeIgniter';

		// Set email format to HTML
		$mail->isHTML(true);

		// Email body content
		$mailContent = "<h1>Send HTML Email using SMTP in CodeIgniter</h1>
            <p>This is a test email sending using SMTP mail server with PHPMailer.</p>";
		$mail->Body = $mailContent;

		// Send email
		if (!$mail->send()) {
			echo 'Message could not be sent.';
			echo 'Mailer Error: ' . $mail->ErrorInfo;
		} else {
			echo 'Message has been sent';
		}
	}

	function authSendEmail($smtpServer, $port, $timeout, $auth, $username, $password, $from, $namefrom, $to, $nameto, $subject, $message)
	{
		//SMTP + SERVER DETAILS
		/* * * * CONFIGURATION START * * * */
		$db = (array)get_instance()->db;
		$localhost = $db['hostname'];
		$newLine = "\r\n";
		/* * * * CONFIGURATION END * * * * */
		$output = '';
		//Connect to the host on the specified port
		$smtpConnect = fsockopen($smtpServer, $port, $errno, $errstr, $timeout);
		$smtpResponse = fgets($smtpConnect, 515);
		if (empty($smtpConnect)) {
			$output = "Failed to connect: $smtpResponse";
			return $output;
		} else {
			$logArray['connection'] = "Connected: $smtpResponse";
		}
		if ($auth) {
			//Request Auth Login
			fputs($smtpConnect, "AUTH LOGIN" . $newLine);
			$smtpResponse = fgets($smtpConnect, 515);
			$output = $output . "$smtpResponse";

			//Send username
			fputs($smtpConnect, base64_encode($username) . $newLine);
			$smtpResponse = fgets($smtpConnect, 515);
			$output = $output . "$smtpResponse";

			//Send password
			fputs($smtpConnect, base64_encode($password) . $newLine);
			$smtpResponse = fgets($smtpConnect, 515);
			$output = $output . "$smtpResponse";
		}
		//Say Hello to SMTP
		fputs($smtpConnect, "HELO " . $localhost . $newLine);
		$smtpResponse = fgets($smtpConnect, 515);
		$output = $output . "$smtpResponse";

		//Email From
		fputs($smtpConnect, "MAIL FROM: $from" . $newLine);
		$smtpResponse = fgets($smtpConnect, 515);
		$output = $output . "$smtpResponse";

		//Email To
		fputs($smtpConnect, "RCPT TO: $to" . $newLine);
		$smtpResponse = fgets($smtpConnect, 515);
		$output = $output . "$smtpResponse";

		//The Email
		fputs($smtpConnect, "DATA" . $newLine);
		$smtpResponse = fgets($smtpConnect, 515);
		$output = $output . "$smtpResponse";

		//Construct Headers
		$headers = "MIME-Version: 1.0" . $newLine;
		$headers .= "Content-type: text/html; charset=iso-8859-1" . $newLine;
		$headers .= "To: $nameto &lt;$to&gt;" . $newLine;
		$headers .= "From: $namefrom &lt;$from&gt;" . $newLine;

		fputs($smtpConnect, "To: $to\nFrom: $from\nSubject: $subject\n$headers\n\n$message\n.\n");
		$smtpResponse = fgets($smtpConnect, 515);
		$output = $output . "$smtpResponse";

		// Say Bye to SMTP
		fputs($smtpConnect, "QUIT" . $newLine);
		$smtpResponse = fgets($smtpConnect, 515);
		$output = $output . "$smtpResponse";

		return $output;
	}

	//CHECK IF AN SPECIFIC ITEM EXISTS
	public function itemExist($tableName, $itemId, $itemValue)
	{
		$this->db->where($itemId, $itemValue);
		if ($this->db->get($tableName)->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	//CHECK IF AN SPECIFIC ITEM EXISTS WITH CONDITION
	public function itemExistWithCondition($tableName, $itemId, $itemValue, $condition)
	{
		$this->db->where($itemId, $itemValue);
		$this->db->where($condition);
		if ($this->db->get($tableName)->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	//CHECK IF AN SPECIFIC ITEM EXISTS WITH CONDITION
	public function itemExistMultiConditions($tableName, $condition)
	{
		$this->db->where($condition);
		if ($this->db->get($tableName)->num_rows() > 0) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	//COUNT ITEMS IN A TABLE
	public function countItems($table, $conditionField = NULL, $conditionValue = NULL)
	{
		$this->db->select('*');
		$this->db->from($table);
		if ($conditionField != NULL) {
			$this->db->where($conditionField, $conditionValue);
		}
		return $this->db->count_all_results();
	}

	public function countItemsUser($table = 'users', $conditionField = NULL, $conditionValue = NULL)
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		$this->db->select('COUNT(DISTINCT users.id) as user_count');
		$this->db->from('warehouse_access');
		$this->db->join('users', 'users.id = warehouse_access.user_id');
		$this->db->where('warehouse_access.warehouse_id', $warehouse_id);
		if (!empty($conditionField) && $conditionValue !== NULL) {
			$this->db->where('users.' . $conditionField, $conditionValue);
		}
		$query = $this->db->get()->row_array();
		return $query['user_count'];
	}

	//COUNT ITEMS IN A TABLE WITH MULTIPLE CONDITIONS
	public function countItemsMultiConditions($table, $condition)
	{
		$this->db->select('*');
		$this->db->from($table);
		$this->db->where($condition);
		return $this->db->count_all_results();
	}

	// LOAD DATA FROM A TABLE
	public function RetreiveData($tableName, $multipleWhere = '', $orderBy = '')
	{
		$this->db->select("*");
		$this->db->from($tableName);
		if ($multipleWhere != '') {
			$this->db->where($multipleWhere);
		}
		if ($orderBy != '') {
			$this->db->order_by($orderBy, 'DESC');
		}
		$query = $this->db->get();
		if ($query->result()) {
			return $query->result();
		} else {
			return '';
		}
	}

	// LOAD DATA FROM A TABLE
	public function retrieveSelectedData($tableName, $fields = '*', $multipleWhere = [], $orderBy = '')
	{
		$this->db->select($fields);
		$this->db->from($tableName);
		if (!empty($multipleWhere)) {
			$this->db->where($multipleWhere);
		}
		if (!empty($orderBy)) {
			$this->db->order_by($orderBy, 'DESC');
		}
		$query = $this->db->get();
		return $query->num_rows() > 0 ? $query->result() : [];
	}

	// LOAD GROUPED DATA FROM A TABLE
	public function RetreiveGroupedData($tableName, $multipleWhere, $groupField)
	{
		$this->db->select("*");
		$this->db->from($tableName);
		if ($multipleWhere != '') {
			$this->db->where($multipleWhere);
		}
		$this->db->group_by($groupField);
		$query = $this->db->get();
		if ($query->result()) {
			return $query->result();
		} else {
			return '';
		}
	}

	// LOAD ORDERED DATA FROM A TABLE
	public function RetreiveOrderedData($tableName, $multipleWhere, $orderField, $orderFilter)
	{
		$this->db->select("*");
		$this->db->from($tableName);
		if ($multipleWhere != '') {
			$this->db->where($multipleWhere);
		}
		$this->db->order_by($orderField, $orderFilter);
		$query = $this->db->get();
		if ($query->result()) {
			return $query->result();
		} else {
			return '';
		}
	}
 
	// RETREIVE ROW FROM TABLE
	public function RetreiveRow($tableName, $condition)
	{
		$this->db->select("*");
		$this->db->from(strtolower($tableName));
		$this->db->where($condition);
		$query = $this->db->get();
		return ($query->row()) ? $query->row() : '';
	}

	// to load the data of a selected dropdown
	public function RetreiveSelectData($tableName)
	{
		$this->db->select("*");
		$this->db->from($tableName);
		$query = $this->db->get();
		return $query->result();
	}
	//Retreive item data
	public function getItem($table, $fieldId, $fieldValue, $searchField)
	{
		$this->db->select("*");
		$this->db->from(strtolower($table));
		$this->db->where($fieldId, $fieldValue);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return $row->$searchField;
		} else {
			return "";
		}
	}

	//Retreive item data with multiple conditions
	public function getItemMultiConditions($table, $conditions, $searchField)
	{
		$this->db->select("*");
		$this->db->from(strtolower($table));
		$this->db->where($conditions);
		$query = $this->db->get();
		if ($row  = $query->row()) {
			return $row->$searchField;
		} else {
			return "";
		}
	}

	// get last Id from a table
	public function getLastId($table, $idField)
	{
		$this->db->select_max($idField);
		$result = $this->db->get($table)->row();
		if ($result) {
			return $result->$idField;
		} else {
			return 0;
		}
	}
	public function getMinId($table, $idField)
	{
		$this->db->select_min($idField);
		$result = $this->db->get($table)->row();
		return $result->$idField;
	}

	public function defaultCurrency($warehouseId)
	{
		$this->db->select("*");
		$this->db->from('settings');
		$this->db->where('warehouseId', $warehouseId);
		$query = $this->db->get();
		$curr_id = 0;
		if ($row = $query->row()) {
			return ($this->getItem('currencies', 'id', $row->defaultCurrency, 'curr_symbol'));
		} else {
			return '$';
		}
	}

	public function emptyTable($table)
	{
		//$this->db->query("TRUNCATE " . strtolower($table));
		$this->db->truncate(strtolower($table));
		$this->db->query("ALTER TABLE " . strtolower($table) . " AUTO_INCREMENT = 1");
		//$result = $this->db->get();
		return $table . ' cleared';
	}

	public function insertData($sql)
	{
		$this->db->query($sql);
		return 'inserted';
	}

	public function getProductUnit($productId)
	{
		$productUnit = $this->getItem('products', 'product_id', $productId, 'product_unit');
		return ($this->getItem('measuring_units', 'id', $productUnit, 'code'));
	}

	public function isAdmin($user_id)
	{
		return ($this->getItem('users', 'id', $user_id, 'user_type') == 1) ? TRUE : FALSE;
	}

	public function isManager($user_id)
	{
		return ($this->getItem('users', 'id', $user_id, 'user_type') == 2) ? TRUE : FALSE;
	}

	public function hasWarehouseAccess($user_id, $warehouse_id)
	{
		return ($this->countItemsMultiConditions('warehouse_access', ['warehouse_id' => $warehouse_id, 'user_id' => $user_id]) > 0) ? TRUE : FALSE;
	}

	public function checkCustomerUsersPermission($user_id, $task_id)
	{

		if ($task_id == '91') {
			$task_id = 0;
		}

		$userRole = $this->getItem('users', 'id', $user_id, 'user_type');
		
		// First check user_permissions table (individual permissions)
		$individualPerm = $this->countItemsMultiConditions('user_permissions', [
			'user_id' => $user_id, 
			'task_id' => $task_id, 
			'status' => 1
		]);
		
		if ($individualPerm > 0) {
			return TRUE;
		}

		// Then check role_permissions (role-based permissions)
		$role_details = $this->RetreiveRow('user_types', ['id' => $userRole]);

		// role_permissions may be stored as CSV or JSON. Support both.
		$rawPerms = $role_details && isset($role_details->role_permissions) ? trim((string)$role_details->role_permissions) : '';
		$taskArray = [];
		if ($rawPerms !== '') {
			$firstChar = substr($rawPerms, 0, 1);
			$lastChar  = substr($rawPerms, -1);
			if ($firstChar === '[' && $lastChar === ']') {
				$decoded = json_decode($rawPerms, true);
				if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
					$taskArray = $decoded;
				}
			}
			if (empty($taskArray)) {
				// fallback: CSV list
				$taskArray = array_filter(array_map('trim', explode(',', $rawPerms)), function($v){ return $v !== ''; });
			}
		}

		// Normalize to string for reliable in_array comparison
		$taskArray = array_map(function($v){ return (string)$v; }, $taskArray);
		if (in_array((string)$task_id, $taskArray, true)) {
			return TRUE;
		}
		return FALSE;
	}

	public function isCustomUser($user_id)
	{
		$getRoleId = $this->getItem('users', 'id', $user_id, 'user_type');
		$checkCustomRole = $this->getItem('user_types', 'id', $getRoleId, 'is_custom_role');

		return ($checkCustomRole == 1) ? TRUE : FALSE;
	}

	public function hasTaskAccess($user_id, $task_id)
	{
		$getRoleId = $this->getItem('users', 'id', $user_id, 'user_type');
 
		if (in_array($getRoleId , getCustomRoleIds() )) {
			if ($task_id == '12') {
				$task_id = 0;
			}
		}

		if ($this->isCustomUser($user_id)) {
			// check if custom's user has permission
			return ($this->checkCustomerUsersPermission($user_id, $task_id));
		} else if (!$this->isAdmin($user_id)) {
			return ($this->countItemsMultiConditions('user_permissions', ['user_id' => $user_id, 'task_id' => $task_id, 'status' => 1]) > 0) ? TRUE : FALSE;
		} else {
			return TRUE;
		}
	}

	// pagination ====
	public function RetreiveOrderedDataPaginated($table, $where, $orderBy, $orderType, $limit, $offset)
	{
		$this->db->where($where);
		$this->db->order_by($orderBy, $orderType);
		$this->db->limit($limit, $offset);
		$query = $this->db->get($table);
		return $query->result();
	}

	public function CountData($table, $where = [])
	{
		if (!empty($where)) {
			$this->db->where($where);
		}
		return $this->db->count_all_results($table);
	}

	//Retreive item data
	public function getItemByOrder($table, $fieldId, $fieldValue, $searchField, $orderBy, $orderType)
	{
		$this->db->select("*");
		$this->db->from(strtolower($table));
		$this->db->where($fieldId, $fieldValue);
		$this->db->order_by($orderBy, $orderType);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return $row->$searchField;
		} else {
			return "";
		}
	}

	public function getSingleRow($tableName, $condition = [], $fields = '*')
	{
		// Normalize the table name and select fields
		$this->db->select($fields);
		$this->db->from(strtolower($tableName));

		// Apply condition if any
		if (!empty($condition)) {
			$this->db->where($condition);
		}
		// Execute and return one row
		$query = $this->db->get();
		return ($query->num_rows() > 0) ? $query->row() : '';
	}

	// 10/04/2025
	public function hasTaskAccessWithDetails($user_id, $task_id)
	{
		$this->db->select('user_permissions.*');
		$this->db->from('user_permissions');
		$this->db->join('users', 'users.id = user_permissions.user_id');
		$this->db->where('user_permissions.user_id', $user_id);
		$this->db->where('user_permissions.task_id', $task_id);
		$this->db->where('user_permissions.status', 1);
		$this->db->where_in('users.user_type', [1, 2, 3, 4, 5, 6, 9]);
		$query = $this->db->get();

		return ($query->num_rows() > 0) ? $query->row_array() : false;
	}

	public function get_barcodes_in_array($condition = [])
	{
		// Apply condition if any
		if (!empty($condition)) {
			$this->db->where($condition);
		}
		$query = $this->db->get('barcode_manage');
		return $query->result_array(); // returns an array of associative arrays
	}

	// LOAD ORDERED DATA FROM A TABLE
	public function getOrderedData($tableName, $multipleWhere, $orderField, $orderFilter)
	{
		$loggedUserId = $this->session->userdata('userid');
		$get_user_type = $this->db->where('id', $loggedUserId)->get('users')->row();
   
		if (in_array($get_user_type->user_type, getCustomRoleIds())) {
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$this->db->where_in('users.created_by', [$get_user_type->created_by, $loggedUserId]);
			$user_query = $this->db->get();
		} else {
			// Step 1: Get all custom user IDs
			$this->db->select('users.id');
			$this->db->from('users');
			$this->db->where('users.created_by', $loggedUserId);
			$user_query = $this->db->get();
		}

		$userIdsArr = $user_query->num_rows() > 0 ? array_column($user_query->result_array(), 'id') : [];
 
		if (in_array($get_user_type->user_type, getCustomRoleIds())) {  
			
			$userIdsArr = $user_query->num_rows() > 0 ? array_column($user_query->result_array(), 'id') : [];
			$userIdsArr = array_merge($userIdsArr, [$loggedUserId, $get_user_type->created_by, ADMIN_ID]);

		// } else if ($get_user_type->user_type == 10) { 
		} else if ( in_array($get_user_type->user_type, getCustomerTypeIds()) ) { 
			$userIdsArr = array_merge($userIdsArr, [$loggedUserId, ADMIN_ID]);
		}
 
		// Step 1: Get products for given users
		$orderIds = [];
		$getOrderIds = $this->db->select("order_id")
			->from('clientorders')
			->where_in('client_id', $loggedUserId)
			->get()
			->result_array();

		$orderIds = array_merge($orderIds, array_column($getOrderIds, 'order_id'));

		// Step 2: Main data fetch
		$this->db->select("*");
		$this->db->from($tableName);
		// Open main group ( … )
		$this->db->group_start();
		// Always apply multipleWhere conditions first
		if (!empty($multipleWhere)) {
			foreach ($multipleWhere as $key => $val) {
				$this->db->where($tableName . '.' . $key, $val);
			}
		}

		// Now start sub-group for ( created_by IN (...) OR order_id IN (...) )
		$this->db->group_start();
		if (!empty($userIdsArr)) {
			// $this->db->where_in($tableName . '.created_by', $userIdsArr);
			$this->db->where_in($tableName . '.client_id', $userIdsArr);
		}

		if (!empty($orderIds)) {
			$this->db->or_where_in($tableName . '.order_id', $orderIds);
		}

		$this->db->group_end(); // close ( created_by … OR order_id … )
		$this->db->group_end(); // close entire WHERE ( warehouse_id … AND ( … ) )
		$this->db->order_by($orderField, $orderFilter);

		$query = $this->db->get();

		// print_r($this->db->last_query()); exit; 
		return $query->num_rows() > 0 ? $query->result() : '';
	}
}
