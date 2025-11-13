<?php
class Users_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function login($email, $password)
	{
		$logged = FALSE;
		$username = '';
		$name = '';
		$userId = '';
		$userType = '';
		$query = $this->db->get_where('users', array('email' => $email));

		if ($row  = $query->row()) {
			if (password_verify($password, $row->password)) {
				$logged = TRUE;
				$username = $row->username;
				$name = $row->fullName;
				$userId = $row->id;
				$userType = $row->user_type;
			}
		}
		$userData = array(
			'username' => $username,
			'name' => $name,
			'userId' => $userId,
			'userType' => $userType,
			'logged' => $logged
		);
		return $userData;
	}

	// Staff login function
	public function staff_login($email, $password)
	{

		$logged   = FALSE;
		$username = '';
		$name     = '';
		$userId   = '';
		$userType = '';

		$this->db->where('is_custom_role', 1);
		$this->db->or_where_in('id', [7, 8]);
		$customRoles = $this->db->get('user_types')->result();

		$customRoleIds = [];
		if (!empty($customRoles)) {
			$customRoleIds = array_column($customRoles, 'id');
		}

		// Corrected Query: Apply where_in before executing the query
		$this->db->where('email', $email);
		$this->db->where_in('user_type', $customRoleIds);
		$query = $this->db->get('users');

		if ($query->num_rows() > 0) {
			$row = $query->row();
			if ($row->status == 0) {
				echo json_encode([
					'status'  => false,
					'message' => 'Your account has been blocked. Please contact the admin.'
				]);
				exit;
			}

			if (password_verify($password, $row->password)) {
				$logged   = TRUE;
				$username = $row->username;
				$name     = $row->fullName;
				$userId   = $row->id;
				$userType = $row->user_type;
			} else {
				echo json_encode([
					'status' => false,
					'message' => 'Invalid password'
				]);
				exit;
			}
		} else {
			echo json_encode([
				'status' => false,
				'message' => 'Invalid email'
			]);
			exit;
		}

		$api_key = $this->generate_api_key($userId);

		return array(
			'username' => $username,
			'name'     => $name,
			'userId'   => $userId,
			'userType' => $userType,
			'logged'   => $logged,
			'token'    => $api_key
		);
	}

	public function generate_api_key($user_id)
	{
		$api_key = bin2hex(random_bytes(32)); // Generate a random 64-character API key
		$this->db->where('id', $user_id);
		$this->db->update('users', ['api_key' => $api_key]);
		return $api_key;
	}

	public function get_user_by_api_key($api_key)
	{
		return $this->db->get_where('users', ['api_key' => $api_key])->row();
	}

	public function get_store_n_pickPack_agents_of_warehouse_old()
	{
		$this->db->select('id, user_type, fullName, username');
		$this->db->from('users');
		$this->db->where_in('users.user_type', [7, 8]);
		$this->db->join('warehouse_access', 'warehouse_access.user_id = users.id');
		$this->db->where(['warehouse_access.warehouse_id' => $this->session->userdata('warehouseid'), 'status' => 1]); // Check warehouse access
		$this->db->group_by('users.id');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_store_n_pickPack_agents_of_warehouse()
	{
		$getAgentTypeIds = getAgentTypeIds();
		$this->db->select('users.id, users.user_type, users.fullName, users.username');
		$this->db->from('users'); // ✅ make sure FROM is set
		$this->db->join('warehouse_access', 'warehouse_access.user_id = users.id');
		$this->db->where_in('users.user_type', $getAgentTypeIds);
		$this->db->where('warehouse_access.warehouse_id', $this->session->userdata('warehouseid'));
		$this->db->where('users.status', 1); // ✅ qualify status
		$this->db->group_by('users.id');

		$query = $this->db->get();
		return $query->result();
	}

	public function get_customers_of_warehouse()
	{
		$user_id = $this->session->userdata('userid');
		$user = $this->global_model->getSingleRow(
			'users',
			['id' => $user_id],
			['user_type', 'created_by']
		);

        $customerTypeIds = getCustomerTypeIds();
        $customRoleIds   = getCustomRoleIds();
        $nonCustomerSuperType = getNonCustomerNonCustomRoleIds();

        $isCustomer      = $user && in_array($user->user_type, $customerTypeIds);
        $isCustomRole    = $user && in_array($user->user_type, $customRoleIds);
        $isAdminLike     = $user && in_array($user->user_type, $nonCustomerSuperType);

        // We only want to list CUSTOMERS in this dropdown
        $customerRoleIds = getCustomerAndSuperRoleTypeIds();

		$this->db->select('users.id, users.user_type, users.fullName, users.username');
		$this->db->from('users');   // ✅ ensure FROM exists
		$this->db->join('warehouse_access', 'warehouse_access.user_id = users.id');
		$this->db->where([
			'warehouse_access.warehouse_id' => $this->session->userdata('warehouseid'),
			'users.status' => 1
		]);

        if ($isCustomer) {
            // If logged-in user is a customer, only allow selecting themselves
            $this->db->where('users.id', $user_id);
        } else {
            // For logistic agents (custom roles) and admin-like roles,
            // show ALL customers for this warehouse
            if (!empty($customerRoleIds)) {
                $this->db->where_in('users.user_type', $customerRoleIds);
            } else {
                // fallback to avoid "No tables used"
                $this->db->where('users.user_type IS NOT NULL', null, false);
            }
        }

		$this->db->group_by('users.id');
		$query = $this->db->get();

		return $query->result();
	}

	public function get_customers_by_warehouse($w_id, $u_id = '')
	{

		$user_id = $u_id;
		$user = $this->global_model->getSingleRow(
			'users',
			['id' => $user_id],
			['user_type', 'created_by']
		);

		$getCustomerNCustomeType = array_merge(getCustomerTypeIds(), getCustomRoleIds());
		$getCustomerType = getCustomerTypeIds();
		
		if ($user) {
			$con1 = in_array($user->user_type, $getCustomerType);
			$con2 = in_array($user->user_type, $getCustomerNCustomeType);
		}
		
		$roleIds = getCustomerAndSuperRoleTypeIds();

		$this->db->select('users.id, users.user_type, users.fullName, users.username');
		$this->db->from('users');   // ✅ ensure FROM exists
		$this->db->join('warehouse_access', 'warehouse_access.user_id = users.id');
		$this->db->where([
			'warehouse_access.warehouse_id' => $w_id,
			'users.status' => 1
		]);

		if ($user && $con1) {
			$this->db->where('users.id', $user_id);
		} else if ($user && $con2) {
			$this->db->where('users.id', $user->created_by);
		} else {

			if (!empty($roleIds)) {
				$this->db->where_in('users.user_type', $roleIds);
			} else {
				// fallback to avoid "No tables used"
				$this->db->where('users.user_type IS NOT NULL', null, false);
			}
		}

		$this->db->group_by('users.id');
		$query = $this->db->get();

		return $query->result();
	}

	public function get_customers_in_array()
	{
		$query = $this->db->select('id, user_type, fullName, username')
			->from('warehouse_access')
			->join('users', 'users.id = warehouse_access.user_id')
			->where('warehouse_access.warehouse_id', $this->session->userdata('warehouseid'))
			->where('users.status', 1)
			->where('users.user_type', 10)
			->group_by('users.id')
			->get();
		return $query->result_array();
	}

	public function getAllUsers()
	{
		$query = $this->db->select('id, user_type, fullName, username, profileImage, email, status, registerDate')
			->from('warehouse_access')
			->join('users', 'users.id = warehouse_access.user_id')
			->where('warehouse_access.warehouse_id', $this->session->userdata('warehouseid'))
			->where('users.user_type <>', 1)
			->where('users.status', 1)
			->group_by('users.id')
			->get();
		return $query->result();
	}

	function isCustomUser($userId)
	{
		// Step 1: Get the user's role type ID
		$user = $this->global_model->getSingleRow('users', ['id' => $userId],  'user_type');

		if (!$user) {
			return false; // User not found
		}

		// Step 2: Get all custom role type IDs from user_types table
		$customTypeIds = [];
		$customTypes = $this->global_model->RetreiveData('user_types', ['is_custom_role' => 1], 'id');

		if (!empty($customTypes)) {
			$customTypeIds = array_column($customTypes, 'id');
		}

		// Step 3: Check if the user's role type is in the custom role types
		return in_array($user->user_type, $customTypeIds);
	}

	public function getCustomUsers($user_id, $search = '', $limit = null, $offset = null, $countOnly = false)
	{

		$this->db->select('users.id, users.user_type, users.fullName, users.username, users.profileImage, users.email, users.status, users.registerDate')
			->from('warehouse_access')
			->join('users', 'users.id = warehouse_access.user_id')
			->where('warehouse_access.warehouse_id', $this->session->userdata('warehouseid'))
			->where('users.status', 1);
		$this->db->where('created_by', $user_id);

		// Search filter
		if (!empty($search)) {
			$this->db->group_start()
				->like('users.username', $search)
				->or_like('users.email', $search)
				->group_end();
		}
		$this->db->group_by('users.id');
		$this->db->order_by('users.id', 'desc');
		if ($countOnly) {
			return $this->db->count_all_results();
		}
		if ($limit !== null && $offset !== null) {
			$this->db->limit($limit, $offset);
		}
		$query = $this->db->get();
		return $query->result();
	}

	public function getAllBlockUsers()
	{

		$user_id = $this->session->userdata('userid');
		$user = $this->global_model->getSingleRow('users', ['id' => $user_id], ['user_type', 'created_by']);
		$customTypeIds = [];
		// Step 1: Get custom role type IDs
		$customTypes = $this->global_model->RetreiveData('user_types', ['is_custom_role' => 1], 'id');
		if (!empty($customTypes)) {
			$customTypeIds = array_column($customTypes, 'id');
		}
		$firstCondition = in_array($user->user_type, getCustomRoleIds());
		$secondCondition = in_array($user->user_type, getCustomerTypeIds());
		$this->db->select('users.id, users.user_type, users.fullName, users.username, users.profileImage, users.email, users.status, users.registerDate')
			->from('warehouse_access')
			->join('users', 'users.id = warehouse_access.user_id')
			->where('warehouse_access.warehouse_id', $this->session->userdata('warehouseid'))
			->where('users.user_type <>', 1)
			->where('users.status', 0);

		if ($user && $firstCondition) {
			$this->db->where_in('created_by', [$user_id, $user->created_by]);
		} else if ($user && $secondCondition) {
			$this->db->where('created_by', $user_id);
		} else {
			$this->db->where_not_in('users.user_type', !empty($customTypeIds) ? $customTypeIds : [0]);
		}
		$this->db->group_by('users.id');
		return $this->db->count_all_results();
	}

	// ===================================================
	public function getUsers($search = '', $limit = null, $offset = null, $countOnly = false)
	{
		$user_id = (int)$this->session->userdata('userid');
		$warehouse_id = (int)$this->session->userdata('warehouseid');

		// Fetch logged-in user details
		$user = $this->global_model->getSingleRow('users', ['id' => $user_id], ['user_type', 'created_by']);
		if ($user) {
			$user_type = (int)$user->user_type;
			$customRoles = array_map('intval', getCustomRoleIds());
			$customerTypes = array_map('intval', getCustomerTypeIds());

			$checkFirst = in_array($user_type, $customRoles);
			$checkSecond = in_array($user_type, $customerTypes);
		}
		// Get custom role type IDs
		$customTypeIds = [];
		$customTypes = $this->global_model->RetreiveData('user_types', ['is_custom_role' => 1], 'id');
		if (!empty($customTypes)) {
			$customTypeIds = array_column($customTypes, 'id');
		}

        // Get customer user IDs first (before building main query)
        $customerUserIds = [];
        if ($user && !$checkFirst && !$checkSecond) {
            // Only for super admin and other admin roles
            $customerTypeIds = array_map('intval', getCustomerTypeIds());
            if (!empty($customerTypeIds)) {
                $this->db->select('u.id');
                $this->db->from('users u');
                $this->db->where_in('u.user_type', $customerTypeIds);
                $customerUserIds = $this->db->get()->result_array();
                $customerUserIds = array_column($customerUserIds, 'id');
            }
        }

        // Base query - Super admin can see all users (with restrictions below), others are filtered by warehouse access
		if ($countOnly) {
			$this->db->select('COUNT(DISTINCT users.id) as total_count', false);
		} else {
			$this->db->select('users.id, users.user_type, users.fullName, users.username, users.profileImage, users.email, users.status, users.registerDate');
		}

		// All users should be scoped to current warehouse
		$this->db->from('warehouse_access')
            ->join('users', 'users.id = warehouse_access.user_id')
			->where('warehouse_access.warehouse_id', $warehouse_id)
			->where('users.user_type <>', 1) // Exclude super admin
			->where('users.status', 1);

		// Role-based filtering
		if ($user) {
            if ($checkFirst) {
				// Custom role → can see users created by them OR their parent
				$this->db->where_in('users.created_by', [$user_id, (int)$user->created_by]);
			} elseif ($checkSecond) {
				// Customer type → same rule (self + parent)
				$this->db->where_in('users.created_by', [$user_id]);
			} else {
                // Super admin and other admin roles
                // Additional restriction for Super Admin: do NOT show users created by any Customer Admin
                if (!empty($customerUserIds)) {
                    $this->db->where_not_in('users.created_by', $customerUserIds);
                }
			}
		} else {
			// If no user found in DB → fallback to show all non-custom users
			$this->db->where_not_in('users.user_type', !empty($customTypeIds) ? $customTypeIds : [0]);
		}

		// Search filter
		if (!empty($search)) {
			$this->db->group_start()
				->like('users.username', $search)
				->or_like('users.email', $search)
				->group_end();
		}

		// Return count
		if ($countOnly) {
			$query = $this->db->get();
			return (int)$query->row()->total_count;
		}

		// Final result query
		$this->db->group_by('users.id');
		$this->db->order_by('users.id', 'desc');

		if ($limit !== null && $offset !== null) {
			$this->db->limit($limit, $offset);
		}

		$query = $this->db->get();

		return $query->result();
	}
}
