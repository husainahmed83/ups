<?php
class Transfer_model extends CI_Model
{

	function __construct()
	{
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->database();
		$this->load->model('global_model');
	}

	//ADD PRODUCT TO TRANSFER
	public function addProductToTransfer($prId, $qty)
	{
        $getProduct = $this->global_model->getSingleRow('products', ['product_id' => $prId], 'product_name, product_barcode, sku_part_number, description');

		$content = '';
		$content .= '<tr>';
        $sku  = !empty($getProduct->sku_part_number) ? $getProduct->sku_part_number : 'NA';
        $descSource = !empty($getProduct->description) ? $getProduct->description : ($getProduct->product_name ?? 'NA');
        $descClean  = substr(strip_tags($descSource), 0, 80);
        $content .= '<td><input type="hidden" name="transferPrId[]" value="' . $prId . '">' . $sku . '</td>';
        $content .= '<td>' . $descClean . '</td>';
		// Display quantity as an integer with no unit for transfer creation UI
		$qtyInt = (int) floor((float) $qty);
		$content .= '<td class="text-left"><input type="hidden" name="transferPrQty[]" value="' . $qtyInt . '">' . $qtyInt . '</td>';
		$content .= '<td class="text-center"><button type="button" class="btn btn-sm btn-danger removeRow" title="' . $this->lang->line('remove') . '"><i class="fa fa-times-circle"></i></button> </td>';
		$content .= '</tr>';
		return $content;
	}

	//TOTAL VOLUME OF A TRANSFER
	public function transferVolume($transferId)
	{
		$this->db->select("SUM(volume) as sumVolume ");
		$this->db->from('transfer_details');
		$this->db->where('transferId', $transferId);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return ($row->sumVolume);
		} else {
			return 0;
		}
	}

	//TOTAL WEIGHT OF A TRANSFER
	public function transferWeight($transferId)
	{
		$this->db->select("SUM(weight) as sumWeight ");
		$this->db->from('transfer_details');
		$this->db->where('transferId', $transferId);
		$query = $this->db->get();
		if ($row = $query->row()) {
			return ($row->sumWeight);
		} else {
			return 0;
		}
	}

	//TRANSFER DETAILS 
	public function displayTransferDetails($transferId)
	{
		$content = '';
		$this->db->select("*");
		$this->db->from('transfer_details');
		$this->db->where('transferId', $transferId);
		$records = $this->db->get();
		if ($records->result()) {
			$count = 0;
			foreach ($records->result() as $record) {
                $getProduct = $this->global_model->getSingleRow('products', ['product_id' => $record->productId], 'product_name, product_barcode, sku_part_number');
				$count++;
				$content .= '<tr >';
                $content .= '<td>' . (!empty($getProduct->sku_part_number) ? $getProduct->sku_part_number : 'NA') . '</td>';
				$content .= '<td>' . ($getProduct->product_name ?? 'NA') . '</td>';
                $qtyPlanned = (int)floor($record->qty);
                $content .= '<td class="text-right">' . $qtyPlanned . '</td>';
				//IF TRANSFER IS NOT APPROVED YET ==> APPROVED QTY = 0
				if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'approved') == 0) {
                    $content .= '<td class="text-right">0</td>';
				} else {
                    $qtyApproved = (int)floor($this->global_model->getItemMultiConditions('transfer_approved', ['transfer_id' => $transferId, 'product_id' => $record->productId], 'qty_appr'));
                    $content .= '<td class="text-right">' . $qtyApproved . '</td>';
				}

				//IF TRANSFER IS NOT APPROVED YET ==> APPROVED QTY = 0
				if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'approval_endside') == 0) {
                    $content .= '<td class="text-right">0</td>';
				} else {
                    $qtyReceived = (int)floor($this->global_model->getItemMultiConditions('transfer_received', ['transfer_id' => $transferId, 'product_id' => $record->productId], 'qty_appr'));
                    $content .= '<td class="text-right">' . $qtyReceived . '</td>';
				}

				//IF TRANSFER IS NOT RECEIVED YET ==> RECEIVED QTY = 0 (integer, no unit)
				if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'received') == 0) {
					$content .= '<td class="text-right">0</td>';
				} else {
					$qtyReceivedInt = (int) floor($this->global_model->getItemMultiConditions('transfer_received', ['transfer_id' => $transferId, 'product_id' => $record->productId], 'qty_appr'));
					$content .= '<td class="text-right">' . $qtyReceivedInt . '</td>';
				}
				$content .= '</tr>';
			}
		} else {
			$content =  '<tr class="inventory-row"><td colspan="5"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("no_items_found") . '</div></td></tr>';
		}
		return $content;
	}

	public function displayTransferApproveDetails($transferId)
	{
		$content = '';
		$this->db->select("*");
		$this->db->from('transfer_approved');
		$this->db->where('transfer_id', $transferId);

		$records = $this->db->get();
		if ($records->result()) {
			$count = 0;
			foreach ($records->result() as $record) {
				$productId = $record->product_id;

                $getProduct = $this->global_model->getSingleRow('products', ['product_id' => $productId], 'product_name, product_barcode, sku_part_number');
				$count++;
				$content .= '<tr >';
                $content .= '<td>' . (!empty($getProduct->sku_part_number) ? $getProduct->sku_part_number : 'NA') . '</td>';
				$content .= '<td>' . ($getProduct->product_name ?? 'NA') . '</td>';
                $qtyApproved = (int)floor($record->qty_appr);
                $content .= '<td class="text-right">' . $qtyApproved . '</td>';

				//IF TRANSFER IS NOT APPROVED YET ==> APPROVED QTY = 0
				if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'approval_endside') == 0) {
                    $content .= '<td class="text-right">0</td>';
				} else {
                    $qtyReceived = (int)floor($this->global_model->getItemMultiConditions('transfer_received', ['transfer_id' => $transferId, 'product_id' => $productId], 'qty_appr'));
                    $content .= '<td class="text-right">' . $qtyReceived . '</td>';
				}
				//IF TRANSFER IS NOT RECEIVED YET ==> RECEIVED QTY = 0 (integer, no unit)
				if ($this->global_model->getItem('transfers', 'transfer_id', $transferId, 'received') == 0) {
					$content .= '<td class="text-right">0</td>';
				} else {
					$qtyReceivedInt = (int) floor($this->global_model->getItemMultiConditions('transfer_received', ['transfer_id' => $transferId, 'product_id' => $productId], 'qty_appr'));
					$content .= '<td class="text-right">' . $qtyReceivedInt . '</td>';
				}
				$content .= '</tr>';
			}
		} else {
			$content =  '<tr class="inventory-row"><td colspan="5"><div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' . $this->lang->line("no_items_found") . '</div></td></tr>';
		}
		return $content;
	}

	public function getTotalQuantity($transferId)
	{
		$getTransferData = $this->db->select('approval_endside,approved')->from('transfers')->where('transfer_id', $transferId)->get()->row();
		if ($getTransferData->approved == 0) {

			$this->db->select("SUM(qty) as totalQty");
			$this->db->from('transfer_details');
			$this->db->where('transferId', $transferId);
			$query = $this->db->get();
			if ($row = $query->row()) {
				return ($row->totalQty);
			} else {
				return 0;
			}
		} else if ($getTransferData->approval_endside == 1) {
			$this->db->select("SUM(qty_appr) as totalQty");
			$this->db->from('transfer_received');
			$this->db->where('transfer_id', $transferId);
			$query = $this->db->get();
			if ($row = $query->row()) {
				return ($row->totalQty);
			} else {
				return 0;
			}
		} else {
			$this->db->select("SUM(qty_appr) as totalQty");
			$this->db->from('transfer_approved');
			$this->db->where('transfer_id', $transferId);
			$query = $this->db->get();
			if ($row = $query->row()) {
				return ($row->totalQty);
			} else {
				return 0;
			}
		}
	}

	public function getTotalApproveQuantity($transferId)
	{

		$getTransferData = $this->db->select('approval_endside')->from('transfers')->where('transfer_id', $transferId)->get()->row();

		if ($getTransferData->approval_endside == 0) {
			$this->db->select("SUM(qty_appr) as totalQty");
			$this->db->from('transfer_approved');
			$this->db->where('transfer_id', $transferId);
			$query = $this->db->get();
			if ($row = $query->row()) {
				return ($row->totalQty);
			} else {
				return 0;
			}
		} else {
			$this->db->select("SUM(qty_appr) as totalQty");
			$this->db->from('transfer_received');
			$this->db->where('transfer_id', $transferId);
			$query = $this->db->get();
			if ($row = $query->row()) {
				return ($row->totalQty);
			} else {
				return 0;
			}
		}
	}

	//BEFORE APPROVING THE LOADING, WE HAVE TO CHECK IF ALL PRODUCTS OF A TRANSFER ARE PICKED UP
	public function checkProductPickup($transferId)
	{
		$this->db->select("*");
		$this->db->from('transfer_approved');
		$this->db->where('transfer_id', $transferId);
		$records = $this->db->get();
		$pickup = TRUE;
		if ($records->result()) {
			foreach ($records->result() as $record) {
				if ($record->loaded == 0) {
					$pickup = FALSE;
					break;
				}
			}
		}
		return $pickup;
	}

	//DELIVERY PACKAGING -- GET THE NUMBER OF BOXES FOR A DELIVERED PRODUCT
	public function getProductPackBoxes($productId, $transferId)
	{

		$boxQty = $this->global_model->getItem('dimensions', 'product_id', $productId, 'units_pr');
		$deliveryPrQty = (float) $this->global_model->getItemMultiConditions('transfer_approved', ['product_id' => $productId, 'transfer_id' => $transferId], 'qty');
		if ($boxQty > 0 && $deliveryPrQty > 0) {
			$nbBoxes = (int) ceil($deliveryPrQty / $boxQty);
			$nbBoxes = max(1, $nbBoxes);
		} else {
			$nbBoxes = ($deliveryPrQty > 0 ? 1 : 0);
		}
		return (int) $nbBoxes;
	}


	public function scanStatusTransfer($productId, $transferId)
	{

		// delivery_details - table
		$this->db->select("*");
		$this->db->from('transfer_approved');
		$this->db->where(['transfer_id' => $transferId, 'product_id' => $productId]);
		$query = $this->db->get();

		// Check if there is at least one row
		if ($query->num_rows() > 0) {
			$record = $query->row(); // Fetch the first row

			return ($record->scan_status == 1);
		}

		return false;
	}

	public function scanStatusTransferReceive($productId, $transferId)
	{
		// delivery_details - table
		$this->db->select("*");
		$this->db->from('transfer_received');
		$this->db->where(['transfer_id' => $transferId, 'product_id' => $productId]);
		$query = $this->db->get();

		// Check if there is at least one row
		if ($query->num_rows() > 0) {
			$record = $query->row(); // Fetch the first row
			return ($record->scan_status == 1);
		}

		return false;
	}
}
