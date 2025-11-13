<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
#[AllowDynamicProperties]
class WarehouseSettings extends CI_Controller {
 
	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->database();
		$this->load->library(['form_validation', 'session']);
		$this->load->model(['users_model', 'global_model', 'product_model', 'warehouse_model', 'storage_model', 'inventory_model']);
		$this->lang->load('info','english');
	}
	
	public function switchLang($language = "") {
		$this->session->set_userdata('site_lang', $language);
		redirect(current_url());
	}
	
	public function index(){
		
		$data['title'] = $this->lang->line('warehouse_settings');
		$data['activemenu'] = 'warset';
		$data['warehouse'] = $this->global_model->RetreiveRow('warehouses', ['id' => $this->session->userdata('warehouseid')]);
		$data['warhDim'] = $this->global_model->RetreiveRow('warh_dimensions', ['warehouseId' => $this->session->userdata('warehouseid')]);
		$data['storage'] = $this->global_model->RetreiveRow('storage_area', ['warehouseId' => $this->session->userdata('warehouseid')]);
		$data['storageRacking'] = $this->global_model->RetreiveRow('storage_racking', ['warehouseId' => $this->session->userdata('warehouseid')]);
		$data['inventorySettings'] = $this->global_model->RetreiveRow('inventory_settings', ['warehouse_id' => $this->session->userdata('warehouseid')]);
		$data['eoqSettings'] = $this->global_model->RetreiveRow('eoq_settings', ['warehouse_id' => $this->session->userdata('warehouseid')]);
		$data['inventorySystems'] = $this->global_model->RetreiveData('inventory_systems','');
		$data['storageSystems'] = $this->global_model->RetreiveData('storage_systems','');
		$data['inventoryTecgniques'] = $this->global_model->RetreiveData('inventory_techniques','');
		$data['pickingMethods'] = $this->global_model->RetreiveData('picking_methods','');
		$data['applicationRow'] = $this->global_model->RetreiveRow('application_settings', ['id' => 1]);
		$this->load->view('inc/header',$data);
		$this->load->view('inc/topheader',$data);
		$this->load->view('inc/sidebar');
		$this->load->view('warhsettings/index');
		$this->load->view('inc/footer');
		
	}
 
	public function lang_vars_js()
	{
		header('Content-Type: application/javascript');

		$vars = [
			'DT_DISPLAY' => $this->lang->line('dt_display'),
			'DT_SHOWING' => $this->lang->line('dt_showing_page'),
			'DT_OF' => $this->lang->line('dt_of'),
			'DT_RECORDS' => $this->lang->line('dt_records_per_page'),
			'DT_PREVIOUS' => $this->lang->line('dt_previous'),
			'DT_NEXT' => $this->lang->line('dt_next'),
			'DT_COPY_ROWS' => $this->lang->line('dt_copy_rows'),
			'DT_EXPORT_EXCEL' => $this->lang->line('dt_export_excel'),
			'DT_EXPORT_CSV' =>$this->lang->line('dt_export_csv'),
			'DT_EXPORT_PDF' =>$this->lang->line('dt_export_pdf'),
			'DT_PRINT' =>$this->lang->line('dt_print'),
			'DT_ROWS_SELECTED' =>$this->lang->line('dt_rows_selected'),
			'DT_SEARCH' =>$this->lang->line('dt_search'),
			'DT_NO_DATA_AVAILABLE' =>$this->lang->line('dt_no_data_available'),
			'DT_TO' =>$this->lang->line('dt_to'),
			'DT_ENTRIES' =>$this->lang->line('dt_entries'),
			'DT_SHOWING_ENT' =>$this->lang->line('dt_showing'),
			
             
			'SELECT_OPTION' => $this->lang->line('select') ,
			'ALERT_FIELD_EMPTY' => $this->lang->line('field_empty') , // 30 places all over
 
			'ALERT_UNIT_ADDED_SUCCESS' => $this->lang->line('unit_added_success') , // unit page

			'ALERT_REMOVE_ROW' => $this->lang->line('alert_confirm_action') ,
 			'ALERT_UPDATE_FAIL' => $this->lang->line('alert_update_fail') , 
			'ALERT_VOLUME_EMPTY' => $this->lang->line('alert_volume_not_filled') ,
			'ALERT_SHELVES_EMPTY' => $this->lang->line('alert_shelves_not_filled') ,
			'SHELF' => $this->lang->line('shelf') ,
 
			'ALERT_ITEM_EXIST' => $this->lang->line('selected_product_already_exists') ,
		 
			'ALERT_PICKED_VOLUME_OVER' => $this->lang->line('alert_picked_volume_over') ,
			'ALERT_PICKED_VOLUME_OVER_2' => $this->lang->line('alert_picked_volume_over_2') ,
			'ALERT_PICKED_VOLUME_OVER_3' => $this->lang->line('alert_picked_volume_over_3') ,
			'ALERT_PICKED_VOLUME_OVER_4' => $this->lang->line('alert_picked_volume_over_4') ,
			'ALERT_PICKED_VOLUME_LESS' => $this->lang->line('alert_picked_volume_less') ,
 
			'ALERT_alert' => $this->lang->line('alert_alert') ,
			'ALERT_success' => $this->lang->line('alert_success') , // Success 
			'ALERT_FAVICON_EXT' => $this->lang->line('alert_favicon_extension') , // not found 
			'ALERT_QTY_ERROR' => $this->lang->line('alert_qty_error') ,
			'ALERT_NEGATIVE_VALUE' => $this->lang->line('alert_negative_value'),
			'SELECT_WAREHOUSE' => $this->lang->line('select_warehouse')
		];
 
		foreach ($vars as $key => $value) {
			echo "var {$key} = " . json_encode($value, JSON_UNESCAPED_UNICODE) . ";\n";
		}
	}
 
	public function generate_lang_js()
    {
        $this->load->helper('file');
        $this->load->helper('url');

        $this->load->library('session');

        ob_start();
        header('Content-Type: application/javascript');
        $this->load->view('js/lang_vars.js'); // generate JS content via PHP
        $js = ob_get_clean();

        // Write to public cache file (once)
        write_file(FCPATH . 'assets/cache/lang-vars.js', $js);

        echo $js; // optionally serve immediately too
    }
	 
 
}