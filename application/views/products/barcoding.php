
<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?php echo $this->lang->line('home'); ?></li>
        <li class="breadcrumb-item"><?php echo $this->lang->line('products'); ?></li>
        <li class="breadcrumb-item active"><?php echo $this->lang->line('product_barcoding'); ?></li>
    </ol>

</div>
<div class="main-container">
    <div class="row ml-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="post" action="<?php echo base_url('products/barcoding'); ?>">
                        <div class="row mr-3">
                            <div class="col-xl-10 col-lg-10 col-md-10 col-sm-12">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('select_product'); ?>:</label>
                                    <select class="form-control select2" name="barcoding_items" id="barcoding_items" onchange="this.form.submit()" required>
                                        <option value=""><?php echo $this->lang->line('select'); ?></option>
                                        <?php foreach ($products as $product) { 
                                            $sku = !empty(trim($product->sku_part_number)) ? trim($product->sku_part_number) : '';
                                            $description = !empty(trim($product->description)) ? ' - ' . substr(strip_tags(trim($product->description)), 0, 80) : '';
                                            $display_text = '';
                                            if (!empty($sku)) {
                                                $display_text = $sku . $description;
                                            } else if (!empty(trim($product->product_name))) {
                                                $display_text = trim($product->product_name) . $description;
                                            }
                                            
                                            if (!empty($display_text)) {
                                        ?>
                                            <option value="<?php echo $product->product_id; ?>" <?php if (isset($productRow) && $productRow->product_id == $product->product_id) echo "SELECTED"; ?>>
                                                <?php echo $display_text; ?>
                                            </option>
                                        <?php }
                                        } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php if (isset($productRow)) { ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row mr-3">
                            <div class="col-xl-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('barcode'); ?></label>
                                    <input type="text" class="form-control form-control-sm" name="barcoding_productBarcode" id="barcoding_productBarcode" value="<?php echo $productRow->product_barcode; ?>" placeholder="<?php echo $this->lang->line('barcode'); ?>" required>
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6 col-sm-6">
                                <div class="form-group">
                                    <label><?php echo $this->lang->line('name'); ?></label>
                                    <input type="text" class="form-control form-control-sm" name="barcoding_productName" id="barcoding_productName" value="<?php echo $productRow->product_name; ?>" placeholder="<?php echo $this->lang->line('name'); ?>" required>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-3 col-sm-6">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary mt-4" onclick="printProductBarcodes()" style="margin-top: 30px !important;">
                                        <i class="fa fa-print"></i> <?php echo $this->lang->line('print'); ?>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row mr-3">
                            <div class="col-12" id="productBarcodesView">
                                <?php
                                if (!isset($barcodingRow) || empty($barcodingRow) || !is_object($barcodingRow)) {
                                    echo "<p style='text-align: center;'>No data found for barcode settings.</p>";
                                    return;
                                }

                                $barcode_type = ($barcodingRow->barcode_type == 1) ? 'code39' : 'code128';
                                $nbBarcodesPerRow = 3;
                                $perPage = 12;
                                $totalBarcodes = 0;
                                if(!empty($allBarcodes)){
                                    $totalBarcodes = count($allBarcodes);
                                }

                                $totalPages = ceil($totalBarcodes / $perPage);

                                if ($totalBarcodes == 0) {
                                    echo "<p style='text-align: center;'>No data available for barcodes.</p>";
                                    return;
                                }
                                ?>

                                <div id="barcodeContainer">
                                    <?php for ($page = 1; $page <= $totalPages; $page++) {
                                        $startIndex = ($page - 1) * $perPage;
                                        $endIndex = min($startIndex + $perPage, $totalBarcodes);
                                        ?>
                                        <div class="barcode-page page-<?php echo $page; ?>" style="display: none;">
                                            <table cellspacing="5" width="100%">
                                                <?php
                                                for ($i = $startIndex; $i < $endIndex; $i++) {
                                                    if ($i % $nbBarcodesPerRow == 0) echo "<tr>";
                                                    ?>
                                                    <td>
                                                      <div class="img-zoom">  <img width="209px" height="110px"
                                                             src="<?php echo base_url() . 'assets/barcode/barcode.php?codetype=' . $barcode_type . '&size=119&text=' . $allBarcodes[$i]->barcode . '&print=true'; ?>" /> </div>
                                                    </td>
                                                    <?php
                                                    if (($i + 1) % $nbBarcodesPerRow == 0 || $i + 1 == $endIndex) echo "</tr>";
                                                } ?>
                                            </table>
                                        </div>
                                    <?php } ?>
                                </div>

                                <div class="pagination justify-content-end mt-3">
                                    <button id="prevPage" class="btn btn-outline-secondary btn-sm"><span class="bar-page">Previous</span></button>
                                    <span id="pageIndicator" class="mx-2">
                                        <span class="first-page">1</span> / <span class="second-page"><?= $totalPages; ?></span>
                                    </span>
                                    <button id="nextPage" class="btn btn-outline-secondary btn-sm"><span>Next</span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Pagination Script -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            let currentPage = 1;
            const totalPages = <?= $totalPages; ?>;

            function showPage(page) {
                $(".barcode-page").hide();
                $(".page-" + page).show();
                $(".first-page").text(page);
                $(".second-page").text(totalPages);
                $("#prevPage").prop("disabled", page === 1);
                $("#nextPage").prop("disabled", page === totalPages);
            }

            $("#prevPage").click(function () {
                if (currentPage > 1) {
                    currentPage--;
                    showPage(currentPage);
                }
            });

            $("#nextPage").click(function () {
                if (currentPage < totalPages) {
                    currentPage++;
                    showPage(currentPage);
                }
            });

            showPage(1);
        });
    </script>
</div>
