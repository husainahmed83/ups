<div id="productTableScroll" class="table-scroll-x">
<table class="table custom-table productTable-123" style="table-layout:auto; width:100%;">
    <thead>
        <tr>
            <th><?php echo $this->lang->line('product_picture'); ?></th>
            <th><?php echo $this->lang->line('sku_part_number'); ?></th>
            <th><?php echo $this->lang->line('description'); ?></th>
            <th><?php echo $this->lang->line('category'); ?></th>
            <th><?php echo $this->lang->line('sub_categories'); ?></th>
            <th>UOM</th>
            <th>SQM</th>
            <th><?php echo $this->lang->line('action'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if (sizeof($products)>0):  
                foreach ($products as $index => $product): $ct = $index + 1;

                $image = '<div class="row-img"><img src="' . base_url() . 'assets/application/avatar.png" class="img-fluid" alt="' . $product->product_name . '"></div>';
                if ($product->product_picture && $_SERVER['SERVER_NAME'] != 'localhost') {

                    $image_url = generateSignedUrl('uploads/products/' . $product->product_picture);
                    $image = '<div class="row-img img-zoom"><img src="' . $image_url . '" class="img-fluid" loading="lazy" alt="' . $product->product_name . '"></div>';
                }
            ?>
        <tr>
            <td> <?php echo $image; ?> </td>
            <td><?= htmlspecialchars($product->sku_part_number ?? 'NA') ?></td>
            <td><?= htmlspecialchars($product->description ?? 'NA') ?></td>
            <td><?= htmlspecialchars($product->category_name ?? 'NA') ?></td>
            <td><?= htmlspecialchars($product->sub_category_name ?? 'NA') ?></td>
            <td><?= htmlspecialchars($product->uom_name ?? 'NA') ?></td>
            <td><?= htmlspecialchars($product->sqm ?? 'NA') ?></td>
            <td>
                <?= $this->load->view('products/product_action', ['product' => $product, 'ct' => $ct], TRUE); ?>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?> <tr>
            <td colspan="8" class="text-center">No data available</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<style>
    /* Always show horizontal scrollbar on non-touch screens */
    .table-scroll-x {
        overflow-x: scroll !important; /* force a scrollbar */
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-gutter: stable both-edges; /* reserve space for scrollbar */
        display: block;
        width: 100%;
        padding-bottom: 4px; /* make room for the bar if macOS overlays */
        -ms-overflow-style: auto; /* IE/Edge */
        overscroll-behavior-x: contain;
        background-clip: padding-box;
    }
    /* Make sure no parent hides the scrollbar */
    .table-scroll-x * { overscroll-behavior: auto; }

    /* Firefox */
    .table-scroll-x { scrollbar-width: thin; scrollbar-color: #a8a8a8 #f1f1f1; }
    /* Optional nicer scrollbars for WebKit */
    .table-scroll-x::-webkit-scrollbar { height: 12px; }
    .table-scroll-x::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .table-scroll-x::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 6px;
    }
    .table-scroll-x::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

/* Condense common wide columns but keep responsive */
.productTable th, .productTable td { white-space: nowrap; }
.productTable th:nth-child(1), .productTable td:nth-child(1) { width: 80px; } /* picture */
.productTable th:nth-child(2), .productTable td:nth-child(2) { max-width: 200px; }
.productTable th:nth-child(3), .productTable td:nth-child(3) { max-width: 280px; }
.productTable th:nth-child(4), .productTable td:nth-child(4) { max-width: 160px; }
.productTable th:nth-child(5), .productTable td:nth-child(5) { max-width: 180px; }
.productTable th:nth-child(6), .productTable td:nth-child(6) { max-width: 90px; text-align:center; } /* UOM */
.productTable th:nth-child(7), .productTable td:nth-child(7) { max-width: 100px; text-align:center; } /* SQM */
.productTable th:last-child, .productTable td:last-child { width: 120px; text-align:center; }

@media (max-width: 1366px) {
	.productTable th:nth-child(3), .productTable td:nth-child(3) { max-width: 220px; }
	.productTable th:nth-child(4), .productTable td:nth-child(4) { max-width: 140px; }
	.productTable th:nth-child(5), .productTable td:nth-child(5) { max-width: 160px; }
}
</style>

<script>
    (function() {
        const scroller = document.getElementById('productTableScroll');
        if (!scroller) return;

        // Enable Ctrl + Mouse Wheel to scroll horizontally
        scroller.addEventListener('wheel', function(e) {
            // If user holds CTRL (or SHIFT as fallback), scroll horizontally
            if (e.ctrlKey || e.shiftKey) {
                e.preventDefault();
                scroller.scrollLeft += (e.deltaY !== 0 ? e.deltaY : e.deltaX);
            }
        }, { passive: false });

        // Also map horizontal wheel deltaX directly (for some mice/trackpads)
        scroller.addEventListener('wheel', function(e) {
            if (!e.ctrlKey && !e.shiftKey && Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
                // Horizontal intent; allow default but ensure element can scroll
                // No-op; container already scrollable
            }
        });
    })();
</script>

<div id="pagination-links" class="d-flex justify-content-end align-items-center pr-3">
	<?php if (isset($total_rows)) { 
			$currentCount = isset($products) ? count($products) : 0;
			$offset = (int)($this->input->get('per_page') ?? 0); // CI pagination commonly uses ?per_page as offset
			$start = $total_rows > 0 ? ($offset + 1) : 0;
			$end = min($offset + $currentCount, (int)$total_rows);
	?>
		<span class="mr-3" style="font-weight: 400;">
			<?php echo $start . '-' . $end . ' out of ' . (int)$total_rows; ?>
		</span>
	<?php } ?>
	<div><?= $pagination_links ?></div>
</div>