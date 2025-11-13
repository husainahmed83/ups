<?php

function stockReserved($productId, $warehouseId)
{
    $CI = &get_instance();
    $CI->load->database();

    $CI->db->select("SUM(inn) as sumIn, SUM(out_inv) as sumOut");
    $CI->db->from('inventory_tmp');
    $CI->db->where('product_id', $productId);
    $CI->db->where('warehouse_id', $warehouseId);
    $query = $CI->db->get();

    if ($row = $query->row()) {
        return ($row->sumOut - $row->sumIn);
    } else {
        return 0;
    }
}

function generateShortCode($description, $fallbackName = '')
{
    // If description is empty, try product name
    if (empty($description)) {
        $description = (string)$fallbackName;
    }
    // If still empty, return a deterministic short alphanumeric
    if (trim($description) === '') {
        return strtoupper(substr(md5(uniqid('', true)), 0, 5));
    }

    // Normalize: uppercase, keep only letters/digits/spaces
    $normalized = strtoupper($description);
    $normalized = preg_replace('/[^A-Z0-9\s]/', ' ', $normalized);
    $words = preg_split('/\s+/', $normalized, -1, PREG_SPLIT_NO_EMPTY);

    // Strategy (aim length = 5):
    // - If single word: take first 5 chars of the word
    // - If multi-word: take up to 3 from first, up to 2 from second
    //   then first letters of remaining words until length 5
    $targetLen = 5;
    $code = '';

    if (count($words) === 1) {
        $code = substr($words[0], 0, $targetLen);
    } else {
        if (!empty($words[0])) {
            $code .= substr($words[0], 0, min(3, $targetLen - strlen($code)));
        }
        if (!empty($words[1]) && strlen($code) < $targetLen) {
            $code .= substr($words[1], 0, min(2, $targetLen - strlen($code)));
        }
        for ($i = 2; $i < count($words) && strlen($code) < $targetLen; $i++) {
            $w = $words[$i];
            if ($w !== '' && !ctype_digit($w)) {
                $code .= $w[0];
            }
        }
    }

    // Pad with X if still short
    if (strlen($code) < $targetLen) {
        $code = str_pad($code, $targetLen, 'X');
    }

    return $code;
}

function decodeHtmlEntity($string)
{
    if (!empty($string)) {
        return html_entity_decode(
            stripcslashes(
                str_replace(["\n", "\r", "\\"], '', $string)
            ),
            ENT_QUOTES
        );
    } else {
        return null;
    }
}

function format_multiline_address($rawAddress, $outputType = 'html')
{
    // Step 1: Decode HTML entities
    $address = html_entity_decode($rawAddress, ENT_QUOTES);

    // Step 2: Unescape characters
    $address = stripcslashes($address);

    // Step 3: Normalize line breaks
    $address = str_replace(["\r\n", "\r", "\n"], "\n", $address);

    // Step 4: Trim whitespace
    $address = trim($address);

    // Step 5: Output for HTML or plain text
    if ($outputType === 'html') {
        // Convert to <br>, not <br />
        return str_replace('<br />', '<br>', nl2br($address));
    } else {
        return $address;
    }
}
 
function productInventory($productId, $warehouseId)
{
    // ACCURATE APPROACH: Count serials from addstock_request excluding consumed ones in barcode_manage
    $CI = &get_instance();
    $CI->load->database();

    $sql = "
      SELECT COALESCE(SUM(
        CASE 
          WHEN ar.asset_barcode IS NOT NULL AND ar.asset_barcode <> '' THEN 1
          ELSE COALESCE(ar.quantity, 0)
        END
      ), 0) AS available_qty
      FROM addstock_request ar
      LEFT JOIN barcode_manage bm
        ON bm.barcode = ar.barcode
       AND bm.product_id = ar.product_id
       AND bm.warehouse_id = ar.warehouse_id
     WHERE ar.product_id = ?
       AND ar.warehouse_id = ?
       AND ar.status = 'stocked'
       AND (bm.is_used IS NULL OR bm.is_used = 0)
    ";

    $row = $CI->db->query($sql, [$productId, $warehouseId])->row();
    return (int)($row->available_qty ?? 0);
}

function productInventoryWithMobileSync($productId, $warehouseId)
{
    // HYBRID FUNCTION: Handles both serial-tracked and quantity-tracked inventory
    // Use this only where mobile sync is needed (like current stock pages)
    
    $CI = &get_instance();
    $CI->load->database();

    // PART 1: Serial-based inventory (from barcode_manage)
    // Count available serials (not used, in this warehouse) 
    // BUT ONLY if the corresponding addstock_request is 'stocked' (physically at warehouse)
    $serialSql = "SELECT COUNT(*) AS serial_qty
                  FROM barcode_manage bm
                  INNER JOIN addstock_request ar 
                    ON ar.barcode = bm.barcode 
                    AND ar.product_id = bm.product_id
                    AND ar.warehouse_id = bm.warehouse_id
                  WHERE bm.product_id = ?
                    AND bm.warehouse_id = ?
                    AND bm.is_used = 0
                    AND ar.status = 'stocked'";
    
    $serialRow = $CI->db->query($serialSql, [$productId, $warehouseId])->row();
    $serialQty = (int)($serialRow->serial_qty ?? 0);

    // PART 2: Quantity-based inventory (from addstock_request)
    // Only count entries that DON'T have serials (to avoid double-counting)
    $qtySql = "SELECT IFNULL(SUM(quantity), 0) AS qty_total
               FROM addstock_request
               WHERE product_id = ?
                 AND warehouse_id = ?
                 AND status = 'stocked'
                 /*AND (asset_barcode IS NULL OR asset_barcode = '')
                 AND barcode NOT IN (
                     SELECT DISTINCT barcode 
                     FROM barcode_manage 
                     WHERE product_id = ? 
                     AND barcode IS NOT NULL
                 )*/"
    ;  // avoid double-counting requests that already became serials

    $qtyRow = $CI->db->query($qtySql, [$productId, $warehouseId, $productId])->row();
    $qtyTotal = (int)($qtyRow->qty_total ?? 0);

    // Final calculation: Serials + Non-serialized quantities

    $available = /*$serialQty +*/ $qtyTotal;
    return $available > 0 ? $available : 0;
}

function productInventoryFromAddstock($productId, $warehouseId)
{
    $CI = &get_instance();
    $CI->load->database();

    // For serial-based uploads (asset_barcode present), each row is 1 unit.
    // For legacy/non-serial rows, use the numeric quantity column.
    $sql = "SELECT IFNULL(SUM(
                CASE 
                    WHEN asset_barcode IS NOT NULL AND asset_barcode <> '' THEN 1
                    ELSE IFNULL(quantity, 0)
                END
            ), 0) AS total_qty
            FROM addstock_request
            WHERE product_id = ?
              AND warehouse_id = ?
              AND status = 'stocked'";

    $query = $CI->db->query($sql, [$productId, $warehouseId]);

    if ($row = $query->row()) {
        return (int)$row->total_qty;
    }
    return 0;
}

function productInventoryLegacy($productId, $warehouseId)
{
    // Legacy inventory calculation using inventory/inventory_tmp tables
    $CI = &get_instance();
    $CI->load->database();
    $sql = "SELECT 
            COALESCE(inv.totalIn,0) AS totalIn,
            COALESCE(inv.totalOut,0) AS totalOut,
            COALESCE(tmp.totalOut,0) - COALESCE(tmp.totalIn,0) AS reservedQty
        FROM 
            (SELECT 
                SUM(inn) AS totalIn, 
                SUM(out_inv) AS totalOut
             FROM inventory 
             WHERE product_id = ? AND warehouse_id = ?) inv
        LEFT JOIN 
            (SELECT 
                SUM(inn) AS totalIn, 
                SUM(out_inv) AS totalOut
             FROM inventory_tmp 
             WHERE product_id = ? AND warehouse_id = ?) tmp 
        ON 1=1
    ";

    $query = $CI->db->query($sql, [
        $productId,
        $warehouseId,
        $productId,
        $warehouseId
    ]);

    if ($row = $query->row()) {
        return ($row->totalIn - $row->totalOut - $row->reservedQty);
    } else {
        return 0;
    }
}

function totalWarehouseInventory($warehouseId, $includePending = false)
{
    $CI = &get_instance();
    $CI->load->database();
    
    // Get current inventory
    $inventoryQuery = "SELECT IFNULL(SUM(inn), 0) - IFNULL(SUM(out_inv), 0) as total FROM inventory WHERE warehouse_id = ?";
    $inventoryResult = $CI->db->query($inventoryQuery, [$warehouseId]);
    $currentInventory = $inventoryResult->row()->total ?? 0;
    
    if (!$includePending) {
        return $currentInventory;
    }
    
    // Get pending requests
    $pendingQuery = "SELECT IFNULL(SUM(quantity), 0) as pending FROM addstock_request WHERE warehouse_id = ? AND status IN ('requested', 'assigned')";
    $pendingResult = $CI->db->query($pendingQuery, [$warehouseId]);
    $pendingInventory = $pendingResult->row()->pending ?? 0;
    
    return $currentInventory + $pendingInventory;
}

function getStockRequestStats($warehouseId)
{
    $CI = &get_instance();
    $CI->load->database();
    
    $sql = "SELECT 
                COUNT(CASE WHEN status = 'requested' THEN 1 END) as pending_requests,
                COUNT(CASE WHEN status = 'assigned' THEN 1 END) as approved_requests,
                COUNT(CASE WHEN status = 'stocked' THEN 1 END) as completed_requests,
                COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_requests,
                SUM(CASE WHEN status = 'requested' THEN quantity ELSE 0 END) as pending_qty,
                SUM(CASE WHEN status = 'assigned' THEN quantity ELSE 0 END) as approved_qty,
                SUM(CASE WHEN status = 'stocked' THEN quantity ELSE 0 END) as completed_qty
            FROM addstock_request 
            WHERE warehouse_id = ?";
            
    $query = $CI->db->query($sql, [$warehouseId]);
    
    if ($row = $query->row()) {
        return [
            'pending_requests' => (int)$row->pending_requests,
            'approved_requests' => (int)$row->approved_requests,
            'completed_requests' => (int)$row->completed_requests,
            'cancelled_requests' => (int)$row->cancelled_requests,
            'pending_qty' => (int)$row->pending_qty,
            'approved_qty' => (int)$row->approved_qty,
            'completed_qty' => (int)$row->completed_qty
        ];
    }
    
    return [
        'pending_requests' => 0,
        'approved_requests' => 0,
        'completed_requests' => 0,
        'cancelled_requests' => 0,
        'pending_qty' => 0,
        'approved_qty' => 0,
        'completed_qty' => 0
    ];
}

/**
 * Get all IDs where user_types = 'customer'
 */
function getCustomerTypeIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('user_types.id as user_type_id')
        ->from('user_types')
        ->where('user_types.user_type', 'customer')
        ->group_start()
           ->where('is_custom_role !=', 1)
           ->or_where('is_custom_role IS NULL', null, false)
        ->group_end()
        ->get();
    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}

/**
 * Get all IDs where user_types = 'customer'
 */
function getAgentTypeIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('user_types.id as user_type_id')
        ->from('user_types')
        ->group_start()
           ->where('is_custom_role !=', 1)
           ->or_where('is_custom_role IS NULL', null, false)
        ->group_end()
        ->where('user_types.user_type', 'Logistics Agent')
        ->or_where('user_types.user_type', 'Pick & Pack Agent')
        ->get();
    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}

/**
 * Get all IDs where is_custom_role = 1
 */
function getCustomRoleIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('user_types.id as user_type_id')
        ->from('user_types')
        ->where('is_custom_role', 1)
        ->get();

    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}

function getNonCustomerAndSuperRoleIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('id')
        ->from('user_types')
        ->where('user_type !=', 'customer')
        ->group_start()
            ->where('is_custom_role !=', 1)
            ->or_where('is_custom_role IS NULL', null, false)
        ->group_end()
        ->get();

    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}

/**
 * Get all IDs where user_types = 'customer'
 */
function getCustomerAndSuperRoleTypeIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('user_types.id as user_type_id')
        ->from('user_types')
        ->where('user_types.user_type', 'customer')
        ->group_start()
            ->where('is_custom_role !=', 1)
            ->or_where('is_custom_role IS NULL', null, false)
        ->group_end()
        ->get();

    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}

/**
 * Get all IDs where user_types = 'customer'
 */
function getCustomerAndCustomTypeIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('user_types.id as user_type_id')
        ->from('user_types')
        ->where('user_types.user_type', 'customer')
        ->or_where('is_custom_role', 1)
        ->get();

    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}

/**
 * Get all IDs that are NOT 'customer' and NOT is_custom_role = 1
 */
function getNonCustomerNonCustomRoleIds()
{
    $CI = &get_instance();
    $CI->load->database();

    $query = $CI->db->select('user_types.id as user_type_id')
        ->from('user_types')
        ->where('user_type !=', 'customer') 
        ->group_start()
            ->where('is_custom_role !=', 1)
            ->or_where('is_custom_role IS NULL', null, false)
        ->group_end()
        ->get();

    $ids = array_column($query->result_array(), 'user_type_id');
    return array_unique($ids); // Remove duplicates
}