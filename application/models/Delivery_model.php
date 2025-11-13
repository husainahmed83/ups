<?php
	class Delivery_model extends CI_Model {
		
		function __construct(){
			parent::__construct();
			$this->load->helper(array('form', 'url'));
			$this->load->library(['form_validation','session']);
			$this->load->database();
			$this->load->model(['global_model', 'warehouse_model']); 
			
		}
		
		//ADD PRODUCT TO ORDER
		public function addProductToCustomerOrder( $prId, $qty)
		{
			$content = '';
			$content .='<tr>';
            $content .='<td><input type="hidden" name="orderPrId[]" value="'.$prId.'">'.$this->global_model->getItem('products', 'product_id', $prId, 'sku_part_number').'</td>';
			$content .='<td>'. ($this->global_model->getItem('products', 'product_id', $prId, 'product_name')??'NA') .'</td>';
            $content .='<td class="text-left">'
                .'<input type="hidden" name="orderPrQty[]" value="'.((int)$qty).'">'
                .'<span class="qty-val">'.((int)$qty).'</span> '
                .'<span class="unit">'.$this->global_model->getProductUnit($prId).'</span>'
                .'</td>';
			$content .='<td class="text-center"><button type="button" class="btn btn-sm btn-danger removeRow" title="'.$this->lang->line('remove').'"><i class="fa fa-times-circle"></i></button> </td>';
			$content .='</tr>';
			return $content;
		}
		
		//TOTAL VOLUME OF A CUSTOMER ORDER
		public function orderVolume( $orderId) {
			$this->db->select("SUM(volume) as sumVolume ");
			$this->db->from('clientorder_details');
			$this->db->where('order_id', $orderId);
			$query = $this->db->get();
			if($row = $query->row()){
				return ($row->sumVolume);
			} else {
				return 0;
			}
		}
		
		//TOTAL WEIGHT OF A CUSTOMER ORDER
		public function orderWeight ($orderId) {
			$this->db->select("SUM(weight) as sumWeight ");
			$this->db->from('clientorder_details');
			$this->db->where('order_id', $orderId);
			$query = $this->db->get();
			if($row = $query->row()){
				return ($row->sumWeight);
			} else {
				return 0;
			}
		}
		
		//ORDER DETAILS 
		public function displayOrderDetails($orderId)
		{
			$content='';
			$this->db->select("*");
			$this->db->from('clientorder_details');
			$this->db->where('order_id', $orderId);
			$records = $this->db->get();
			if($records->result()) {
				$count = 0;
				foreach($records->result() as $record) {
					$getProduct = $this->global_model->getSingleRow('products', ['product_id' => $record->product_id], 'product_name, product_barcode, sku_part_number');
					$count ++;
					$content .='<tr >';
					$content .='<td>' . ($getProduct->product_barcode ?? 'NA') .'</td>';
					$content .='<td>' . ($getProduct->sku_part_number ?? 'NA') .'</td>';
					$content .='<td>' . ($getProduct->product_name ?? 'NA') .'</td>';
					$content .='<td class="text-center">'.$this->global_model->setNumberFormat($this->global_model->getItemMultiConditions('clientorder_details', ['order_id' => $orderId, 'product_id' =>$record->product_id], 'qty')).' '.$this->global_model->getProductUnit($record->product_id).' </td>'; 
					$content .='</tr>';
				}
			} else {
				$content =  '<tr class="order-row"><td colspan="4"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> '.$this->lang->line("no_items_found").'</div></td></tr>';
			}
			return $content;
		}
		
		//DELIVERY DETAILS 
		public function displayDeliveryDetails($deliveryId)
		{
			$content='';
			$this->db->select("*");
			$this->db->from('delivery_details');
			$this->db->where('delivery_id', $deliveryId);
			$records = $this->db->get();
			if($records->result()) {
				$count = 0;
				foreach($records->result() as $record) {
					$getProduct = $this->global_model->getSingleRow('products', ['product_id' => $record->product_id], 'product_name, product_barcode');
					$count ++;
					$content .='<tr >';
					$content .='<td>' . ($getProduct->product_barcode ?? 'NA') . '</td>';
					$content .='<td>' . ($getProduct->product_name ?? 'NA') .'</td>';
					$content .='<td class="text-right">'.$this->global_model->setNumberFormat($record->order_qty).' '.$this->global_model->getProductUnit($record->product_id).' </td>';
					$content .='<td class="text-right">'.$this->global_model->setNumberFormat($record->qty).' '.$this->global_model->getProductUnit($record->product_id).' </td>';
					$content .='<td class="text-center">'.$record->pick_up_location.' </td>'; 
					$content .='</tr>';
				}
			} else {
				$content =  '<tr class="po-row"><td colspan="6"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> '.$this->lang->line("no_items_found").'</div></td></tr>';
			}
			return $content;
		}
	  
		//DELIVERY PACKAGING -- GET THE NUMBER OF BOXES FOR A DELIVERED PRODUCT
		public function getProductPackBoxes ($productId, $deliveryId) {
			
			$boxQty = $this->global_model->getItem('dimensions', 'product_id', $productId, 'units_pr');
			$deliveryPrQty = (float) $this->global_model->getItemMultiConditions('delivery_details', ['product_id' => $productId, 'delivery_id' => $deliveryId], 'qty');
			if ($boxQty > 0 && $deliveryPrQty > 0) {
				// Round up to the nearest integer box and ensure at least 1
				$nbBoxes = (int) ceil($deliveryPrQty / $boxQty);
				$nbBoxes = max(1, $nbBoxes);
			} else {
				$nbBoxes = ($deliveryPrQty > 0 ? 1 : 0);
			}
			return (int) $nbBoxes;
		}
		
		public function getProductPickupLocation($productId, $deliveryId) {
			$content='';
			$this->db->select("*");
			$this->db->from('occupancy');
			$this->db->where('delivery_id', $deliveryId);
			$this->db->where('product_id', $productId);
			$records = $this->db->get();
			if($records->result()) {
				foreach($records->result() as $record) {
					$content .='R'.$record->row_occ.'-L'.$this->warehouse_model->getRealLocation($record->line_occ).'-S'.$record->shelf_occ;
					$content .=$this->global_model->setNumberFormat($record->out_occ).' '.$this->lang->line("cubic_meter");
				}
			}
			return $content;
		}
		 
		public function scanStatus($productId, $deliveryId) {
			// delivery_details - table
			$this->db->select("*");
			$this->db->from('delivery_details');
			$this->db->where(['delivery_id' => $deliveryId, 'product_id' => $productId]);
			$query = $this->db->get();
		
			// Check if there is at least one row
			if ($query->num_rows() > 0) {
				$record = $query->row(); // Fetch the first row
				return ($record->scan_status == 1);
			}
			return false;
		}

		public function checkBarcode($productId, $deliveryId) {
			// delivery_details - table
			$this->db->select("*");
			$this->db->from('delivery_details');
			$this->db->where(['delivery_id' => $deliveryId, 'product_id' => $productId]);
			$query = $this->db->get();
		
			// Check if there is at least one row
			if ($query->num_rows() > 0) {
				$record = $query->row(); // Fetch the first row
				return ($record->scan_status == 1);
			}			
			return false;
		}		
	}
?>