<?php
	class Inventory_model extends CI_Model {
		
		function __construct(){
			parent::__construct();
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');
			$this->load->library('session');
			$this->load->database();
			$this->load->model('global_model');
			
		}
		
		//CALCULATE  EOQ
		public function calculateEOQ($productId, $startDate, $endDate, $nbMonths)
		{
			$holdingCost = floatval($this->global_model->getItem('eoq_settings', 'warehouse_id',$this->session->userdata('warehouseid'),'holdingCost'));
			$orderingCost = floatval($this->global_model->getItem('eoq_settings', 'warehouse_id',$this->session->userdata('warehouseid'),'orderingCost'));
			$orderDemand = floatval($this->product_model->periodicSoldQty($productId, $startDate, $endDate));
			if($orderDemand > 0) {
				$eoq = sqrt((2*$orderingCost*$holdingCost*$nbMonths/12)/floatval($orderDemand));
			} else {
				$eoq=0;
			}

			return($eoq);
		}
		
		//PRODUCT STORAGE POSITIONS
		public function displayProductStoragePos($productId)
		{
			$content='';
			 
			$barcodingRow = $this->global_model->RetreiveData('barcode_manage', ['product_id' => $this->global_model->sanitizeString($productId), 'is_used' => 0, 'asset_location!='=>null], 'id', 'DESC');
			 
				if(!empty($barcodingRow)){ foreach($barcodingRow as $record) {
					$productData = $this->global_model->getSingleRow('products', ['product_id'=>$productId], 'product_name,sku_part_number');

					$content .='<tr class="storagepos-row">';
					$content .='<td>'.$record->barcode.'</td>';
					$content .='<td>'.$productData->product_name.'</td>';
					$content .='<td>'.$productData->sku_part_number.'</td>';
					$content .='<td>'.$record->asset_location.'</td>';
					$content .='</tr>';

				}
			} else {
				$content =  '<tr class="storagepos-row"><td colspan="6"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> '.$this->lang->line("no_pos_found").'</div></td></tr>';
			}
			return $content;
		}
		 
		public function getCycleAssignedUser($productId){
			$getCycleId    = $this->global_model->getItemMultiConditions('stock_cycle_count_details', ['product_id'=>$productId, 'status'=>'pending'] , 'cycle_id');
 
			if (!empty($getCycleId)){
				$getAssignedId = $this->global_model->getItem('stock_cycle_count','id', $getCycleId, 'assign_id' );

				$assignedName = $this->global_model->getItem('users', 'id', $getAssignedId, 'fullName');

				return $assignedName;
			}
			return null;
		}
	  
		public function displayStockCycleDetails($cycleId = null)
		{

			if ($cycleId === null) {
				$cycleId = $this->uri->segment(3); 
			}

			$warehouseId = $this->session->userdata('warehouseid');

			$this->db->select('p.product_id, p.product_name, p.product_barcode, p.sku_part_number, sccd.status as product_status, sccd.barcode');
			$this->db->from('stock_cycle_count_details sccd');
			$this->db->join('products p', 'sccd.product_id = p.product_id', 'left');
			$this->db->where('sccd.cycle_id', $cycleId);

			$products = $this->db->get()->result();

			$content = '';
			foreach ($products as $record) {
				$inventory = productInventory($record->product_id, $warehouseId);

				if ($record->product_status)
				$status = ($record->product_status=='pending')?'Not Accepted':'Accepted';


				$content .= '<tr>';
				$content .= '<td class="text-center">'.($record->product_name ?? 'NA').'</td>';
				$content .= '<td class="text-center">'.$record->sku_part_number.'</td>';
				$content .= '<td class="text-center">'.$record->barcode.'</td>';
				$content .= '<td class="text-center">'.$this->global_model->setNumberFormat($inventory).'</td>';
				$content .= '<td class="text-center">'.ucfirst($status).'</td>';
				$content .= '</tr>';
			}

			return $content;
		}
  
	}
?>