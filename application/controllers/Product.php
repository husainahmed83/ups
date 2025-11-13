<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Load PHPSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

#[AllowDynamicProperties]
class Product extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library(['form_validation', 'session', 'upload']);
		$this->load->database();
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model']);
		$this->lang->load('info', 'english');

		date_default_timezone_set('Asia/Kolkata');
	}

	public function switchLang($language = "")
	{
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}

	public function index()
	{
		// === Inputs ===
		$search      = $this->input->get('search', true);
		$offset      = (int) $this->input->get('per_page', true);
		$limit       = 25;
		$warehouseId = $this->session->userdata('warehouseid');
		$userId      = $this->session->userdata('userid');
	
		// === Get current user info ===
		$user = $this->db->select('user_type, created_by')
						 ->from('users')
						 ->where('id', $userId)
						 ->get()
						 ->row();
	
		// === Base query ===
		$this->db->select('
			p.product_id,
			p.product_barcode,
			p.sku_part_number,
			p.project_name,
			p.description,
			p.created_at,
			cat.category_name,
			dep.department_name,
			sub.sub_category_name,
			p.product_name,
			p.product_picture,
			p.status,
			w.warehouseName,
			u.fullName
		');
		$this->db->from('products p');
		$this->db->join('product_categories cat', 'p.category_id = cat.category_id', 'left');
		$this->db->join('product_sub_categories sub', 'p.sub_category_id = sub.sub_category_id', 'left');
		$this->db->join('warehouses w', 'p.warehouse_id = w.id', 'left');
		$this->db->join('users u', 'u.id = p.client_id', 'left');
		$this->db->join('department dep', 'p.department_id = dep.department_id', 'left');
	
		// === User access filter ===
		if ($user) {
			if ($user->user_type == 10) {
				$this->db->where('p.client_id', $userId);
				if (!empty($warehouseId)) {
					$this->db->where_in('p.warehouse_id', explode(',', $warehouseId));
				}
			} elseif ($user->user_type > 10) {
				$this->db->where('p.client_id', $user->created_by);
				if (!empty($warehouseId)) {
					$this->db->where_in('p.warehouse_id', explode(',', $warehouseId));
				}
			} else {
				if (!empty($warehouseId)) {
					$this->db->where('p.warehouse_id', $warehouseId);
				}
			}
		}
	
		// === Search filter ===
		if (!empty($search)) {
			$this->db->group_start()
					 ->like('p.product_barcode', $search)
					 ->or_like('p.sku_part_number', $search)
					 ->or_like('p.product_name', $search)
					 ->or_like('p.description', $search)
					 ->or_like('cat.category_name', $search)
					 ->or_like('sub.sub_category_name', $search)
					 ->group_end();
		}
	
		// === Get total count (before limit) ===
		$countQuery = clone $this->db;
		$totalRows = $countQuery->count_all_results('', false);
	
		// === Add pagination and order ===
		$this->db->order_by('p.product_id', 'DESC');
		$this->db->limit($limit, $offset);
	
		$products = $this->db->get()->result();
	
		// === Enrich with UOM ===
		if (!empty($products)) {
			$productIds = array_column($products, 'product_id');
			$uomData = $this->db->select('p.product_id, p.sqm, p.product_unit, p.product_unit_text, mu.designation AS uom_name')
								->from('products p')
								->join('measuring_units mu', 'p.product_unit = mu.id', 'left')
								->where_in('p.product_id', $productIds)
								->get()
								->result_array();
			$uomMap = array_column($uomData, null, 'product_id');
			foreach ($products as &$p) {
				if (isset($uomMap[$p->product_id])) {
					$p->sqm = $uomMap[$p->product_id]['sqm'];
					$p->product_unit = $uomMap[$p->product_id]['product_unit'];
					$p->product_unit_text = $uomMap[$p->product_id]['product_unit_text'];
					$p->uom_name = $uomMap[$p->product_id]['uom_name'];
				}
			}
		}
	
		// === Pagination Config ===
		$config = [
			'base_url'          => base_url('product/index?search=' . urlencode($search ?? '')),
			'total_rows'        => $totalRows,
			'per_page'          => $limit,
			'page_query_string' => true,
			'display_pages'     => $totalRows > $limit,
			'full_tag_open'     => '<nav><ul class="pagination">',
			'full_tag_close'    => '</ul></nav>',
			'num_tag_open'      => '<li class="page-item"><span class="page-link">',
			'num_tag_close'     => '</span></li>',
			'cur_tag_open'      => '<li class="page-item active"><span class="page-link">',
			'cur_tag_close'     => '</span></li>',
		];
		$this->pagination->initialize($config);
	
		// === Data for view ===
		$data = [
			'title'            => $this->lang->line('products'),
			'activemenu'       => 'prod',
			'applicationRow'   => $this->global_model->RetreiveRow('application_settings', ['id' => 1]),
			'products'         => collect($products),
			'total_rows'       => $totalRows,
			'pagination_links' => $this->pagination->create_links(),
			'customers'        => $this->users_model->get_customers_of_warehouse(),
		];
	
		// === Load Views ===
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/index');
		$this->load->view('inc/footer');
	}
	

	public function alertProducts()
	{
		$data['title'] = $this->lang->line('products_in_alert');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/alertproducts');
		$this->load->view('inc/footer');
	}

	public function departments()
	{
		$data['title'] = $this->lang->line('department');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['department'] = $this->db->get('department')->result();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/departments');
		$this->load->view('inc/footer');
	}

	//OUT OF STOCK PRODUCTS
	public function outOfStock()
	{
		$data['title'] = $this->lang->line('products_oos');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/outofstock');
		$this->load->view('inc/footer');
	}

	//LIST OF CATEGORIES
	public function productCategories()
	{

		$data['title'] = $this->lang->line('categories');
		$data['activemenu'] = 'cat';
		$data['categories'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/categories');
		$this->load->view('inc/footer');
	}

	//LIST OF CATEGORIES
	public function productSubcategoriesList()
	{

		$data['title'] = $this->lang->line('sub_categories');
		$data['activemenu'] = 'cat';
		$data['categories'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/subcategorieslist');
		$this->load->view('inc/footer');
	}

	//LIST OF SUB CATEGORIES
	public function productSubcategories()
	{

		$data['title'] = $this->lang->line('categories');
		$data['activemenu'] = 'cat';
		$data['categories'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/subcategories');
		$this->load->view('inc/footer');
	}

	//STOCK MVTs
	public function stockMovements()
	{

		$user_id 				= $this->session->userdata('userid');
		$warehouse_id 			= $this->session->userdata('warehouseid');
		$data['title'] 		= $this->lang->line('stock_mvt');
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'stkmvt';
		$data['products'] = $this->product_model->get_products_by_user($user_id, $warehouse_id);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/stockmvts');
		$this->load->view('inc/footer');
	}

	//EDIT PRODUCT
	public function edit($id)
	{
		if (!$this->global_model->itemExist('products', 'product_id', $id)) {
			$this->session->set_flashdata('prodnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('product_not_exist') . '</div>');
			redirect('products');
		} else {
			$data['sub_categories'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
			$data['departments']    = $this->global_model->RetreiveData('department', '');
			$data['clients']   		= $this->global_model->RetreiveData('clients', '');
			$data['users'] 			= $this->users_model->get_customers_in_array();
			$data['product'] 		= $this->db->where(['product_id' => $id])->get('products')->row();
			$data['price'] 			= $this->db->where(['product_id' => $id])->get('price')->row();
			$data['dimensions'] 	= $this->db->where(['product_id' => $id])->get('dimensions')->row();
			$data['title'] 			= $this->lang->line('edit_product');
			$data['categories'] 	= $this->global_model->RetreiveData('product_categories', '', 'category_id');
			$data['units'] 			= $this->global_model->RetreiveData('measuring_units', '');
			$data['suppliers'] 		= $this->global_model->RetreiveData('suppliers', '');
			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('products/editproduct');
			$this->load->view('inc/footer');
		}
	}

	// Details product
	public function details($id)
	{
		if (!$this->global_model->itemExist('products', 'product_id', $id)) {
			$this->session->set_flashdata('prodnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('product_not_exist') . '</div>');
			redirect('products');
		} else {
			$data['product'] = $this->db->where(['product_id' => $id])->get('products')->row();
			$data['price'] = $this->db->where(['product_id' => $id])->get('price')->row();
			$data['dimensions'] = $this->db->where(['product_id' => $id])->get('dimensions')->row();
			$data['categories'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');
			$data['units'] = $this->global_model->RetreiveData('measuring_units', '');
			$data['suppliers'] = $this->global_model->RetreiveData('suppliers', '');
			$data['images'] = $this->global_model->RetreiveData('stock_in_images', ['product_id' => $id]);

			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$data['title'] = $this->lang->line('product_details');
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('products/productdetails');
			$this->load->view('inc/footer');
		}
	}

	//EDIT CATEGORY
	public function editCategory($id)
	{
		if (!$this->global_model->itemExist('product_categories', 'category_id', $id)) {
			$this->session->set_flashdata('catnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('category_not_exist') . '</div>');
			redirect('categories');
		} else {
			$data['category'] = $this->db->where(['category_id' => $id])->get('product_categories')->row();
			$data['title'] = $this->lang->line('edit_category');
			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('products/editcategory');
			$this->load->view('inc/footer');
		}
	}

	// Edit Department 03/04/2025
	public function editDepartment($id)
	{
		if (!$this->global_model->itemExist('department', 'department_id', $id)) {
			$this->session->set_flashdata('catnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('department_not_exist') . '</div>');
			redirect('products/departments');
		} else {
			$data['department'] = $this->db->where(['department_id' => $id])->get('department')->row();
			$data['title'] = $this->lang->line('edit_department');
			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('products/editdepartment');
			$this->load->view('inc/footer');
		}
	}

	// edit Subcategory 
	public function editSubCategory($id)
	{
		if (!$this->global_model->itemExist('product_sub_categories', 'sub_category_id', $id)) {
			$this->session->set_flashdata('catnotexist', '<div class="alert alert-danger"> ' . $this->lang->line('product_not_exist') . '</div>');
			redirect('categories');
		} else {
			$data['category'] = $this->db
				->where(['sub_category_id' => $id])
				->order_by('sub_category_id', 'DESC')
				->get('product_sub_categories')
				->row();

			$data['product_categories'] = $this->global_model->RetreiveData('product_categories', '', 'category_id');

			$data['title'] = $this->lang->line('edit_sub_category');
			$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
			$this->load->view('inc/header', $data);
			$this->load->view('inc/topheader', $data);
			$this->load->view('inc/sidebar');
			$this->load->view('products/editsubcategory');
			$this->load->view('inc/footer');
		}
	}

	//NEW CATEGORY
	public function createCategory()
	{

		$data['title'] = $this->lang->line('new_category');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/newcategory');
		$this->load->view('inc/footer');
	}

	//PRODUCT BARCODING
	public function productBarcoding()
	{

		$data['title']            = $this->lang->line('product_barcoding');
		$data['activemenu']       = 'prodbar';
		$user_id 				  = $this->session->userdata('userid');
		$warehouse_id 			  = $this->session->userdata('warehouseid');
		$data['products']		  = $this->product_model->get_products_by_user($user_id, $warehouse_id);

		if ($this->input->post('barcoding_items')) {
			$data['productRow']    = $this->global_model->getSingleRow('products', ['product_id' => $this->global_model->sanitizeString($this->input->post('barcoding_items'))], 'product_id, product_name, product_barcode');
			$data['barcodingRow']  = $this->global_model->RetreiveRow('barcoding_products', ['warehouse_id' => $this->session->userdata('warehouseid')]);
			$data['allBarcodes'] = $this->global_model->RetreiveData('barcode_manage', ['product_id' => $this->global_model->sanitizeString($this->input->post('barcoding_items')), 'scan_status' => 0, 'is_used' => 0], 'product_id');
		}

		$data['applicationRow']   = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/barcoding');
		$this->load->view('inc/footer');
	}

	//PRODUCT QR CODE
	public function productQrcode1()
	{

		$data['title'] = $this->lang->line('product_qrcodes');
		$data['activemenu'] = 'prodqr';
		$user_id = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');
		$data['products'] = $this->product_model->get_products_by_user($user_id, $warehouse_id);
		if ($this->global_model->sanitizeString($this->input->post('barcoding_items'))) {
			$product_id = $this->global_model->sanitizeString($this->input->post('barcoding_items'));
			// If product QR Code does not exist
			if ($this->global_model->itemExistMultiConditions('product_qrcodes', ['product_id' => $product_id, 'warehouse_id' => $this->session->userdata('warehouseid')]) == FALSE) {

				// Product data
				$product_name    = $this->global_model->getItem('products', 'product_id', $product_id, 'product_name');
				$product_barcode = $this->global_model->getItem('products', 'product_id', $product_id, 'product_barcode');
				$category_id 	 = $this->global_model->getItem('products', 'product_id', $product_id, 'category_id');
				$category_name   = $this->global_model->getItem('product_categories', 'category_id', $category_id, 'category_name');

				// QR Code settings
				$ecc_level = $this->global_model->getItem('product_qr_settings', 'warehouse_id', $this->session->userdata('warehouseid'), 'ecc_level');
				$size      = $this->global_model->getItem('product_qr_settings', 'warehouse_id', $this->session->userdata('warehouseid'), 'size');

				// add qr code to database
				$content_data = $this->lang->line('product') . ': ' . $product_name . PHP_EOL . $this->lang->line('barcode') . ': ' . $product_barcode . PHP_EOL . $this->lang->line('category') . ': ' . $category_name;
				// Generate QR Code
				$qr = $this->generate_qrcode($content_data, $product_id, $ecc_level, $size);
				// Add QR Code to Database
				if ($this->product_model->insert_product_qr_data($qr)) {

					$data['productRow'] = $this->global_model->getSingleRow('products', ['product_id' => $this->global_model->sanitizeString($this->input->post('barcoding_items'))], 'product_id, product_name, product_barcode, category_id');
					$data['qrRow'] = $this->global_model->RetreiveRow('product_qrcodes', ['product_id' => $product_id]);
					$data['qrSettings'] = $this->global_model->RetreiveRow('product_qr_settings', ['warehouse_id' => $this->session->userdata('warehouseid')]);
				}
			} else {

				//If product QR Code already exist
				$data['productRow'] = $this->global_model->getSingleRow('products', ['product_id' => $this->global_model->sanitizeString($this->input->post('barcoding_items'))], 'product_id, product_name, product_barcode, category_id');
				$data['qrRow'] = $this->global_model->RetreiveRow('product_qrcodes', ['product_id' => $product_id]);
				$data['qrSettings'] = $this->global_model->RetreiveRow('product_qr_settings', ['warehouse_id' => $this->session->userdata('warehouseid')]);
			}
		}
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/qrcode');
		$this->load->view('inc/footer');
	}

	public function productQrcode()
	{
		$data['title'] = $this->lang->line('product_qrcodes');
		$data['activemenu'] = 'prodqr';

		$user_id      = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');

		// Load products assigned to this user
		$data['products'] = $this->product_model->get_products_by_user($user_id, $warehouse_id);

		$product_id = $this->global_model->sanitizeString($this->input->post('barcoding_items'));

		if (!empty($product_id)) {
			// Check if QR already exists
			$qrExists = $this->global_model->itemExistMultiConditions('product_qrcodes', [
				'product_id'   => $product_id,
				'warehouse_id' => $warehouse_id
			]);

			// Fetch product details in one query
			$productRow = $this->global_model->getSingleRow(
				'products',
				['product_id' => $product_id],
				'product_id, product_name, product_barcode, category_id'
			);

			// Fetch category name in one go
			$categoryRow = $this->global_model->getSingleRow(
				'product_categories',
				['category_id' => $productRow->category_id],
				'category_name'
			);

			// Fetch QR settings once
			$qrSettings = $this->global_model->RetreiveRow(
				'product_qr_settings',
				['warehouse_id' => $warehouse_id]
			);

			// If QR doesn't exist, generate and insert
			if (!$qrExists) {
				$content_data = $this->lang->line('product') . ': ' . $productRow->product_name . PHP_EOL .
					$this->lang->line('barcode') . ': ' . $productRow->product_barcode . PHP_EOL .
					$this->lang->line('category') . ': ' . @$categoryRow->category_name;

				$qr = $this->generate_qrcode(
					$content_data,
					$product_id,
					$qrSettings->ecc_level ?? 'L',
					$qrSettings->size ?? 3
				);

				$this->product_model->insert_product_qr_data($qr);
			}

			// Assign final data
			$data['productRow'] = $productRow;
			$data['qrRow']      = $this->global_model->RetreiveRow('product_qrcodes', ['product_id' => $product_id]);
			$data['qrSettings'] = $qrSettings;
		}

		// Application settings
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		// Load views
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/qrcode');
		$this->load->view('inc/footer');
	}

	function generate_qrcode($data, $product_id, $ecc_level, $size)
	{
		// Load QR Code Library 
		$this->load->library('ciqrcode');

		//QR Code Image Name
		$hex_data   = bin2hex(random_bytes(10));
		$save_name  = $hex_data . '.png';

		// QR Code File Directory Initialize 
		$dir = 'uploads/qrcodes/products/';
		if (!file_exists($dir)) {
			mkdir($dir, 0775, true);
		}

		// QR Configuration  
		$config['cacheable']    = true;
		$config['imagedir']     = $dir;
		$config['quality']      = true;
		$config['size']         = '1024';
		$config['black']        = array(255, 255, 255);
		$config['white']        = array(255, 255, 255);
		$this->ciqrcode->initialize($config);

		// QR Data 
		$params['data']     = $data;
		$params['level']    = $ecc_level;
		$params['size']     = $size;
		$params['savename'] = FCPATH . $config['imagedir'] . $save_name;

		$this->ciqrcode->generate($params);

		// Return Data 
		$return = array(
			'product_id' 		=> $product_id,
			'content' 			=> $data,
			'file'    			=> $dir . $save_name,
			'warehouse_id'    	=> $this->session->userdata('warehouseid')
		);
		return $return;
	}

	//UPDATE EDITED PRODUCT
	public function update($id)
	{

		$barcode = $this->input->post('productBarcode');
		$id = (int) $id; // Ensure it's an integer

		$existingBarcode = $this->db
			->where('product_barcode', $barcode)
			->where('product_id !=', $id)
			->get('products')
			->row();

		// if ($existingBarcode) {
		// 	$this->session->set_flashdata('errors', '<div class="alert alert-danger">Barcode already exists!</div>');
		// 	$this->session->set_flashdata('data', $this->input->post());
		// 	redirect('product/edit/' . $id);
		// 	return;
		// }

		$sku_code = trim($this->input->post('sku_part_number'));
		$qty      = $this->input->post('qty');
		$fileName = $this->input->post('productFileEdit');

		// File upload logic
		if (!empty($_FILES['productFileEdit']['name'])) {
			// upload image in GCP
			$fileName0	 = $_FILES['productFileEdit']['name'];
			$phrase      = substr(md5(uniqid(rand(), true)), 16, 16);
			$ext         = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);
			$fileName    =  $phrase . $ext;
			$destination =  'uploads/products/' . $fileName;
			$filePath    = $_FILES['productFileEdit']['tmp_name']; // Image file from form upload
			upload_to_gcp($filePath, $destination);
		}

		if (empty($fileName)) {
			$fileName = $this->input->post('old_image');
		}

		$labels = $this->input->post('label');
		$inputs = $this->input->post('input');
		$custom_inputs = [];

		if (!empty($labels) && is_array($labels)) {
			foreach ($labels as $index => $label) {
				$label = trim($label);
				$input = isset($inputs[$index]) ? trim($inputs[$index]) : '';
				if ($label !== '') {
					$custom_inputs[$label] = $input;
				}
			}
		}

		$custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

		$data = array(
			'product_barcode' => $this->global_model->sanitizeString($this->input->post('productBarcode')),
			'product_name' => $this->global_model->sanitizeString($this->input->post('productName')),
			'category_id' => $this->global_model->sanitizeString($this->input->post('productCategory')),
			'product_unit' => $this->input->post('productUnit'),
			'product_unit_text' => $this->global_model->sanitizeString($this->input->post('product_unit_text')),
			'ups_cost_estimation_sar' => $this->global_model->sanitizeString($this->input->post('ups_cost_estimation_sar')),
			'department_id' => $this->global_model->sanitizeString($this->input->post('department_id')),
			'description' => $this->global_model->sanitizeString($this->input->post('description')),
			'sub_category_id' => $this->global_model->sanitizeString($this->input->post('productSubCategory')),
			'client_id' => $this->global_model->sanitizeString($this->input->post('prclient')),
			'project_name' => $this->global_model->sanitizeString($this->input->post('project_name')),
			'sqm' => $this->global_model->sanitizeString($this->input->post('sqm')),
			'sku_part_number' => $sku_code,
			'pallet' => $this->global_model->sanitizeString($this->input->post('pallet')),
			'asset_location' => $this->global_model->sanitizeString($this->input->post('asset_location')),
			'asset_own_by' => $this->global_model->sanitizeString($this->input->post('asset_own_by')),
			'shipper' => $this->global_model->sanitizeString($this->input->post('shipper')),
			'inbound_wh_ups_date' => $this->global_model->sanitizeString($this->input->post('inbound_wh_ups_date')),
			'awb_no' => $this->global_model->sanitizeString($this->input->post('awb_no')),
			'item_condition' => $this->global_model->sanitizeString($this->input->post('condition')),
			'unspsc_code' => $this->global_model->sanitizeString($this->input->post('unspsc_code')),
			'asset_classification' => $this->global_model->sanitizeString($this->input->post('asset_classification')),
			'product_picture' => $fileName,
			'custom_inputs' => $custom_inputs_json,
		);

		$storage = [
			'product_id' => $id,
			'length_pr'  => $this->input->post('productLength'),
			'width_pr'   => $this->input->post('productWidth'),
			'height_pr'  => $this->input->post('productHeight') ?? 1,
			'weight_pr'  => $this->input->post('productWeight') ?? 1
		];
		$this->db->where('product_id', $id)->update('dimensions', $storage);

		// Update the product data
		$this->db->where('product_id', $id);
		$this->db->update('products', $data);

		if ($this->db->affected_rows() > 0) {
			$this->session->set_flashdata('success', 'Product updated successfully!');
		} else {
			$this->session->set_flashdata('info', 'No changes made.');
		}

		redirect(base_url('products'));

		redirect('products');
		return;
	}

	//UPDATE  CATEGORY
	public function updateCategory()
	{
		$id = $this->global_model->sanitizeString($this->input->post('catId'));
		$data = array(
			'category_name' => $this->global_model->sanitizeString($this->input->post('categoryName')),
			'category_description' => $this->global_model->sanitizeString($this->input->post('categoryDescription'))
		);

		$category = array(
			'category_name' => $data['category_name'],
			'category_description' => $data['category_description']
		);

		$this->db->where(['category_id' => $id])->update('product_categories', $category);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('category_updated_success') . '</div>');

		redirect('categories');
	}

	public function updateSubCategory()
	{
		$id = $this->global_model->sanitizeString($this->input->post('catId'));
		$category_id = $this->global_model->sanitizeString($this->input->post('productCategory'));
		$sub_category_name = $this->global_model->sanitizeString($this->input->post('categoryName'));
		$category_description = $this->global_model->sanitizeString($this->input->post('categoryDescription'));

		$this->db->where('category_id', $category_id);
		$this->db->where('sub_category_name', $sub_category_name);
		$this->db->where('sub_category_id !=', $id);
		$this->db->order_by('sub_category_id', 'DESC');
		$query = $this->db->get('product_sub_categories');

		if ($query->num_rows() > 0) {
			echo "1";

			$this->session->set_flashdata('errors', '<div class="alert alert-danger">'  . $this->lang->line('already_exists_sub_category') . '</div>');
			redirect(base_url('subcategories'));
		} else {

			$data = array(
				'category_id' => $category_id,
				'sub_category_name' => $sub_category_name,
				'category_description' => $category_description
			);

			$this->db->where('sub_category_id', $id)->update('product_sub_categories', $data);

			// update product category as well

			$this->db->where('sub_category_id', $id);
			$this->db->update('products', ['category_id' => $category_id]);

			// -------------------------------

			$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('subcategory_updated_success') . '</div>');
		}


		redirect('subcategoriesList');
	}


	//ACTIVATE/DEACTIVATE PRODUCT
	public function activationAction()
	{

		$productId = $this->global_model->sanitizeString($this->input->post('productId'));
		$currentStatus = $this->global_model->getItem('products', 'product_id', $productId, 'status');
		if ($currentStatus == 0) {

			//if current status=0 ( deactivated ) => activate the product
			//by changing status to 1
			$status = 1;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('activated');
		} else {

			//if current status=1 ( active ) => deactivate the product
			//by changing status to 0
			$status = 0;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('deactivated');
		}
		$action = array(
			'status' => $status
		);
		$this->db->where(['product_id' => $productId])->update('products', $action);

		$this->session->set_flashdata('productblocked', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('product_successfully') . $newaction . '</div>');
		$result = 'action';

		echo json_encode($result);
	}


	//ACTIVATE/DEACTIVATE PRODUCT SUPPLIER
	public function activationActionsupplier()
	{

		$productId = $this->global_model->sanitizeString($this->input->post('productId'));
		$currentStatus = $this->global_model->getItem('supplier_product', 'id', $productId, 'status');
		if ($currentStatus == 0) {

			//if current status=0 ( deactivated ) => activate the product
			//by changing status to 1
			$status = 1;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('activated');
		} else {

			//if current status=1 ( active ) => deactivate the product
			//by changing status to 0
			$status = 0;
			//$newaction recerved for the displaying the alert
			$newaction = $this->lang->line('deactivated');
		}
		$action = array(
			'status' => $status
		);
		$this->db->where(['id' => $productId])->update('supplier_product', $action);

		$this->session->set_flashdata('productblocked', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('product_successfully') . $newaction . '</div>');
		$result = 'action';
		//redirect('products');
		echo json_encode($result);
	}

	//SAVE NEW CATEGORY -- NEW CATEGORY PAGE
	public function storecategory()
	{
		//form validation
		$this->form_validation->set_rules('categoryName', $this->lang->line('category_name'), 'trim|required|is_unique[product_categories.category_name]', array(
			'is_unique'     => $this->lang->line('already_exists')
		));
		if ($this->form_validation->run()) {
			$cat = array(
				'category_name'        => $this->global_model->sanitizeString($this->input->post('categoryName')),
				'category_description' => $this->global_model->sanitizeString($this->input->post('categoryDescription')),
				'warehouse_id'         => $this->session->userdata('warehouseid')
			);
			//inseert
			$this->db->insert('product_categories', $cat);
			$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('category_added_success') . '</div>');
			redirect('categories');
		} else {
			$this->session->set_flashdata('errors', validation_errors());
			$this->session->set_flashdata('data', $cat);
			redirect(base_url('product/createcategory'));
		}
	}


	public function storesubcategory()
	{
		$category_id = $this->global_model->sanitizeString($this->input->post('productCategory'));
		$sub_category_name = $this->global_model->sanitizeString($this->input->post('new_sub_category'));


		$exists = $this->db->get_where('product_sub_categories', [
			'category_id' => $category_id,
			'sub_category_name' => $sub_category_name
		])->num_rows();

		if ($exists > 0) {

			$this->session->set_flashdata('errors', '<div class="alert alert-danger">'  . $this->lang->line('already_exists_sub_category') . '</div>');
			redirect(base_url('subcategories'));
		}


		$cat = array(
			'category_id' => $category_id,
			'sub_category_name' => $sub_category_name,
			'category_description' => $this->global_model->sanitizeString($this->input->post('new_sub_category_decription')),
			'warehouse_id' => $this->session->userdata('warehouseid'),
			'status' => '1',
		);


		$this->db->insert('product_sub_categories', $cat);
		$this->session->set_flashdata('addsuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('subcategory_added_success') . '</div>');
		redirect(base_url('subcategoriesList'));
	}


	//SAVE NEW CATEGORY -- NEW PRODUCT PAGE
	public function saveNewCategory()
	{
		$cat = array(
			'category_name'        => $this->global_model->sanitizeString($this->input->post('categoryName')),
			'category_description' => $this->global_model->sanitizeString($this->input->post('categoryName')),
			'warehouse_id'         => $this->session->userdata('warehouseid')
		);


		$this->db->insert('product_categories', $cat);
		$inserted_id = $this->db->insert_id();


		$categories = $this->global_model->RetreiveData('product_categories', '');

		$result = [
			'rowId'      => $inserted_id,
			'categories' => $categories
		];

		echo json_encode($result);
	}

	//SAVE NEW UNIT -- NEW PRODUCT PAGE
	public function saveNewUnit()
	{
		$unit = array(
			'code'        => $this->global_model->sanitizeString($this->input->post('unitCode')),
			'designation' => $this->global_model->sanitizeString($this->input->post('unitName'))
		);
		//inseert
		$this->db->insert('measuring_units', $unit);
		$result['rowId'] = $this->db->insert_id();

		echo json_encode($result);
	}



	public function saveNewDepartment()
	{
		$department_name = $this->global_model->sanitizeString($this->input->post('department_name'));


		$existing_department = $this->db->get_where('department', ['department_name' => $department_name])->row_array();

		if ($existing_department) {
			$result = [
				'status' => 'error',
				'message' => 'Department name already exists!'
			];
			echo json_encode($result);
			return;
		}


		$unit = [
			'department_name' => $department_name,
		];
		$this->db->insert('department', $unit);
		$inserted_id = $this->db->insert_id();


		$department = $this->global_model->RetreiveData('department', '');

		$result = [
			'status'     => 'success',
			'rowId'      => $inserted_id,
			'department' => $department
		];
		echo json_encode($result);
	}




	public function updateNewDepartment()
	{
		$department_name = $this->global_model->sanitizeString($this->input->post('department_name'));
		$departmentid = $this->global_model->sanitizeString($this->input->post('departmentid'));

		// Check if department name already exists but with a different department ID
		$this->db->where('department_name', $department_name);
		$this->db->where('department_id !=', $departmentid);
		$existing_department = $this->db->get('department')->row_array();

		if ($existing_department) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Department name already exists!'
			]);
			return;
		}

		// Update department
		$this->db->where('department_id', $departmentid)->update('department', ['department_name' => $department_name]);

		// Fetch updated department list
		$department = $this->global_model->RetreiveData('department', '');

		echo json_encode([
			'status' => 'success',
			'rowId' => $departmentid,
			'department' => $department
		]);
	}


	public function productDimensions()
	{

		$user_id = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');
		$data['products'] = $this->product_model->get_products_by_user($user_id, $warehouse_id);
		$data['title'] = $this->lang->line('product_dimensions');
		$data['activemenu'] = 'prodim';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/dimensions');
		$this->load->view('inc/footer');
	}

	public function disabledDimensions()
	{

		$data['products'] = $this->global_model->RetreiveData('products', '');
		$data['title'] = $this->lang->line('product_dimensions');
		$data['activemenu'] = 'prodim';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/disableddimensions');
		$this->load->view('inc/footer');
	}

	//DISPLAY DIMENSION WHEN SELECTING A PRODUCT FROM THE LIST
	public function displayDimensions()
	{

		$productId = $this->global_model->sanitizeString($this->input->post('productId'));
		$data = $this->global_model->RetreiveRow('dimensions', ['product_id' => $productId]);
		echo json_encode($data);
	}

	//UPDATE PRODUCT DIMENSIONS
	public function saveDimensions()
	{
		$id = $this->global_model->sanitizeString($this->input->post('productDim_products'));
		$data = array(
			'length_pr' => $this->global_model->sanitizeString($this->input->post('productDim_length')),
			'width_pr'  => $this->global_model->sanitizeString($this->input->post('productDim_width')),
			'height_pr' => $this->global_model->sanitizeString($this->input->post('productDim_height')),
			'weight_pr' => $this->global_model->sanitizeString($this->input->post('productDim_weight')),
			'units_pr'  => $this->global_model->sanitizeString($this->input->post('productDim_units'))
		);

		$product = array(
			'length_pr' => $data['length_pr'],
			'width_pr' => $data['width_pr'],
			'height_pr' => $data['height_pr'],
			'weight_pr' => $data['weight_pr'],
			'units_pr' => $data['units_pr']
		);

		$this->db->where(['product_id' => $id])->update('dimensions', $product);
		$this->session->set_flashdata('updatesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('dimensions_updated_success') . '</div>');

		redirect('product/productDimensions');
	}

	// ADD NEW PRODUCT STCK
	public function addNewStock()
	{

		$data['title'] = $this->lang->line('add_stock');
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'addstk';

		$user_id = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');

		$data['products'] = $this->product_model->get_products_by_user($user_id, $warehouse_id);
		$data['destinations'] = $this->global_model->RetreiveData('warehouses', ['id' => $warehouse_id]);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['customers'] = $this->users_model->get_customers_of_warehouse();

		// get count of barcodes ===
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/addstock');
		$this->load->view('inc/footer');
	}

	//GET PRODUCT NAME FROM SCANNED BARCODE
	public function getProductFromBarcode()
	{
		$barcode =  $this->global_model->sanitizeString($this->input->post('barcode'));
		// retreive product name
		$productId = $this->global_model->getItem('products', 'product_barcode', $barcode, 'product_id');
		$productStock = productInventory($productId, $this->session->userdata('warehouseid'));

		$result = array(
			'productId'    => $productId,
			'productStock' => $productStock
		);
		echo json_encode($result);
	}

	//SAVE NEW STOCK -- ADD STOCK PAGE
	public function saveStock()
	{
		$product_id = $this->global_model->sanitizeString($this->input->post('addStockProduct1'));
		$quantity = (int)$this->global_model->sanitizeString($this->input->post('addStockQty'));
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id = $this->session->userdata('userid');
		$reference = $this->global_model->sanitizeString($this->input->post('addStockReference')) ?: 'Manual stock add';

		// Validate inputs
		if (!$product_id || $quantity <= 0) {
			$this->session->set_flashdata('addStockError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Invalid product or quantity</div>');
			redirect('product/addNewStock');
			return;
		}

		// Get current stock for reference (like bulk upload does)
		$current_stock = productInventory($product_id, $warehouse_id);

		// Determine if user is admin - only user_type=1 gets direct stock, all others get requests
		$user_data = $this->db->select('user_type')->where('id', $user_id)->get('users')->row();
		$is_admin = ($user_data && $user_data->user_type == 1);
		$status = $is_admin ? 'stocked' : 'requested';

		// Generate unique barcodes first to avoid duplicates
		$product = $this->global_model->getSingleRow('products', ['product_id' => $product_id], 'product_barcode, sku_part_number');
		$barcodePrefix = '';
		if (!empty($product->product_barcode)) {
			$barcodePrefix = $product->product_barcode;
		} else if (!empty($product->sku_part_number)) {
			$barcodePrefix = $product->sku_part_number;
		}

		// Find the highest existing serial number for this product
		$highestSerial = $this->getHighestSerialNumber($product_id, $warehouse_id, $barcodePrefix);

		// Create individual addstock_request entries with unique barcodes
		$request_ids = [];
		for ($i = 1; $i <= $quantity; $i++) {
			$serialNumber = $highestSerial + $i;
			$barcode = $barcodePrefix . '-' . $serialNumber;
			
			$addstock_data = [
				'barcode' => $barcode, // Generate unique barcode immediately
				'product_id' => $product_id,
				'date' => $this->input->post('addStockDate') ?: date('Y-m-d'),
				'warehouse_id' => $warehouse_id,
				'current_stock' => $current_stock,
				'reference' => $reference,
				'quantity' => 1, // Individual unit
				'status' => $status,
				'created_datetime' => date('Y-m-d H:i:s'),
				'requested_by' => $user_id
			];

			$this->db->insert('addstock_request', $addstock_data);
			$request_id = $this->db->insert_id();
			if ($request_id) {
				$request_ids[] = $request_id;
			}
		}

		if (empty($request_ids)) {
			$this->session->set_flashdata('addStockError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("stock_not_added") . '</div>');
			redirect('product/addNewStock');
			return;
		}

		// If admin, also add to inventory immediately (like bulk upload does)
		if ($is_admin) {
			$inventory_data = [
				'dateinventory' => date('Y-m-d'),
				'inn' => $quantity,
				'out_inv' => 0,
				'product_id' => $product_id,
				'warehouse_id' => $warehouse_id,
				'transfer_id' => 0,
				'delivery_id' => 0,
				'order_id' => 0,
				'stock_id' => $request_ids[0], // Link to first request
				'lot' => $reference,
				'return_id' => 0,
				'user_id' => $user_id
			];
			$this->db->insert('inventory', $inventory_data);
		}

		// For admin users, also create barcode_manage entries with the same barcodes
		if ($is_admin) {
			try {
				for ($i = 1; $i <= $quantity; $i++) {
					$serialNumber = $highestSerial + $i;
					$barcode = $barcodePrefix . '-' . $serialNumber;
					
					$barcodeData = [
                        'stock_id' => $request_ids[0],
						'product_id' => $product_id,
						'barcode' => $barcode,
						'warehouse_id' => $warehouse_id,
						'created_datetime' => date('Y-m-d H:i:s'),
					];
					$this->db->insert('barcode_manage', $barcodeData);
				}
			} catch (Exception $e) {
				// Continue if barcode generation fails
			}
		}

		// Set success message based on status
		if ($is_admin) {
			$this->session->set_flashdata('addStockSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Stock added successfully to inventory</div>');
		} else {
			$this->session->set_flashdata('addStockSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> Stock request created successfully (pending approval)</div>');
		}

		redirect('product/addNewStock');
	}

	// Helper method to get the highest existing serial number for a product
	private function getHighestSerialNumber($product_id, $warehouse_id, $barcodePrefix)
	{
		// Check both barcode_manage and addstock_request tables for existing serials
		$highestSerial = 0;
		
		// Check barcode_manage table
		$this->db->select('barcode');
		$this->db->from('barcode_manage');
		$this->db->where('product_id', $product_id);
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->like('barcode', $barcodePrefix . '-', 'after');
		$barcodes = $this->db->get()->result();
		
		foreach ($barcodes as $barcode) {
			$serialPart = str_replace($barcodePrefix . '-', '', $barcode->barcode);
			if (is_numeric($serialPart)) {
				$serialNumber = (int)$serialPart;
				if ($serialNumber > $highestSerial) {
					$highestSerial = $serialNumber;
				}
			}
		}
		
		// Check addstock_request table
		$this->db->select('barcode');
		$this->db->from('addstock_request');
		$this->db->where('product_id', $product_id);
		$this->db->where('warehouse_id', $warehouse_id);
		$this->db->like('barcode', $barcodePrefix . '-', 'after');
		$addstockBarcodes = $this->db->get()->result();
		
		foreach ($addstockBarcodes as $barcode) {
			$serialPart = str_replace($barcodePrefix . '-', '', $barcode->barcode);
			if (is_numeric($serialPart)) {
				$serialNumber = (int)$serialPart;
				if ($serialNumber > $highestSerial) {
					$highestSerial = $serialNumber;
				}
			}
		}
		
		return $highestSerial;
	}

	//GET SINGLE PRODUCT VOLUME AND SEND TO AJAX REQUEST
	public function getProductVolume()
	{
		$productId     = $this->global_model->sanitizeString($this->input->post('productId'));
		$warehouseId   = $this->session->userdata('warehouseid');
		$productVolume = $this->product_model->singleProductVolume($productId);
		$storageVolume = $this->storage_model->max_shelf_volume($warehouseId);

		$result = array(
			'prodVolume' => $productVolume,
			'storVolume' => $storageVolume
		);

		echo json_encode($result);
	}

	// ADD RACKING DYNAMICALLY FOR THE ADDED STOCK
	public function addStockLocations()
	{
		$volume    = $this->input->post('volume');
		$nbShelves = $this->input->post('nbShelves');
		$locations = $this->product_model->addStockRacking($volume, $nbShelves);
		echo json_encode($locations);
	}

	// GET PRODUCT BARCODE FROM SELECTED NAME
	public function getProductBarcode()
	{
		$productId =  $this->global_model->sanitizeString($this->input->post('productId'));
		// retreive product barcode
		if (!empty($productId)) {
			$product = $this->global_model->getSingleRow('products', ['product_id' => $productId],  'product_barcode, sku_part_number');
			$productStock = productInventory($productId, $this->session->userdata('warehouseid'));

			// Get the base barcode (prefix for serial generation)
			$barcodePrefix = '';
			if (!empty($product->product_barcode)) {
				$barcodePrefix = $product->product_barcode;
			} else if (!empty($product->sku_part_number)) {
				$barcodePrefix = $product->sku_part_number;
			}

			// Serial number should start from current stock + 1 (info only)
			// Do NOT append the next serial to the prefilled value. We only return the prefix
			// so the admin can enter the exact serial manually without numeric auto-suffixes.
			$nextSerialNumber = $productStock + 1;
			$generatedBarcode = $barcodePrefix; // no numeric suffix here

			$result = array(
				'productBarcode' => $generatedBarcode, // Full barcode with next serial
				'productBarcodePrefix' => $barcodePrefix, // Just the prefix
				'productItemCode' => $product->sku_part_number,
				'productStock'   => $productStock,
				'productId'      => $productId,
				'barcodeStartFrom' => $nextSerialNumber,
				'nextSerialNumber' => $nextSerialNumber
			);

			$barcode =  $this->global_model->sanitizeString($this->input->post('barcode'));
			if (!empty($barcode)) {
				// retreive product name
				$productId = $this->global_model->getItem('products', 'product_barcode', $barcode, 'product_id');
				$productStock = productInventory($productId, $this->session->userdata('warehouseid'));

				$result = array(
					'productId'    => $productId,
					'productStock' => $productStock
				);
			}
		} else {
			$result = [];
		}
		echo json_encode($result);
	}

	// PRODUCT MVTs
	public function productMvt()
	{
		$productId = $this->input->post('productId');
		$data = $this->product_model->displayProductMvt($productId);
		echo json_encode($data);
	}

	//PRODUCTS OF A SUPPLIER
	public function getSupplierProducts()
	{
		$supplierId = $this->global_model->sanitizeString($this->input->post('supplierId'));
		$data = $this->product_model->getSuppProducts($supplierId);
		echo json_encode($data);
	}

	//SAVE NEW PRODUCT FROM LPO PAGE
	public function saveProductFromLPO()
	{
		//array of posted values to use to save data or to remember posted inputs
		$data = array(
			'productBarcode' => $this->global_model->sanitizeString($this->input->post('productCode')),
			'productName' => $this->global_model->sanitizeString($this->input->post('productName')),
			'productCategory' => $this->global_model->sanitizeString($this->input->post('productCategory')),
			'productSupplier' => $this->global_model->sanitizeString($this->input->post('productSupplier')),
			'productUnit' => $this->global_model->sanitizeString($this->input->post('productUnit')),
			'productVat' => 0,
			'productCost' => 0,
			'productPrice' => 0,
			'minStock' => 0,
			'secStock' => 0,
			'maxStock' => 0,
			'productAlert' => 0,
			'productLength' => 0,
			'productWidth' => 0,
			'productHeight' => 0,
			'productWeight' => 0
		);

		$product = array(
			'product_barcode' => $data['productBarcode'],
			'product_name' => $data['productName'],
			'category_id' => $data['productCategory'],
			'supplier_id' => $data['productSupplier'],
			'product_unit' => $data['productUnit'],
			'tax_id' => $data['productVat'],
			'min_stock' => $data['minStock'],
			'sec_stock' => $data['secStock'],
			'max_stock' => $data['maxStock'],
			'alert_units' => $data['productAlert'],
			'warehouse_id' => $this->session->userdata('warehouseid'),
		);

		$this->db->insert('products', $product);
		$productId = $this->db->insert_id();
		if ($productId) {
			//insert prices
			$price = array(
				'cost' => $data['productCost'],
				'selling_price' => $data['productPrice'],
				'warehouse_id' => $this->session->userdata('warehouseid'),
				'product_id' => $productId,
			);
			$this->db->insert('price', $price);
			//insert storage information
			$storage = array(
				'product_id' => $productId,
				'length_pr'  => $data['productLength'],
				'width_pr'   => $data['productWidth'],
				'height_pr'  => $data['productHeight'],
				'weight_pr'  => $data['productWeight'],
			);
			$this->db->insert('dimensions', $storage);
			$result['msg'] = 'productadded';
			$result['supplierProducts'] = $this->product_model->getSuppProducts($data['productSupplier']);
		} else {
			$result['msg'] = 'productnotadded';
		}

		echo json_encode($result);
	}

	//ADD NEW PRODUCT TO PACKAGE LIST --PACKAGE BARCODING PAGE
	public function addProductToPackageList()
	{
		$prId = $this->global_model->sanitizeString($this->input->post('prId'));
		$qty = $this->global_model->sanitizeString($this->input->post('qty'));
		$result = $this->product_model->addProductToPackageList($prId, $qty);
		echo json_encode($result);
	}

	//PACKAGE BARCODING
	public function packageBarcoding()
	{

		$data['title']      = $this->lang->line('package_barcoding');
		$data['activemenu'] = 'packbar';
		$user_id = $this->session->userdata('userid');
		$warehouse_id = $this->session->userdata('warehouseid');
		$data['products'] = $this->product_model->get_products_by_user($user_id, $warehouse_id);

		$data['clients']  = $this->users_model->get_customers_of_warehouse();

		if ((!empty($this->session->flashdata('package_id')))) {
			$data['barcodingRow'] = $this->global_model->RetreiveRow('barcoding_packs', ['warehouse_id' => $warehouse_id]);
			$data['packRow']      = $this->global_model->RetreiveRow('packages', ['warehouse_id' => $warehouse_id, 'package_id' => $this->session->flashdata('package_id')]);
			$data['packDetails']  = $this->global_model->RetreiveData('package_details', ['package_id' => $this->session->flashdata('package_id')]);
		}
		$data['applicationRow']   = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('pickpack/packagebarcoding');
		$this->load->view('inc/footer');
	}

	//SAVE NEW PACKAGE 
	public function storepackage()
	{
		$packageCode = 'PCK' . date('y') . date('m') . date('d') . date('h') . date('i') . date('s') . substr(str_repeat(0, 4) . (intval($this->global_model->getLastId('packages', 'package_id')) + 1), -4);
		//insert package
		$package = array(
			'package_code'     => $packageCode,
			'datetime' 		   => date("Y-m-d"),
			'warehouse_id' 	   => $this->session->userdata('warehouseid'),
			'client_id'		   => $this->global_model->sanitizeString($this->input->post('packageBarcode_customers')),
			'shipping_address' => $this->global_model->sanitizeString($this->input->post('packageBarcode_clientShipAdr')),
			'agent_id' 		   => $this->session->userdata('userid')
		);

		$this->db->insert('packages', $package);
		$package_id = $this->db->insert_id();
		if ($package_id) {
			$result = array();
			foreach ($this->input->post("packBarPrId") as $key => $val) {
				$volume = $this->product_model->singleProductVolume($this->input->post('packBarPrId')[$key]) * floatval($this->input->post('packBarPrQty')[$key]);
				$weight = $this->product_model->singleProductWeight($this->input->post('packBarPrId')[$key]) * floatval($this->input->post('packBarPrQty')[$key]);
				$result[] = array(
					'package_id'   => $package_id,
					'warehouse_id' => $this->session->userdata('warehouseid'),
					'product_id'   => $this->input->post('packBarPrId')[$key],
					'qty' 	   	   => $this->input->post('packBarPrQty')[$key],
					'volume' 	   => $volume,
					'weight' 	   => $weight
				);
			}
			$this->db->insert_batch('package_details', $result);
			$this->session->set_flashdata('package_id', $package_id);
			redirect('packages/barcoding');
		} else {
			$this->session->set_flashdata('addPackageError', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("package_not_saved") . '</div>');
			redirect('packages/barcoding');
		}
	}

	// code start here date 20/02/2025
	public function print_barcodes()
	{
		$warehouse_id = $this->session->userdata('warehouseid');
		if (!$warehouse_id) {
			echo json_encode(['success' => false, 'message' => 'Invalid warehouse ID']);
			return;
		}

		$existingData = $this->global_model->RetreiveRow('barcode_counting', ['warehouse_id' => $warehouse_id]);
		$barcodingRow = $this->global_model->RetreiveRow('barcoding_products', ['warehouse_id' => $warehouse_id]);

		if ($barcodingRow) {
			$barcode_row = $barcodingRow->barcodes_row;
			$barcode_column = $this->input->post('barcode');

			if (!$barcode_column || !is_numeric($barcode_column)) {
				echo json_encode(['success' => false, 'message' => 'Invalid barcode number']);
				return;
			}

			$data = [
				'warehouse_id' => $warehouse_id,
				'barcode_column' => $barcode_column,
				'barcode_row' => $barcode_row
			];

			if ($existingData) {

				$this->db->where('warehouse_id', $warehouse_id);
				if ($this->db->update('barcode_counting', $data)) {
					echo json_encode(['success' => true, 'message' => 'Barcode data updated successfully']);
				} else {
					echo json_encode(['success' => false, 'message' => 'Failed to update barcode data']);
				}
			} else {

				if ($this->db->insert('barcode_counting', $data)) {
					echo json_encode(['success' => true, 'message' => 'Barcode data inserted successfully']);
				} else {
					echo json_encode(['success' => false, 'message' => 'Failed to insert barcode data']);
				}
			}
		} else {
			echo json_encode(['success' => false, 'message' => 'No barcode data found']);
		}
	}

	// === === Added on 21-02-2025 === ===
	public function stockrequestlist()
	{
		/* 1. Page meta ---------------------------------------------------- */
		$data = [
			'title'      => $this->lang->line('request_stock_list'),
			'activedrop' => 'stkctrl',
			'activemenu' => 'reqstock',
		];

		// Get simple SKU search parameter only
		$searchParams = [
			'sku' => $this->input->get('sku')
		];

		$data['stockrequestlist'] = $this->product_model->getStockRequestsWithSearch(
			(int)$this->session->userdata('warehouseid'), 
			(int)$this->session->userdata('userid'),
			$searchParams
		);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/stockrequestlist');
		$this->load->view('inc/footer');
	}

	public function addnewstockrequest()
	{
		$warehouse_id 			= $this->session->userdata('warehouseid');
		$data['title']          = $this->lang->line('add_stock_request');
		$data['activedrop']     = 'orders';
		$data['activemenu']     = 'addstk';
		$data['products']       = $this->product_model->get_products_by_user($this->session->userdata('userid'), $warehouse_id);
		$data['destinations']   = $this->global_model->RetreiveData('warehouses', ['id' => $warehouse_id]);
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['users']          = $this->users_model->get_store_n_pickPack_agents_of_warehouse();
		$data['customers']      = $this->users_model->get_customers_of_warehouse();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/addstockrequest');
		$this->load->view('inc/footer');
	}

	// Request NEW STOCK -- ADD STOCK PAGE
	public function saveStockRequest()
	{
		$productId = $this->global_model->sanitizeString($this->input->post('addStockProduct1'));
		$quantity = (int)$this->global_model->sanitizeString($this->input->post('addStockQty'));
		$warehouseid = $this->session->userdata('warehouseid');
		$userId = $this->session->userdata('userid');
		$reference = $this->global_model->sanitizeString($this->input->post('addStockReference')) ?: 'Stock request';
		$assign_id = $this->global_model->sanitizeString($this->input->post('assign_to'));
		$date = $this->input->post('addStockDate') ?: date('Y-m-d');
		
		// Validate inputs
		if (!$productId || $quantity <= 0) {
			$this->session->set_flashdata('addStockWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> Invalid product or quantity</div>');
			redirect('products/addstockrequest');
			return;
		}

		// Get current stock
		$current_stock = productInventory($productId, $warehouseid);

		// Determine status based on user type
		$status = 'requested'; // Default for most users
		if ($this->users_model->isCustomUser(intval($userId))) {
			$status = 'user-requested';
		}

		// Generate unique barcodes for each unit
		$product = $this->global_model->getSingleRow('products', ['product_id' => $productId], 'product_barcode, sku_part_number');
		$barcodePrefix = '';
		if (!empty($product->product_barcode)) {
			$barcodePrefix = $product->product_barcode;
		} else if (!empty($product->sku_part_number)) {
			$barcodePrefix = $product->sku_part_number;
		}

		// Find the highest existing serial number for this product
		$highestSerial = $this->getHighestSerialNumber($productId, $warehouseid, $barcodePrefix);

		// Create individual addstock_request entries with unique barcodes (one per unit)
		$request_ids = [];
		for ($i = 1; $i <= $quantity; $i++) {
			$serialNumber = $highestSerial + $i;
			$barcode = $barcodePrefix . '-' . $serialNumber;
			
			$stock = array(
				'date' 			   => $date,
				'assign_id'        => $assign_id,
				'barcode'          => $barcode,
				'current_stock'    => $current_stock,
				'quantity'         => 1, // Individual unit
				'product_id'       => $productId,
				'warehouse_id' 	   => $warehouseid,
				'reference'        => $reference,
				'requested_by'     => $userId,
				'created_datetime' => date('Y-m-d H:i:s'),
				'status'           => $status
			);

			$this->db->insert('addstock_request', $stock);
			$request_id = $this->db->insert_id();
			if ($request_id) {
				$request_ids[] = $request_id;
			}
		}

		if (empty($request_ids)) {
			$this->session->set_flashdata('addStockWarning', '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("stock_request_not_added") . '</div>');
			redirect('products/addstockrequest');
			return;
		}

		// check Barcodes are there or not
		$this->product_model->checkBarcodeData($productId, $warehouseid);

		$this->session->set_flashdata('addStockSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line("stock_request_added_success") . '</div>');

		if ($this->global_model->hasTaskAccess($this->session->userdata('userid'), 78)) {
			redirect(base_url('product/stockrequestlist'));
		} else {
			redirect('products/addstockrequest');
		}
	}

	public function viewrequestdetails()
	{
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'reqstock';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['title'] = $this->lang->line('view_stock_request_details');
		$requestId = $this->input->post('requestId');
		$data['details'] = $details = $this->global_model->RetreiveRow('addstock_request', ['request_id' => $requestId]);
		$data['products'] = $this->global_model->getSingleRow('products', ['status' => 1, 'product_id' => $details->product_id], 'product_id, product_name, product_barcode');
		$data['destinations'] = $this->global_model->getSingleRow('warehouses', ['id' => $this->session->userdata('warehouseid')]);
		$data['images'] = $this->global_model->RetreiveData('stock_in_images', ['request_id' => $requestId]);
		$data['users'] = $this->users_model->get_store_n_pickPack_agents_of_warehouse();
		$data['current_stock'] = productInventory($details->product_id, $this->session->userdata('warehouseid'));

		// Find ALL grouped request IDs for this same product/date/reference/status combination
		// This will allow bulk approval of all serials in the same request batch
		$groupedRequests = $this->db->select('GROUP_CONCAT(request_id ORDER BY request_id) as grouped_ids')
			->from('addstock_request')
			->where('product_id', $details->product_id)
			->where('date', $details->date)
			->where('reference', $details->reference)
			->where('status', $details->status)
			->where('requested_by', $details->requested_by)
			->where('warehouse_id', $details->warehouse_id)
			->get()
			->row();
		
		$data['grouped_request_ids'] = $groupedRequests->grouped_ids ?? $requestId;
		$data['total_quantity'] = $this->db->select('SUM(quantity) as total')
			->from('addstock_request')
			->where('product_id', $details->product_id)
			->where('date', $details->date)
			->where('reference', $details->reference)
			->where('status', $details->status)
			->where('requested_by', $details->requested_by)
			->where('warehouse_id', $details->warehouse_id)
			->get()
			->row()->total ?? $details->quantity;

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/viewstockrequestdetails');
		$this->load->view('inc/footer');
	}

	public function updateStockRequest()
	{
		$request_id       = $this->input->post('request_id');
		$grouped_ids      = $this->input->post('grouped_request_ids'); // Comma-separated list from GROUP_CONCAT
		$status_request   = $this->input->post('status_request'); // array input expected
		$assign_id        = $this->input->post('assign_to');
		$storage_location = $this->input->post('storage_location');
		$date             = $this->input->post('date');
		$reason           = $this->input->post('reason');
		$user_id          = (int) $this->session->userdata('userid');

		if (empty($request_id) || empty($status_request)) {
			$this->session->set_flashdata(
				'stock_request_not_updated',
				'<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> Invalid request data.</div>'
			);
			redirect(base_url('product/stockrequestlist'));
		}

		// Parse grouped IDs if present (for bulk operations), otherwise use single request_id
		$requestIds = [];
		if (!empty($grouped_ids)) {
			$requestIds = array_map('intval', explode(',', $grouped_ids));
		} else {
			$requestIds = [(int)$request_id];
		}

		$status = strtolower(trim($status_request[0]));

		if (in_array($status, ['accept', 'requested'])) {
			// Get the first record to determine product details
			$data = $this->global_model->RetreiveRow('addstock_request', ['request_id' => $requestIds[0]]);

			if (!$data) {
				$this->session->set_flashdata(
					'stock_request_not_updated',
					'<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> Request not found.</div>'
				);
				redirect('product/stockrequestlist');
			}

			$new_stock_id = 'STK-' . str_pad((int) $this->global_model->getLastId('addstock_request', 'request_id') + 1, 4, '0', STR_PAD_LEFT) . '-' . date('y');

			// Update ALL records in the group with the same settings
			$updateData = [
				'status'             => ($status === 'requested') ? 'requested' : 'assigned',
				'assign_id'          => $assign_id,
				'date'               => $date,
				'stock_id'           => $new_stock_id,
				'storage_location'   => $storage_location,
				'request_updated_by' => $user_id
			];

		// For each request_id in the group, ensure barcode_manage entry exists
		foreach ($requestIds as $rid) {
			$reqData = $this->global_model->RetreiveRow('addstock_request', ['request_id' => $rid]);
			if (!$reqData) continue;

			// The barcode was already generated during request creation in saveStockRequest
			// Now we just need to ensure it exists in barcode_manage (if not already there)
			if (!empty($reqData->barcode)) {
				// Check if barcode_manage entry exists
				$existingBarcode = $this->db->where([
					'barcode' => $reqData->barcode,
					'product_id' => $reqData->product_id,
					'warehouse_id' => $reqData->warehouse_id
				])->count_all_results('barcode_manage');

				// Only create if doesn't exist
				if ($existingBarcode == 0) {
					$barcodeData = [
						'product_id' => $reqData->product_id,
						'barcode' => $reqData->barcode,
						'warehouse_id' => $reqData->warehouse_id,
						'is_used' => 0,
						'scan_status' => 0,
						'stock_id' => $rid,
						'asset_location' => $storage_location,
						'selected_barcode_counting' => 0,
						'created_datetime' => date('Y-m-d H:i:s')
					];
					$this->db->insert('barcode_manage', $barcodeData);
				} else {
					// Update existing entry to attach stock_id
					$this->db->where([
						'barcode' => $reqData->barcode,
						'product_id' => $reqData->product_id,
						'warehouse_id' => $reqData->warehouse_id
					])->update('barcode_manage', ['stock_id' => $rid]);
				}
			}

			// Keep the original barcode from the request
			$updateData['barcode'] = $reqData->barcode;

			// Update this specific request
			$this->db->where('request_id', $rid)->update('addstock_request', $updateData);
		}

			$this->session->set_flashdata(
				'stock_request_accepted_success',
				'<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' .
					$this->lang->line("stock_request_accepted_success") . '</div>'
			);
		} else {

			$get_user_type = $this->db->where('id', $user_id)->get('users')->row();

			if (in_array($get_user_type->user_type, getCustomRoleIds()) || in_array($get_user_type->user_type, getCustomerTypeIds())) {
				$status = 'user-cancelled';
			} else {
				$status = 'cancelled';
			}
			// Rejected - apply to ALL grouped request IDs
			$updateData = [
				'status'             => $status,
				'reason'             => $this->global_model->sanitizeString($reason),
				'request_updated_by' => $user_id
			];

			// Update all requests in the group
			$this->db->where_in('request_id', $requestIds)->update('addstock_request', $updateData);

			$this->session->set_flashdata(
				'request_rejected',
				'<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> ' .
					$this->lang->line("stock_request_rejected") . '</div>'
			);
		}

		redirect(base_url('product/stockrequestlist'));
	}

	// === New functionalities of Product === 05-03-2025

	//NEW PRODUCT PAGE
	public function create()
	{

		$data['title']          = $this->lang->line('new_product');
		$data['activemenu']     = 'prod';
		$data['categories']     = $this->global_model->RetreiveData('product_categories', '', 'category_id');
		$data['sub_categories'] = $this->global_model->RetreiveData('product_sub_categories', '', 'sub_category_id');
		$data['units']          = $this->global_model->RetreiveData('measuring_units', '');
		$data['departments']    = $this->global_model->RetreiveData('department', '');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['users']          = $this->users_model->get_customers_in_array();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/create');
		$this->load->view('inc/footer');
	}

	// new function to add product 11/03/2025
	public function store()
	{

		$isAjax = $this->input->is_ajax_request();
		if ($isAjax) {
			header('Content-Type: application/json');
		}

		$response = ['success' => false, 'message' => '', 'last_inserted_id' => null];

		// Validate Barcode Uniqueness (only if provided)
		$barcode = trim((string)$this->input->post('productBarcode'));
		if ($barcode !== '') {
			$existingBarcode = $this->db->get_where('products', ['product_barcode' => $barcode])->row();
			if ($existingBarcode) {
				$response = ['success' => false, 'message' => 'Product barcode already exists!', 'field' => 'productBarcode'];
				if ($isAjax) {
					echo json_encode($response);
					return;
				} else {
					$this->session->set_flashdata('errors', $response['message']);
					$this->session->set_flashdata('data', $this->input->post());
					redirect(base_url('products/new'));
					return;
				}
			}
		}

		// Check if file upload is required
		$productFile = null;
		if (!empty($_FILES['productFile']['name'])) {

			$fileName0 = $_FILES['productFile']['name'];
			$phrase    = substr(md5(uniqid(rand(), true)), 16, 16);
			$ext       = '.' . pathinfo($fileName0, PATHINFO_EXTENSION);

			$productFile = $phrase . $ext;
			$destination = 'uploads/products/' . $productFile;
			$filePath    = $_FILES['productFile']['tmp_name']; // Image file from form upload

			upload_to_gcp($filePath, $destination);
		}

		$description = trim($this->input->post('description'));
		$sku_code    = $this->input->post('sku_part_number');

		if (empty($sku_code)) {
			if (empty($description)) {
				$sku_code = $this->input->post('sku_part_number');
            } else {
                $sku_code = generateShortCode($description, $this->input->post('productName'));
			}
		}

		// Only set client_id if a client is actually selected
		$clientId = $this->input->post('prclient');
		if (empty($clientId)) {
			$clientId = null;
		}

		$data = [
			'product_barcode' => $barcode,
			'product_name'    => $this->input->post('productName'),
			'product_picture' => $productFile,
			'category_id'     => $this->input->post('productCategory'),
			'sub_category_id' => $this->input->post('productSubCategory'),
			'product_unit'    => $this->input->post('productUnit'),
			'product_unit_text' => $this->input->post('product_unit_text'),
			'warehouse_id'    => $this->session->userdata('warehouseid'),
			'description'                  => $description,
			'sku_part_number'              => $sku_code,
			'department_id'                => $this->input->post('department_id'),
			'project_name'                 => $this->input->post('project_name'),
			'pallet'                       => $this->input->post('pallet'),
			'asset_location'               => $this->input->post('asset_location'),
			'asset_own_by'                 => $this->input->post('asset_own_by'),
			'shipper'                      => $this->input->post('shipper'),
			'inbound_wh_ups_date'          => $this->input->post('inbound_wh_ups_date'),
			'awb_no'                       => $this->input->post('awb_no'),
			'sqm'                          => $this->input->post('sqm') ?? 0,
			'item_condition'               => $this->input->post('item_condition'),
			'ups_cost_estimation_sar'      => $this->input->post('ups_cost_estimation_sar'),
			'unspsc_code'                  => $this->input->post('unspsc_code'),
			'asset_classification'         => $this->input->post('asset_classification'),
			'client_id'                    => $clientId,
            'created_at'                   => date('y-m-d'),
		];

		$insert    = $this->db->insert('products', $data);
		$productId = $this->db->insert_id();

		if ($productId) {

			$quantity = (int)($this->input->post('qty') ?? 0);

			// add barcodes when quantity provided
			if ($quantity > 0) {
				$this->product_model->addBarcodeData($productId, $quantity);
			}

			$labels = $this->input->post('label');
			$inputs = $this->input->post('input');

			$custom_inputs = [];

			if (!empty($labels) && is_array($labels)) {
				foreach ($labels as $index => $label) {
					$label = trim($label);
					$input = isset($inputs[$index]) ? trim($inputs[$index]) : '';
					if ($label !== '') {
						$custom_inputs[$label] = $input;
					}
				}
			}

			$custom_inputs_json = json_encode($custom_inputs, JSON_UNESCAPED_UNICODE);

			$this->db->where('product_id', $productId);
			$this->db->update('products', ['custom_inputs' => $custom_inputs_json]);

			$inverntory = [
				'product_id' => $productId,
				'warehouse_id' => $this->session->userdata('warehouseid'),
				'inn' => $quantity,
				'out_inv' => '0',
				'transfer_id' => '0',
				'delivery_id' => '0',
				'order_id' => '0',
				'user_id' => $this->session->userdata('userid'),
				'dateinventory' => date('y-m-d'),
			];

			$this->db->insert('inventory', $inverntory);

			$price = [
				'cost'          => $this->input->post('ups_cost_estimation_sar') ?? 0,
				'selling_price' => 0,
				'warehouse_id'  => $this->session->userdata('warehouseid'),
				'product_id'    => $productId
			];
			$this->db->insert('price', $price);

			$storage = [
				'product_id' => $productId,
				'length_pr'  => $this->input->post('productLength'),
				'width_pr'   => $this->input->post('productWidth'),
				'height_pr'  => $this->input->post('productHeight') ?? 1,
				'weight_pr'  => $this->input->post('productWeight') ?? 1
			];
			$this->db->insert('dimensions', $storage);


			$response = [
				'success' => true,
				'message' => "Product added successfully!",
				'last_inserted_id' => $productId
			];
		} else {
			$response['message'] = "Failed to add product.";
		}

		if ($isAjax) {
			echo json_encode($response);
			return;
		} else {
			if ($response['success']) {
				$this->session->set_flashdata('addProductSuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $response['message'] . '</div>');
				redirect(base_url('products'));
				return; 
			} else {
				$this->session->set_flashdata('errors', $response['message']);
				$this->session->set_flashdata('data', $this->input->post());
				redirect(base_url('products/new'));
				return;
			}
		}
	}

	// 21/03/2025
	public function subCategoryFetch()
	{
		$category_id = $this->input->post('category_id');
		if ($category_id) {
			$sub_categories = $this->db
				->where('category_id', $category_id)
				->order_by('sub_category_id', 'DESC')
				->get('product_sub_categories')
				->result_array();

			if (!empty($sub_categories)) {
				echo json_encode(['status' => 'success', 'data' => $sub_categories]);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'No data available']);
			}
		} else {
			echo json_encode(['status' => 'error', 'message' => 'Invalid category']);
		}
	}

	public function addSubCategory()
	{
		$productCategory = $this->input->post('productCategory');
		$new_sub_category = $this->input->post('new_sub_category');
		$warehouse_id = $this->session->userdata('warehouseid');

		// Check if the sub-category already exists
		$this->db->where('category_id', $productCategory);
		$this->db->where('sub_category_name', $new_sub_category);
		$query = $this->db->get('product_sub_categories');

		if ($query->num_rows() > 0) {
			// Fetch updated product sub-categories
			$product_sub_categories = $this->db->where('category_id', $productCategory)
				->get('product_sub_categories')
				->result_array();

			echo json_encode([
				'status' => 'error',
				'message' => 'This sub-category already exists!',
				'product_sub_categories' => $product_sub_categories
			]);
		} else {
			// Insert new sub-category
			$data = array(
				'category_id' => $productCategory,
				'sub_category_name' => $new_sub_category,
				'warehouse_id' => $warehouse_id,
				'status' => '1'
			);

			if ($this->db->insert('product_sub_categories', $data)) {
				// Fetch updated product sub-categories after insert
				$product_sub_categories = $this->db->where('category_id', $productCategory)
					->get('product_sub_categories')
					->result_array();

				echo json_encode([
					'status' => 'success',
					'product_sub_categories' => $product_sub_categories
				]);
			} else {
				echo json_encode([
					'status' => 'error',
					'message' => 'Failed to add sub-category!',
					'product_sub_categories' => []
				]);
			}
		}
	}

	public function delete_category()
	{
		$this->db->where('category_id', $this->input->post('category_id'))->delete('product_categories');
		echo json_encode(["success" => true]);
	}

	public function delete_department()
	{
		$this->db->where('department_id', $this->input->post('department_id'))->delete('department');
		echo json_encode(["success" => true]);
	}

	public function delete_sub_category()
	{
		$this->db->where('sub_category_id', $this->input->post('sub_category_id'))->delete('product_sub_categories');
		echo json_encode(["success" => true]);
	}

	public function delete_product()
	{
		$productid = $this->input->get('productid');

		if (empty($productid)) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(['success' => false, 'message' => 'Product ID is required']);
				return;
			}
			$this->session->set_flashdata('deleteerror', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Product ID is required</div>');
			redirect('products/stock');
			return;
		}

		// Check if product exists
		$product = $this->db->where('product_id', $productid)->get('products')->row();
		if (!$product) {
			if ($this->input->is_ajax_request()) {
				echo json_encode(['success' => false, 'message' => 'Product not found']);
				return;
			}
			$this->session->set_flashdata('deleteerror', '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Product not found</div>');
			redirect('products/stock');
			return;
		}

		// Delete product and all associated data
		$this->db->where('product_id', $productid)->delete('products');
		$this->db->where('product_id', $productid)->delete('barcode_manage');
		$this->db->where('product_id', $productid)->delete('inventory');
		$this->db->where('product_id', $productid)->delete('addstock_request');

		if ($this->input->is_ajax_request()) {
			echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
		} else {
			$this->session->set_flashdata('deletesuccess', '<div class="alert alert-success"><i class="fa fa-check-circle"></i> ' . $this->lang->line('product_deleted') . '</div>');
			redirect('products/');
		}
	}

	public function delete_supplier_product()
	{
		$this->db->where('id', $this->input->post('productid'))->delete('supplier_product');
		echo json_encode(["success" => true]);
	}

	public function stockDetails($id)
	{
		// Check if user has permission to view stock details
		if (!$this->global_model->hasTaskAccess($this->session->userdata('userid'), 26)) {
			$this->session->set_flashdata('error', 'You do not have permission to view stock details.');
			redirect(base_url('dashboard'));
			return;
		}

		$data['title'] 			= $this->lang->line('Stock_Details');
		$data['activemenu']     = 'inv';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		$data['cycles'] = $this->db
			->where(['warehouse_id' => $this->session->userdata('warehouseid'), 'id' => $id])
			->order_by('id', 'desc')
			->get('stock_cycle_count')
			->row_array();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/stckdetails');
		$this->load->view('inc/footer');
	}

	public function update_barcode_location()
	{
		$id = $this->input->post('id');
		$barcode = trim($this->input->post('barcode'));
		$asset_location = trim($this->input->post('asset_location'));

		if (empty($id) || empty($barcode) || empty($asset_location)) {
			echo json_encode(['status' => false, 'message' => 'Missing required fields']);
			return;
		}

		$updateData = [
			'barcode' => $barcode,
			'asset_location' => $asset_location
		];

		$this->db->where('id', $id);
		$updated = $this->db->update('barcode_manage', $updateData);

		echo json_encode([
			'status' => $updated,
			'message' => $updated ? 'Updated successfully' : 'Update failed'
		]);
	}

	public function currentStockDetails($id)
	{
		// Check if user has permission to view current stock
		if (!$this->global_model->hasTaskAccess($this->session->userdata('userid'), 26)) {
			$this->session->set_flashdata('error', 'You do not have permission to view current stock details.');
			redirect(base_url('dashboard'));
			return;
		}

		$data['title']      = $this->lang->line('Stock_Details');
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'currstock';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['product'] = $this->global_model->getSingleRow('products', ['product_id' => $this->global_model->sanitizeString($id)], 'product_id, product_name, product_barcode, sku_part_number, category_id, sub_category_id, department_id, description');

		$warehouse_id = $this->session->userdata('warehouseid');

		// Accurate available quantity for header counters
		$data['current_stock'] = (int) productInventory((int)$id, (int)$warehouse_id);

		// Available serials only (not consumed, in this warehouse)
		$this->db->select('bm.*');
		$this->db->from('barcode_manage bm');
		$this->db->where('bm.product_id', (int)$id);
		$this->db->where('bm.warehouse_id', (int)$warehouse_id);
		$this->db->where('bm.is_used', 0);
		$this->db->order_by('bm.id', 'DESC');
		$data['barcodingRow'] = $this->db->get()->result();

	// Stock request history: show ALL statuses (requested, assigned, stocked, etc.)
	// Each addstock_request record represents ONE serial, so show each individually
	// Use a subquery to get the LATEST barcode_manage entry for each serial to avoid duplicates
	$sql = "SELECT ar.*, 
			COALESCE(bm.is_used, 0) as is_used, 
			bm.transfer_id, 
			bm.delivery_id, 
			bm.scan_status, 
			bm.cycle_id, 
			t.received_endside,
			CASE 
				-- If request workflow status is not 'stocked', reflect that directly
				WHEN ar.status IN ('requested','assigned','user-requested','user-cancelled','cancelled') THEN ar.status
				-- Otherwise derive state from barcode/manage context (using latest entry only)
				WHEN bm.delivery_id > 0 AND bm.is_used = 1 THEN 'delivered'
				WHEN bm.transfer_id > 0 AND bm.is_used = 1 AND (t.received_endside = 0 OR t.received_endside IS NULL) THEN 'transfer-out'
				WHEN bm.transfer_id > 0 AND (bm.is_used = 0 OR bm.is_used IS NULL) AND t.received_endside = 1 THEN 'transfer-in'
				WHEN bm.cycle_id > 0 AND bm.scan_status = 1 AND (bm.is_used = 0 OR bm.is_used IS NULL) THEN 'cycle'
				ELSE 'stocked'
			END AS oper_state
		FROM addstock_request ar
		LEFT JOIN (
			-- Get the LATEST barcode_manage entry for each barcode to avoid duplicates
			SELECT bm1.*
			FROM barcode_manage bm1
			INNER JOIN (
				SELECT barcode, product_id, MAX(id) as max_id
				FROM barcode_manage
				GROUP BY barcode, product_id
			) bm2 ON bm1.barcode = bm2.barcode AND bm1.product_id = bm2.product_id AND bm1.id = bm2.max_id
		) bm ON bm.barcode = ar.barcode AND bm.product_id = ar.product_id
		LEFT JOIN transfers t ON t.transfer_id = bm.transfer_id
		WHERE ar.product_id = ? AND ar.warehouse_id = ?
		ORDER BY ar.request_id DESC";
	
	$data['stockRequestHistory'] = $this->db->query($sql, [(int)$id, (int)$warehouse_id])->result();

		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/currentstockdetails');
		$this->load->view('inc/footer');
	}

	// Update a single addstock_request row (fields only)
	public function updateStockRequestFields()
	{
		$this->output->set_content_type('application/json');
		$request_id = $this->input->post('request_id');
		if (empty($request_id)) {
			echo json_encode(['success' => false, 'message' => 'Missing request id']);
			return;
		}

		$allowed = [
			'reference','project_name','department','original_delivery_date','reason','inbound_wh_ups_date','shipper','plan_code','item_condition','asset_barcode','storage_location','asset_aisle','original_asset_age','variable_asset_age','container_part_no','check_by','remarks','remarks_02','trip_no','awb_no','pallet'
		];
		$update = [];
		foreach ($allowed as $field) {
			$value = $this->input->post($field);
			if ($value !== null) { $update[$field] = $value; }
		}

		if (empty($update)) {
			echo json_encode(['success' => false, 'message' => 'Nothing to update']);
			return;
		}

		$this->db->where('request_id', $request_id);
		$ok = $this->db->update('addstock_request', $update);
        echo json_encode(['success' => (bool)$ok]);
	}

	// Delete a single addstock_request row
	public function deleteStockRequestEntry()
	{
		$this->output->set_content_type('application/json');
		$request_id = $this->input->post('request_id');
		if (empty($request_id)) { 
			echo json_encode(['success'=>false,'message'=>'Missing request id']); 
			return; 
		}

		// Get the stock request details before deleting
		$stockRequest = $this->db->where('request_id', $request_id)->get('addstock_request')->row();
		
		if (!$stockRequest) {
			echo json_encode(['success'=>false,'message'=>'Stock request not found']); 
			return;
		}

		// Start transaction for data consistency
		$this->db->trans_start();

		// 1. Delete related barcode_manage entries (if any)
		if (!empty($stockRequest->barcode)) {
			$this->db->where('barcode', $stockRequest->barcode);
			$this->db->where('product_id', $stockRequest->product_id);
			$this->db->delete('barcode_manage');
		}

		// 2. If stock was already added to inventory (status='stocked'), remove the inventory entry
		if ($stockRequest->status === 'stocked') {
			// Delete the corresponding inventory IN entry
			$this->db->where('stock_id', $request_id);
			$this->db->where('product_id', $stockRequest->product_id);
			$this->db->where('warehouse_id', $stockRequest->warehouse_id);
			$this->db->where('inn >', 0); // Only delete IN entries, not OUT
			$this->db->delete('inventory');
		}

		// 3. Delete the addstock_request entry itself
		$this->db->where('request_id', $request_id);
		$this->db->delete('addstock_request');

		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			echo json_encode(['success' => false, 'message' => 'Failed to delete stock request']);
		} else {
			echo json_encode(['success' => true, 'message' => 'Stock request deleted successfully']);
		}
	}

	// Get products for a specific customer or current user
	public function getProductsByCustomer()
	{
		$this->output->set_content_type('application/json');

		try {
			$customer_id = $this->input->post('customer_id');
			$warehouse_id = $this->session->userdata('warehouseid');
			$user_id = $this->session->userdata('userid');

			// If no customer_id provided, use the current user
			if (empty($customer_id)) {
				$customer_id = $user_id;
			}

			if (empty($customer_id)) {
				echo json_encode(['success' => false, 'message' => 'Customer ID is required']);
				return;
			}

			// Debug logging
			log_message('debug', 'getProductsByCustomer called with customer_id: ' . $customer_id . ', warehouse_id: ' . $warehouse_id);

			// Get products for the selected customer/user
			$this->db->select('product_id, product_name, sku_part_number, description');
			$this->db->where('client_id', $customer_id);
			$this->db->where('warehouse_id', $warehouse_id);
			$products = $this->db->get('products')->result_array();

			// Debug logging - log actual data
			log_message('debug', 'Found ' . count($products) . ' products for customer ' . $customer_id);
			log_message('debug', 'Sample product data: ' . json_encode($products[0] ?? 'No products'));

			echo json_encode([
				'success' => true,
				'products' => $products,
				'debug' => [
					'customer_id' => $customer_id,
					'warehouse_id' => $warehouse_id,
					'product_count' => count($products),
					'sample_product' => $products[0] ?? null
				]
			]);

		} catch (Exception $e) {
			echo json_encode([
				'success' => false,
				'message' => 'Error fetching products: ' . $e->getMessage()
			]);
		}
	}

	public function check_barcode_exists()
	{
		$barcode = $this->input->post('barcode');
		$exists = $this->db->where('barcode', $barcode)
			->get('barcode_manage')
			->num_rows() > 0;
		echo json_encode(['exists' => $exists]);
	}

	public function bulkProductsList()
	{
		$warehouse_id = (int)$this->session->userdata('warehouseid');

		$start        = (int)$this->input->get('per_page', TRUE);
		$length       = 25;

		$search = $this->input->get('search', TRUE);
		$search = trim($search); // Optional: removes unnecessary spaces

		// Call stored procedure
		$query = $this->db->query("CALL get_products_for_datatable(?, ?, ?, ?)", [
			$start,
			$length,
			$search,
			$warehouse_id
		]);

		$data['products'] = $query->result();

		// Cleanup stored procedure result to avoid "real_escape_string" error
		do {
			if ($result = $this->db->conn_id->store_result()) {
				$result->free();
			}
		} while ($this->db->conn_id->more_results() && $this->db->conn_id->next_result());

		// Count total rows for pagination (filtered)
		$this->db->select('COUNT(*) as total');
		$this->db->from('products p');
		$this->db->where('p.warehouse_id', $warehouse_id);
		if (!empty($search)) {
			$this->db->group_start()
				->like('p.product_barcode', $search)
				->or_like('p.sku_part_number', $search)
				->or_like('p.product_name', $search)
				->group_end();
		}
		$totalRows = $this->db->get()->row()->total;

		// Pagination config
		$config['base_url'] = site_url('product/bulkProductsList') . '?search=' . urlencode($search);
		$config['total_rows'] = $totalRows;
		$config['per_page'] = $length;
		$config['page_query_string'] = TRUE;
		$this->pagination->initialize($config);

		$data['pagination'] = $this->pagination->create_links();
		$data['search']     = $search;

		$this->load->view('products/bulkProductsList', $data);
	}

	// CURRENT STOCK ===================

	public function ajaxSearch()
	{
		$search       = $this->input->get('search', null);
		$start        = (int)$this->input->get('per_page', TRUE);
		$length       = 25;
		$disable_pagination = 0;

		// === Get raw mysqli connection ===
		$mysqli = $this->db->conn_id;

		// === Sanitize inputs ===
		$searchEscaped    = $this->db->escape_str($search);
		$warehouseEscaped = $this->db->escape_str($this->session->userdata('warehouseid'));
		$userIdEscaped = $this->db->escape_str($this->session->userdata('userid'));

		// === Stored procedure call ===
		$sql = "CALL GetProductsWithPaginations('$warehouseEscaped', '$searchEscaped', $length, $start, $disable_pagination, $userIdEscaped)";

		$resultSets = [];
		if ($mysqli->multi_query($sql)) {
			do {
				if ($result = $mysqli->store_result()) {
					$resultSets[] = $result->fetch_all(MYSQLI_ASSOC);
					$result->free();
				}
			} while ($mysqli->more_results() && $mysqli->next_result());
		}

		// === Extract result sets ===
		$products = isset($resultSets[0]) ? $resultSets[0] : [];
		$totalRows = isset($resultSets[1][0]['total_count']) ? (int)$resultSets[1][0]['total_count'] : 0;

		// ✅ Convert product array to array of objects
		$productsData = array_map(function ($item) {
			return (object)$item;
		}, $products);
		$data['products'] = collect($productsData);

		$data['total_rows'] = $productsData;

		// === Pagination config ===
		$config['base_url'] = site_url('product/currentstock') . '?search=' . urlencode($search);
		$config['total_rows'] = $totalRows;
		$config['per_page'] = $length;
		$config['page_query_string'] = TRUE;

		if ($totalRows <= $length) {
			$config['display_pages'] = FALSE;
		}

		// Bootstrap styling
		$config['full_tag_open']  = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['num_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']  = '</span></li>';
		$config['cur_tag_open']   = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']  = '</span></li>';
		$config['next_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['next_tag_close'] = '</span></li>';
		$config['prev_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['prev_tag_close'] = '</span></li>';

		$this->pagination->initialize($config);
		$data['pagination_links'] = $this->pagination->create_links();

		// === Extra data ===
		$data['search'] = $search;
		$data['title'] = $this->lang->line('current_stock');
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'currstock';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		// === Load views ===
		$this->load->view('products/product_rows', [
			'products' => $data['products'],
			'pagination_links' => $data['pagination_links']
		]);
	}

	public function searchInProduct()
	{
		$search = $this->input->get('search', null);
		$start = (int)$this->input->get('per_page', TRUE);
		$length = 25;
		$disable_pagination = 0;

		// === Get raw mysqli connection ===
		$mysqli = $this->db->conn_id;

		// === Sanitize inputs ===
		$searchEscaped    = $this->db->escape_str($search);
		$warehouseEscaped = $this->db->escape_str($this->session->userdata('warehouseid'));
		$userIdEscaped = $this->db->escape_str($this->session->userdata('userid'));

		// === Stored procedure call ===
		$sql = "CALL GetProductsWithPaginations('$warehouseEscaped', '$searchEscaped', $length, $start, $disable_pagination, $userIdEscaped)";

		$resultSets = [];
		if ($mysqli->multi_query($sql)) {
			do {
				if ($result = $mysqli->store_result()) {
					$resultSets[] = $result->fetch_all(MYSQLI_ASSOC);
					$result->free();
				}
			} while ($mysqli->more_results() && $mysqli->next_result());
		}

		// === Extract result sets ===
		$products = isset($resultSets[0]) ? $resultSets[0] : [];
		$totalRows = isset($resultSets[1][0]['total_count']) ? (int)$resultSets[1][0]['total_count'] : 0;

		// ✅ Convert product array to array of objects
		$productsData = array_map(function ($item) {
			return (object)$item;
		}, $products);

		$data['products'] = collect($productsData);
		$data['total_rows'] = $productsData;

		// === Pagination config ===
		$config['base_url'] = site_url('product/index') . '?search=' . urlencode($search);
		$config['total_rows'] = $totalRows;
		$config['per_page'] = $length;
		$config['page_query_string'] = TRUE;

		if ($totalRows <= $length) {
			$config['display_pages'] = FALSE;
		}

		// Bootstrap styling
		$config['full_tag_open']  = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['num_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']  = '</span></li>';
		$config['cur_tag_open']   = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']  = '</span></li>';
		$config['next_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['next_tag_close'] = '</span></li>';
		$config['prev_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['prev_tag_close'] = '</span></li>';

		$this->pagination->initialize($config);
		$data['pagination_links'] = $this->pagination->create_links();
		$data['search'] = $search;
		$data['title'] = $this->lang->line('products');
		$data['activemenu'] = 'prod';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);

		// === Load views ===
		$this->load->view('products/product_list_rows', [
			'products' => $data['products'],
			'pagination_links' => $data['pagination_links']
		]);
	}


	public function currentStock()
	{
		// Check if user has permission to view current stock
		if (!$this->global_model->hasTaskAccess($this->session->userdata('userid'), 26)) {
			$this->session->set_flashdata('error', 'You do not have permission to view current stock.');
			redirect(base_url('dashboard'));
			return;
		}
	
		$search = $this->input->get('search', true);
		$start = (int)$this->input->get('per_page', true);
		$length = 25;
	
		$warehouse_id = $this->session->userdata('warehouseid');
		$user_id = $this->session->userdata('userid');
	
		// ===== Build Query =====
		$this->db->select('
			p.product_id,
			p.product_barcode,
			p.sku_part_number,
			p.project_name,
			p.description,
			p.created_at,
			cat.category_name,
			dep.department_name,
			sub.sub_category_name,
			p.product_name,
			p.product_picture,
			p.status,
			w.warehouseName,
			u.fullName
		');
		$this->db->from('products p');
		$this->db->join('product_categories cat', 'p.category_id = cat.category_id', 'left');
		$this->db->join('product_sub_categories sub', 'p.sub_category_id = sub.sub_category_id', 'left');
		$this->db->join('warehouses w', 'p.warehouse_id = w.id', 'left');
		$this->db->join('users u', 'u.id = p.client_id', 'left');
		$this->db->join('department dep', 'p.department_id = dep.department_id', 'left');
	
		// Filter by warehouse
		if (!empty($warehouse_id)) {
			$this->db->where('p.warehouse_id', $warehouse_id);
		}
	
		// Search filters
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('p.product_barcode', $search);
			$this->db->or_like('p.sku_part_number', $search);
			$this->db->or_like('p.product_name', $search);
			$this->db->or_like('p.description', $search);
			$this->db->or_like('cat.category_name', $search);
			$this->db->or_like('sub.sub_category_name', $search);
			$this->db->group_end();
		}
	
		// Clone query for total count
		$count_query = clone $this->db;
		$totalRows = $count_query->count_all_results('', false);
	
		// Limit and offset for pagination
		$this->db->limit($length, $start);
		$this->db->order_by('p.product_id', 'DESC');
		$query = $this->db->get();
		$products = $query->result();
	
		// === Pagination ===
		$config['base_url'] = base_url('product/currentStock') . '?search=' . urlencode($search ?? ' ');
		$config['total_rows'] = $totalRows;
		$config['per_page'] = $length;
		$config['page_query_string'] = TRUE;
	
		if ($totalRows <= $length) {
			$config['display_pages'] = FALSE;
		}
	
		// Bootstrap pagination
		$config['full_tag_open']  = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['num_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']  = '</span></li>';
		$config['cur_tag_open']   = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']  = '</span></li>';
		$config['next_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['next_tag_close'] = '</span></li>';
		$config['prev_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['prev_tag_close'] = '</span></li>';
	
		$this->pagination->initialize($config);
		$data['pagination_links'] = $this->pagination->create_links();
	
		// === Send Data to View ===
		$data['products'] = $products;
		$data['total_rows'] = $totalRows;
		$data['search'] = $search;
		$data['title'] = $this->lang->line('current_stock');
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'currstock';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['customers'] = $this->users_model->get_customers_of_warehouse();
	
		// === Load Views ===
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/stock', $data);
		$this->load->view('inc/footer');
	}
	



	public function currentStock_old()
	{
		// Check if user has permission to view current stock
		if (!$this->global_model->hasTaskAccess($this->session->userdata('userid'), 26)) {
			$this->session->set_flashdata('error', 'You do not have permission to view current stock.');
			redirect(base_url('dashboard'));
			return;
		}

		$search = $this->input->get('search', null);
		$start = (int)$this->input->get('per_page', TRUE);
		$length = 25;
		$disable_pagination = 0;
		// === Get raw mysqli connection ===
		$mysqli = $this->db->conn_id;

		// === Sanitize inputs ===
		$searchEscaped = $this->db->escape_str($search);
		$warehouseEscaped = $this->db->escape_str($this->session->userdata('warehouseid'));
		$userIdEscaped = $this->db->escape_str($this->session->userdata('userid'));

		// === Stored procedure call ===
		$sql = "CALL GetProductsWithPaginations('$warehouseEscaped', '$searchEscaped', $length, $start, $disable_pagination, $userIdEscaped)";

		$resultSets = [];
		if ($mysqli->multi_query($sql)) {
			do {
				if ($result = $mysqli->store_result()) {
					$resultSets[] = $result->fetch_all(MYSQLI_ASSOC);
					$result->free();
				}
			} while ($mysqli->more_results() && $mysqli->next_result());
		}

		// === Extract result sets ===
		$products = isset($resultSets[0]) ? $resultSets[0] : [];
		$totalRows = isset($resultSets[1][0]['total_count']) ? (int)$resultSets[1][0]['total_count'] : 0;

		$productsData = collect();
		// Convert product array to array of objects
		$productsData = array_map(function ($item) {
			return (object)$item;
		}, $products);

		$productsData = collect($productsData);
		$data['products'] = $productsData;
		$data['total_rows'] = $totalRows;

		// === Pagination config ===
		$config['base_url'] = base_url('product/currentStock') . '?search=' . urlencode($search);
		$config['total_rows'] = $totalRows;
		$config['per_page'] = $length;
		$config['page_query_string'] = TRUE;

		if ($totalRows <= $length) {
			$config['display_pages'] = FALSE;
		}
		// Bootstrap styling
		$config['full_tag_open']  = '<nav><ul class="pagination">';
		$config['full_tag_close'] = '</ul></nav>';
		$config['num_tag_open']   = '<li class="page-item"><span class="page-link">';
		$config['num_tag_close']  = '</span></li>';
		$config['cur_tag_open']   = '<li class="page-item active"><span class="page-link">';
		$config['cur_tag_close']  = '</span></li>';
		$config['next_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['next_tag_close'] = '</span></li>';
		$config['prev_tag_open']  = '<li class="page-item"><span class="page-link">';
		$config['prev_tag_close'] = '</span></li>';
		$this->pagination->initialize($config);
		$data['pagination_links'] = $this->pagination->create_links();

		// === Extra data ===
		$data['search'] = $search;
		$data['title'] = $this->lang->line('current_stock');
		$data['activedrop'] = 'stkctrl';
		$data['activemenu'] = 'currstock';
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$data['customers'] = $this->users_model->get_customers_of_warehouse();

		// === Load views ===
		$this->load->view('inc/header', $data);
		$this->load->view('inc/topheader', $data);
		$this->load->view('inc/sidebar');
		$this->load->view('products/stock', $data);
		$this->load->view('inc/footer');
	}

	// Get categories and subcategories for autocomplete
	public function getCategoriesAndSubcategories()
	{
		$this->output->set_content_type('application/json');
		
		try {
			$warehouse_id = $this->session->userdata('warehouseid');
			
			// Get categories
			$categories = $this->db
				->where('warehouse_id', $warehouse_id)
				->order_by('category_name', 'ASC')
				->get('product_categories')
				->result_array();
			
			// Get subcategories
			$subCategories = $this->db
				->where('warehouse_id', $warehouse_id)
				->order_by('sub_category_name', 'ASC')
				->get('product_sub_categories')
				->result_array();
			
			echo json_encode([
				'success' => true,
				'categories' => $categories,
				'subCategories' => $subCategories
			]);
		} catch (Exception $e) {
			echo json_encode([
				'success' => false,
				'message' => 'Error fetching categories: ' . $e->getMessage()
			]);
		}
	}

	// Update product details (description, category, subcategory)
	public function updateProductDetails()
	{
		$this->output->set_content_type('application/json');
		
		try {
			$product_id = $this->input->post('product_id');
			$description = $this->input->post('description');
			$category_name = $this->input->post('category');
			$sub_category_name = $this->input->post('sub_category');
			
			if (empty($product_id)) {
				echo json_encode(['success' => false, 'message' => 'Product ID is required']);
				return;
			}
			
			$warehouse_id = $this->session->userdata('warehouseid');
			
			// Start transaction
			$this->db->trans_start();
			
			// Handle category
			$category_id = null;
			if (!empty($category_name)) {
				// Check if category exists
				$existing_category = $this->db
					->where('category_name', $category_name)
					->where('warehouse_id', $warehouse_id)
					->get('product_categories')
					->row();
				
				if ($existing_category) {
					$category_id = $existing_category->category_id;
				} else {
					// Create new category
					$this->db->insert('product_categories', [
						'category_name' => $category_name,
						'warehouse_id' => $warehouse_id
					]);
					$category_id = $this->db->insert_id();
				}
			}
			
			// Handle subcategory
			$sub_category_id = null;
			if (!empty($sub_category_name)) {
				// Check if subcategory exists
				$existing_subcategory = $this->db
					->where('sub_category_name', $sub_category_name)
					->where('warehouse_id', $warehouse_id)
					->get('product_sub_categories')
					->row();
				
				if ($existing_subcategory) {
					$sub_category_id = $existing_subcategory->sub_category_id;
				} else {
					// Create new subcategory
					$this->db->insert('product_sub_categories', [
						'sub_category_name' => $sub_category_name,
						'category_id' => $category_id ?: 0,
						'warehouse_id' => $warehouse_id
					]);
					$sub_category_id = $this->db->insert_id();
				}
			}
			
			// Update product
			$update_data = [];
			if (!empty($description)) {
				$update_data['description'] = $description;
			}
			if ($category_id) {
				$update_data['category_id'] = $category_id;
			}
			if ($sub_category_id) {
				$update_data['sub_category_id'] = $sub_category_id;
			}
			
			if (!empty($update_data)) {
				$this->db->where('product_id', $product_id);
				$this->db->update('products', $update_data);
			}
			
			// Complete transaction
			$this->db->trans_complete();
			
			if ($this->db->trans_status() === FALSE) {
				echo json_encode(['success' => false, 'message' => 'Database transaction failed']);
			} else {
				echo json_encode(['success' => true, 'message' => 'Product details updated successfully']);
			}
			
		} catch (Exception $e) {
			echo json_encode(['success' => false, 'message' => 'Error updating product: ' . $e->getMessage()]);
		}
	}
}
