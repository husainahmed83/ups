<?php
	class Return_model extends CI_Model {
		
		function __construct(){
			parent::__construct();
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');
			$this->load->library('session');
			$this->load->database();
			$this->load->model('global_model');
			
		}
		
		//RETURN DETAILS 
		public function displayReturnDetails($returnId)
		{
			$content='';
			$this->db->select("*");
			$this->db->from('return_details');
			$this->db->where('return_id', $returnId);
			$records = $this->db->get();
			if($records->result()) {
				$count = 0;
				foreach($records->result() as $record) {

					$product           = $this->global_model->getSingleRow('products', ['product_id'=>$record->product_id], 'product_name, product_barcode, department_id, category_id, sub_category_id');

					if(isset($record->department_id)){
						$department_name   = $this->global_model->getItem('department', 'department_id', $record->department_id, 'department_name');
					} else if(isset($product->department_id)){
						$department_name   = $this->global_model->getItem('department', 'department_id', $product->department_id, 'department_name');
					} else {
						$department_name   = 'NA';
					}
 					
					if(isset($record->category_id)){
					    $category_name   = $this->global_model->getItem('product_categories', 'category_id', $record->category_id, 'category_name');
					} else if(isset($product->category_id)){
					    $category_name   = $this->global_model->getItem('product_categories', 'category_id', $product->category_id, 'category_name');
					} else {
						$category_name   = 'NA';
					}

					if(isset($record->department_id)){
					    $sub_category_name = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $record->sub_category_id, 'sub_category_name');
				    } else if(isset($product->department_id)){
					    $sub_category_name = $this->global_model->getItem('product_sub_categories', 'sub_category_id', $product->sub_category_id, 'sub_category_name');
					} else {
						$sub_category_name   = 'NA';
					}
					
					$product_name    = (is_object($product) && !empty($product->product_name)) ? $product->product_name : 'NA';
					$product_barcode = (is_object($product) && !empty($product->product_barcode)) ? $product->product_barcode : 'NA';
 
					$count ++;
					$content .='<tr>';
					$content .='<td class="text-center">'.$product_barcode.'</td>';
					$content .='<td class="text-center">'.$product_name.'</td>';
					$content .='<td class="text-center">'.$department_name.'</td>';
					$content .='<td class="text-center">'.$category_name.'</td>';
					$content .='<td class="text-center">'.$sub_category_name.'</td>';
					$content .='<td class="text-center">'.$this->global_model->setNumberFormat($record->qty_returned).' '.$this->global_model->getProductUnit($record->product_id).' </td>';
					$content .='<td class="text-center">'.$record->return_reason??'-'.' </td>';
					$content .='</tr>';

				}
			} else {
				$content =  '<tr class="po-row"><td colspan="4"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> '.$this->lang->line("no_items_found").'</div></td></tr>';
			}
			return $content;
		}
		
	}
		