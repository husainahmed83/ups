<?php
defined('BASEPATH') or exit('No direct script access allowed');

#[AllowDynamicProperties]
class Warehouse extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation', 'session']);
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model', 'transfer_model']);
		$this->lang->load('info', 'english');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	private function get_total_inventory_qty($warehouse_id, $user_id)
	{
		// Compute available stock = (SUM inventory inn - out) - reserved holds from inventory_tmp
		// Scope by warehouse and current user as client
		$sql = "
			SELECT
				IFNULL(SUM(i.inn), 0) - IFNULL(SUM(i.out_inv), 0)
				-
				(
					SELECT IFNULL(SUM(it.out_inv), 0) - IFNULL(SUM(it.inn), 0)
					FROM inventory_tmp it
					JOIN products p2 ON p2.product_id = it.product_id
					WHERE it.warehouse_id = ? AND p2.client_id = ?
				) AS available_qty
			FROM inventory i
			JOIN products p ON p.product_id = i.product_id
			WHERE i.warehouse_id = ? AND p.client_id = ?
		";
		$row = $this->db->query($sql, [$n = $warehouse_id, $user_id, $warehouse_id, $user_id])->row();
		return $row ? (float)$row->available_qty : 0;
	}

	public function index()
	{
		$this->load->driver('cache');
		// Handle warehouse selection
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$warhId = $this->global_model->sanitizeString($this->input->post('warhId'));
			$this->session->set_userdata('warehouseid', $warhId);
		} else {
			$warhId = $this->session->userdata('warehouseid');
		}

		$login_member = $this->session->userdata('userid');
		$loggedUserData = $this->global_model->getSingleRow('users', ['id' => $login_member], 'user_type');
		$user_type = $loggedUserData ? $loggedUserData->user_type : null;
		$is_admin_like = $user_type && in_array($user_type, getNonCustomerNonCustomRoleIds());
		// Define cache key uniquely using user + warehouse
		$cacheKey = "dashboard_stats_user_{$login_member}_warehouse_{$warhId}";
		$stats = $this->cache->file->get($cacheKey); // Try to get cached stats
		if ($stats === false) {
			$stats = $this->warehouse_model->getDashboardStats($warhId, $is_admin_like ? null : $login_member);
		}
 
		// Compute totals using addstock_request table per latest requirements
		// Total stock = SUM of all quantities recorded in addstock_request for this warehouse
		// (client-scoped for customers, aggregated for admins)
		if ($is_admin_like) {
			$tot_sql = "SELECT IFNULL(SUM(ar.quantity), 0) AS total_qty FROM addstock_request ar WHERE ar.warehouse_id = ?";
			$tot_row = $this->db->query($tot_sql, [$warhId])->row();
		} else {
			$tot_sql = "
				SELECT IFNULL(SUM(ar.quantity), 0) AS total_qty
				FROM addstock_request ar
				JOIN products p ON p.product_id = ar.product_id
				WHERE ar.warehouse_id = ? AND p.client_id = ?
			";
			$tot_row = $this->db->query($tot_sql, [$warhId, $login_member])->row();
		}
		$total_stock = $tot_row ? (float)$tot_row->total_qty : 0;

		// Reserved stock = SUM of quantities marked as 'assigned' (approved but not yet stocked)
		if ($is_admin_like) {
			$res_sql = "SELECT IFNULL(SUM(ar.quantity), 0) AS reserved_qty FROM addstock_request ar WHERE ar.warehouse_id = ? AND ar.status = 'assigned'";
			$res_row = $this->db->query($res_sql, [$warhId])->row();
		} else {
			$res_sql = "
				SELECT IFNULL(SUM(ar.quantity), 0) AS reserved_qty
				FROM addstock_request ar
				JOIN products p ON p.product_id = ar.product_id
				WHERE ar.warehouse_id = ? AND p.client_id = ? AND ar.status = 'assigned'
			";
			$res_row = $this->db->query($res_sql, [$warhId, $login_member])->row();
		}
		$reserved_stock = $res_row ? (float)$res_row->reserved_qty : 0;

		// Derived metrics
		$reserved_percentage = $total_stock > 0 ? ($reserved_stock * 100 / $total_stock) : 0;
		// Percentage of this warehouse's units out of all warehouses
		$all_tot_sql = "SELECT IFNULL(SUM(quantity), 0) AS all_total_qty FROM addstock_request";
		$all_tot_row = $this->db->query($all_tot_sql)->row();
		$all_total_stock = $all_tot_row ? (float)$all_tot_row->all_total_qty : 0;
		$warehouse_percentage = $all_total_stock > 0 ? ($total_stock * 100 / $all_total_stock) : 0;
		$transfer_ret_pct = $stats['all_returns'] > 0 ? ($stats['transfer_returns'] * 100 / $stats['all_returns']) : 0;
		$delivery_ret_pct = $stats['all_returns'] > 0 ? ($stats['delivery_returns'] * 100 / $stats['all_returns']) : 0;
		// Final view data
		$wdata = array_merge($stats, [
			// Dashboard should show user count scoped to current warehouse
			'ttl_users' => $this->db->select('COUNT(DISTINCT users.id) AS c')
				->from('warehouse_access')
				->join('users', 'users.id = warehouse_access.user_id')
				->where('warehouse_access.warehouse_id', $warhId)
				->where('users.status', 1)
				->get()->row()->c,
			'total_qty' => $this->get_total_inventory_qty($warhId, $login_member),
			'total_stock' => $total_stock,
			'reserved_stock' => $this->global_model->setNumberFormatWithoutDecimals($reserved_stock),
			'reserved_percentage' => $reserved_percentage,
			'warehouse_percentage' => $warehouse_percentage,
			'tr_ret_percentage' => $transfer_ret_pct,
			'del_ret_percentage' => $delivery_ret_pct,
			'blocked_users' => $this->users_model->getAllBlockUsers(),
		]);

		// Basic page data
		$data = [
			'activemenu' => 'dash',
			'applicationRow' => $this->global_model->RetreiveRow('application_settings', ['id' => 1]),
			'title' => $this->global_model->getItem('warehouses', 'id', $warhId, 'warehouseName')
		];
 
		// Views
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar', $data);
		$this->load->view('warehouse/index', $wdata);
		$this->load->view('inc/footer');
	}

	public function create()
	{
		$data['activemenu'] = 'warh';
		$data['title'] = $this->lang->line('new_warehouse');
		$data['inventorySystems'] = $this->global_model->RetreiveData('inventory_systems', '');
		$data['storageSystems'] = $this->global_model->RetreiveData('storage_systems', '');
		$data['inventoryTecgniques'] = $this->global_model->RetreiveData('inventory_techniques', '');
		$data['pickingMethods'] = $this->global_model->RetreiveData('picking_methods', '');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar', $data);
		$this->load->view('warehouse/createwarehouse');
		$this->load->view('inc/footer');
	}

	//SAVE NEW WAREHOUSE 
	public function save()
	{

		//insert warehouse
		$warh = array(
			'warehouseName'   => $this->global_model->sanitizeString($this->input->post('nw_warehouseName')),
			'address' 		=> $this->global_model->sanitizeString($this->input->post('nw_warehouseAddress')),
			'city'  		    => $this->global_model->sanitizeString($this->input->post('nw_warehouseCity')),
			'country' 		=> $this->global_model->sanitizeString($this->input->post('nw_warehouseCountry')),
			'manager' 		=> $this->global_model->sanitizeString($this->input->post('nw_warehouseManager')),
			'contact' 		=> $this->global_model->sanitizeString($this->input->post('nw_warehousePhone')),
			'mobile' 			=> $this->global_model->sanitizeString($this->input->post('nw_warehouseMobile'))
		);

		$this->db->insert('warehouses', $warh);
		$warh_id = $this->db->insert_id();
		if ($warh_id) {
			//insert warehouse dimensions
			$warhDim = array(
				'warehouseId'   => $warh_id,
				'warhLength' 		=> $this->global_model->sanitizeString($this->input->post('nw_warehouseLength')),
				'warhWidth'  		    => $this->global_model->sanitizeString($this->input->post('nw_warehouseWidth')),
				'warhHeigth' 		=> $this->global_model->sanitizeString($this->input->post('nw_warehouseHeigth')),
				'office' 		=> $this->global_model->sanitizeString($this->input->post('nw_officeSpace')),
				'restroom' 		=> $this->global_model->sanitizeString($this->input->post('nw_restroomSpace')),
				'otherFreeSpace' 			=> $this->global_model->sanitizeString($this->input->post('nw_otherSpace')),
				'storage_cost_rate' 			=> $this->global_model->sanitizeString($this->input->post('nw_storageCostRate'))
			);

			$this->db->insert('warh_dimensions', $warhDim);
			$dim_id = $this->db->insert_id();

			//insert storage dimensions
			$storDim = array(
				'warehouseId'   => $warh_id,
				'StorageLength' 		=> $this->global_model->sanitizeString($this->input->post('nw_storageLength')),
				'StorageWidth'  		    => $this->global_model->sanitizeString($this->input->post('nw_storageWidth')),
				'StorageHeight' 		=> $this->global_model->sanitizeString($this->input->post('nw_storageHeigth')),
				'stockType' 		=> $this->global_model->sanitizeString($this->input->post('nw_stockType'))
			);

			$this->db->insert('storage_area', $storDim);
			$stor_id = $this->db->insert_id();

			//insert racking settings
			$racking = array(
				'warehouseId'   => $warh_id,
				'rackingSystem' 		=> $this->global_model->sanitizeString($this->input->post('nw_rackingSystem')),
				'inventorySystem'  		    => $this->global_model->sanitizeString($this->input->post('nw_inventorySystem')),
				'storageSystem' 		=> $this->global_model->sanitizeString($this->input->post('nw_storageSystem')),
				'rackHeight' 		=> $this->global_model->sanitizeString($this->input->post('nw_rackHeight')),
				'rackLength' 		=> $this->global_model->sanitizeString($this->input->post('nw_rackLength')),
				'rackWidth'  		    => $this->global_model->sanitizeString($this->input->post('nw_rackWidth')),
				'shelfHeight' 		=> $this->global_model->sanitizeString($this->input->post('nw_shelfHeight')),
				'aisle' 		=> $this->global_model->sanitizeString($this->input->post('nw_aisleWidth'))
			);

			$this->db->insert('storage_racking', $racking);
			$rack_id = $this->db->insert_id();

			//insert inventory settings
			$inv = array(
				'warehouse_id'   => $warh_id,
				'inventory_technique' 		=> $this->global_model->sanitizeString($this->input->post('nw_inventoryTechnique')),
				'pickpack_method'  		    => $this->global_model->sanitizeString($this->input->post('nw_pickPackMethod')),
				'aisle_label_format' 		=> 1,
				'bay_label_format' 		=> 1,
				'shelf_label_format' 		=> 1,
				'bin_label_format'  		    => 1
			);

			$this->db->insert('inventory_settings', $inv);
			$inv_id = $this->db->insert_id();

			//insert EAQ/EOQ settings
			$eoq = array(
				'warehouse_id'   => $warh_id,
				'holdingCost' 		=> $this->global_model->sanitizeString($this->input->post('nw_holdingCost')),
				'orderingCost' 		=> $this->global_model->sanitizeString($this->input->post('nw_orderingCost'))
			);

			$this->db->insert('eoq_settings', $eoq);
			$eoq_id = $this->db->insert_id();

			//insert locale settings ****** These are default settings, you can change them as you wish from the menu GENERAL SETTINGS >> LOCALE SETTINGS 
			$localSett = array(
				'warehouseId'         => $warh_id,
				'lang' 		        => 1,             // ENGLISH
				'multiLang'  		    => 0,             // MULTI LANG NOT AUTORIZED -- you can change it later
				'tzone' 				=> 'UTC',		  // GMT time
				'firstDay' 			=> 2,             // Monday
				'dateFormat' 			=> 'mm-dd-yyyy',
				'timeFormat'  	    => 1,             // 24 hours
				'defaultCurrency' 	=> 1,             // first currency : USD
				'decimalDigits' 		=> 1,             // 2 decimal digits
				'useThSep' 	  		=> 1,             // yes, use thousand seperator
				'thSepChar' 	  		=> 2              // use comma (,) as thousand seperator
			);

			$this->db->insert('settings', $localSett);
			$loc_id = $this->db->insert_id();

			//Login & Session --> Default Settings
			$loginSess = array(
				'warehouse_id'         => $warh_id,
				'session_timeout' 	 => 1,             // SEssion cleared after 180 minutes
				'login_attempts'       => 3,             // Number of login attempts
				'wrong_attempts' 	   	 => 3		       // Number of wrong attempts
			);

			$this->db->insert('login_sessions', $loginSess);
			$log_id = $this->db->insert_id();

			//Email Settings --> Default Settings
			$emailSett = array(
				'warehouse_id'         => $warh_id,
				'email_method' 	 	 => 'phpmail',              // by default, the PHPMAIL function is used
				'sender_name'       	 => 'Admin',             	// you can change it in the setting page
				'sender_email' 	   	 => 'info@mail.com',	    // you have to change it in the setting page and put your email
				'mail_server' 	   	 => 'NA',	                // with PHPMAIL, no need to put email server, so we put as default 'NA'
				'mail_port' 	   	 	 => 0,	       				// No port required 
				'mail_password' 	   	 => ''	                    // You have to change with your email password, otherwise, email wkll not work.
			);

			$this->db->insert('email_settings', $emailSett);
			$email_id = $this->db->insert_id();

			//Product Barcoding --> Default Settings
			$prodBar = array(
				'warehouse_id'         => $warh_id,
				'barcode_technology' 	 => 1,                      // Linear barcode
				'barcode_type'       	 => 2,             	        // code-128
				'paper_size' 	   	 	 => 1,	                    // A4 size
				'paper_orientation' 	 => 1,	                    // Landscape orientation'
				'margin_top' 	   	 	 => 3,	       				// 3mm margin top
				'margin_bottom' 	   	 => 3,	                    // 3mm margin bottom.
				'margin_left' 	   	 => 3,	                    // 3mm margin left.
				'margin_right' 	   	 => 3,	                    // 3mm margin right.
				'barcodes_row' 	   	 => 3,	                    // 3 barcodes per row -- horizontal row.
				'barcodes_col' 	   	 => 12,	                    // 12 barcodes per column -- vertical column.
				'barcode_padding' 	 => 0	               	    // barcode paddings.
			);

			$this->db->insert('barcoding_products', $prodBar);
			$prodbar_id = $this->db->insert_id();

			//Package Barcoding --> Default Settings
			$packBar = array(
				'warehouse_id'         => $warh_id,
				'barcode_technology' 	 => 1,                      // Linear barcode
				'barcode_type'       	 => 2,             	        // code-128
				'paper_size' 	   	 	 => 1	                    // A4 size
			);

			$this->db->insert('barcoding_packs', $packBar);
			$packbar_id = $this->db->insert_id();

			//EOQ Settings --> Default Settings
			$eoqSett = array(
				'warehouse_id'         => $warh_id,
				'holdingCost' 		=> 0,
				'orderingCost' 		=> 0
			);

			$this->db->insert('eoq_settings', $eoqSett);
			$eoq_id = $this->db->insert_id();



			redirect('home');
		} else {
			$this->session->set_flashdata('addWarhError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("warehouse_not_added") . '</div>');
			redirect('home');
		}
	}

	public function layout()
	{


		$data['title'] = $this->lang->line('warehouse_layout');
		$data['activemenu'] = 'warlay';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('warehouse/layout');
		$this->load->view('inc/footer');
	}

	//UPDATE WAREHOUSE INFORMATION
	public function updateWarehouseInformation()
	{
		$warehouseName = $this->global_model->sanitizeString($this->input->post('warehouseName'));
		$warehouseAddress = $this->global_model->sanitizeString($this->input->post('warehouseAddress'));
		$warehouseCity = $this->global_model->sanitizeString($this->input->post('warehouseCity'));
		$warehouseCountry = $this->global_model->sanitizeString($this->input->post('warehouseCountry'));
		$warehouseManager = $this->global_model->sanitizeString($this->input->post('warehouseManager'));
		$warehousePhone = $this->global_model->sanitizeString($this->input->post('warehousePhone'));
		$warehouseMobile = $this->global_model->sanitizeString($this->input->post('warehouseMobile'));

		$infos_add = array(
			'warehouseName' => $warehouseName,
			'address' => $warehouseAddress,
			'city' => $warehouseCity,
			'country' => $warehouseCountry,
			'manager' => $warehouseManager,
			'contact' => $warehousePhone,
			'mobile' => $warehouseMobile,
			'id'     => $this->session->userdata('warehouseid')
		);
		$infos_update = array(
			'warehouseName' => $warehouseName,
			'address' => $warehouseAddress,
			'city' => $warehouseCity,
			'country' => $warehouseCountry,
			'manager' => $warehouseManager,
			'contact' => $warehousePhone,
			'mobile' => $warehouseMobile
		);
		if ($this->global_model->itemExist('warehouses', 'id', $this->session->userdata('warehouseid'))) {
			$this->db->where(['id' => $this->session->userdata('warehouseid')])->update('warehouses', $infos_update);
			$result = $this->lang->line('warehouse_updated_success');
		} else {
			$this->db->insert('warehouses', $infos_add);
			$result = $this->lang->line('warehouse_added_success');
		}
		echo json_encode($result);
	}

	//UPDATE WAREHOUSE SETTINGS
	public function updateWarehouseSettings()
	{
		$warhLength = $this->global_model->sanitizeString($this->input->post('warhLength'));
		$warhWidth = $this->global_model->sanitizeString($this->input->post('warhWidth'));
		$warhHeight = $this->global_model->sanitizeString($this->input->post('warhHeight'));
		$storageZoneLength = $this->global_model->sanitizeString($this->input->post('storageZoneLength'));
		$storageZoneWidth = $this->global_model->sanitizeString($this->input->post('storageZoneWidth'));
		$storageZoneHeight = $this->global_model->sanitizeString($this->input->post('storageZoneHeight'));
		$officeArea = $this->global_model->sanitizeString($this->input->post('officeArea'));
		$restroomArea = $this->global_model->sanitizeString($this->input->post('restroomArea'));
		$otherArea = $this->global_model->sanitizeString($this->input->post('otherArea'));
		$stockType = $this->global_model->sanitizeString($this->input->post('stockType'));
		$storageCost = $this->global_model->sanitizeString($this->input->post('storageCost'));

		$infos_add = array(
			'warhLength' => $warhLength,
			'warhWidth' => $warhWidth,
			'warhHeigth' => $warhHeight,
			'office' => $officeArea,
			'restroom' => $restroomArea,
			'otherFreeSpace' => $otherArea,
			'storage_cost_rate' => $storageCost,
			'warehouseId' => $this->session->userdata('warehouseid')
		);
		$infos_update = array(
			'warhLength' => $warhLength,
			'warhWidth' => $warhWidth,
			'warhHeigth' => $warhHeight,
			'office' => $officeArea,
			'restroom' => $restroomArea,
			'otherFreeSpace' => $otherArea,
			'storage_cost_rate' => $storageCost
		);
		$storageInfos_add = array(
			'StorageLength' => $storageZoneLength,
			'StorageWidth' => $storageZoneWidth,
			'StorageHeight' => $storageZoneHeight,
			'stockType' => $stockType,
			'warehouseId' => $this->session->userdata('warehouseid')
		);
		$storageInfos_update = array(
			'StorageLength' => $storageZoneLength,
			'StorageWidth' => $storageZoneWidth,
			'StorageHeight' => $storageZoneHeight,
			'stockType' => $stockType
		);

		if ($this->global_model->itemExist('warh_dimensions', 'warehouseId', $this->session->userdata('warehouseid'))) {
			$this->db->where(['warehouseId' => $this->session->userdata('warehouseid')])->update('warh_dimensions', $infos_update);
		} else {
			$this->db->insert('warh_dimensions', $infos_add);
		}
		if ($this->global_model->itemExist('storage_area', 'warehouseId', $this->session->userdata('warehouseid'))) {
			$this->db->where(['warehouseId' => $this->session->userdata('warehouseid')])->update('storage_area', $storageInfos_update);
		} else {
			$this->db->insert('storage_area', $storageInfos_add);
		}
		$result = $this->lang->line('warehouse_settings_updated_success');
		echo json_encode($result);
	}

	//UPDATE STORAGE SETTINGS
	public function updateStorageSettings()
	{
		$rackHeight = $this->global_model->sanitizeString($this->input->post('rackHeight'));
		$rackLength = $this->global_model->sanitizeString($this->input->post('rackLength'));
		$rackWidth = $this->global_model->sanitizeString($this->input->post('rackWidth'));
		$shelfHeight = $this->global_model->sanitizeString($this->input->post('shelfHeight'));
		$aisleWidth = $this->global_model->sanitizeString($this->input->post('aisleWidth'));
		$rackingSystem = $this->global_model->sanitizeString($this->input->post('rackingSystem'));
		$inventorySystem = $this->global_model->sanitizeString($this->input->post('inventorySystem'));
		$storageSystem = $this->global_model->sanitizeString($this->input->post('storageSystem'));

		$infos_add = array(
			'rackingSystem' => $rackingSystem,
			'inventorySystem' => $inventorySystem,
			'storageSystem' => $storageSystem,
			'rackHeight' => $rackHeight,
			'rackLength' => $rackLength,
			'rackWidth' => $rackWidth,
			'shelfHeight' => $shelfHeight,
			'aisle' => $aisleWidth,
			'warehouseId' => $this->session->userdata('warehouseid')
		);
		$infos_update = array(
			'rackingSystem' => $rackingSystem,
			'inventorySystem' => $inventorySystem,
			'storageSystem' => $storageSystem,
			'rackHeight' => $rackHeight,
			'rackLength' => $rackLength,
			'rackWidth' => $rackWidth,
			'shelfHeight' => $shelfHeight,
			'aisle' => $aisleWidth
		);
		if ($this->global_model->itemExist('storage_racking', 'warehouseId', $this->session->userdata('warehouseid'))) {
			$this->db->where(['warehouseId' => $this->session->userdata('warehouseid')])->update('storage_racking', $infos_update);
		} else {
			$this->db->insert('storage_racking', $infos_add);
		}
		$result = $this->lang->line('storage_settings_updated_success');
		echo json_encode($result);
	}

	//UPDATE INVENTORY SETTINGS
	public function updateInventorySettings()
	{
		$inventoryTechnique = $this->global_model->sanitizeString($this->input->post('inventoryTechnique'));
		$pickPackMethod = $this->global_model->sanitizeString($this->input->post('pickPackMethod'));
		$aisleLabellingFormat = $this->global_model->sanitizeString($this->input->post('aisleLabellingFormat'));
		$bayLabellingFormat = $this->global_model->sanitizeString($this->input->post('bayLabellingFormat'));
		$shelfLabellingFormat = $this->global_model->sanitizeString($this->input->post('shelfLabellingFormat'));
		$binLabellingFormat = $this->global_model->sanitizeString($this->input->post('binLabellingFormat'));

		$infos_add = array(
			'inventory_technique' => $inventoryTechnique,
			'pickpack_method' => $pickPackMethod,
			'aisle_label_format' => $aisleLabellingFormat,
			'bay_label_format' => $bayLabellingFormat,
			'shelf_label_format' => $shelfLabellingFormat,
			'bin_label_format' => $binLabellingFormat,
			'warehouse_id' => $this->session->userdata('warehouseid')
		);

		$infos_update = array(
			'inventory_technique' => $inventoryTechnique,
			'pickpack_method' => $pickPackMethod,
			'aisle_label_format' => $aisleLabellingFormat,
			'bay_label_format' => $bayLabellingFormat,
			'shelf_label_format' => $shelfLabellingFormat,
			'bin_label_format' => $binLabellingFormat
		);
		if ($this->global_model->itemExist('inventory_settings', 'warehouse_id', $this->session->userdata('warehouseid'))) {
			$this->db->where(['warehouse_id' => $this->session->userdata('warehouseid')])->update('inventory_settings', $infos_update);
		} else {
			$this->db->insert('inventory_settings', $infos_add);
		}
		$result = $this->lang->line('inventory_settings_updated_success');
		echo json_encode($result);
	}

	//UPDATE EOQ SETTINGS
	public function updateEOQSettings()
	{
		$eoqStorageCosts = $this->global_model->sanitizeString($this->input->post('eoqStorageCosts'));
		$orderingCosts = $this->global_model->sanitizeString($this->input->post('orderingCosts'));

		$infos_add = array(
			'holdingCost' => $eoqStorageCosts,
			'orderingCost' => $orderingCosts,
			'warehouse_id' => $this->session->userdata('warehouseid')
		);

		$infos_update = array(
			'holdingCost' => $eoqStorageCosts,
			'orderingCost' => $orderingCosts
		);
		if ($this->global_model->itemExist('eoq_settings', 'warehouse_id', $this->session->userdata('warehouseid'))) {
			$this->db->where(['warehouse_id' => $this->session->userdata('warehouseid')])->update('eoq_settings', $infos_update);
		} else {
			$this->db->insert('eoq_settings', $infos_add);
		}
		$result = $this->lang->line('eoq_settings_updated_success');
		echo json_encode($result);
	}
}
