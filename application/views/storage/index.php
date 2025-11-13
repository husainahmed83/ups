<?php
// Pre-assign repeated lang strings
$lang = $this->lang;
$labels = [
    'home' => $lang->line('home'),
    'storage' => $lang->line('storage'),
    'overview' => $lang->line('overview'),
    'warehouse_space' => $lang->line('warehouse_space'),
    'warehouse_space_chart' => $lang->line('warehouse_space_chart'),
    'storage_organization' => $lang->line('storage_organization'),
    'aisle_barcoding' => $lang->line('aisle_barcoding'),
    'barcode_technology' => $lang->line('barcode_technology'),
    'barcode_type' => $lang->line('barcode_type'),
    'barcode_1d' => $lang->line('barcode_1d'),
    'barcode_2d' => $lang->line('barcode_2d'),
    'barcode_39' => $lang->line('barcode_39'),
    'barcode_128' => $lang->line('barcode_128'),
    'cubic_meter' => $lang->line('cubic_meter'),
    'aisles' => $lang->line('aisles'),
    'rack_lines' => $lang->line('rack_lines'),
    'racks' => $lang->line('racks'),
    'shelves' => $lang->line('shelves'),
];

// Popover helper
function popover($title, $content) {
    return '<a tabindex="0" role="button" data-toggle="popover" data-trigger="focus" data-placement="top" title="' . $title . '" data-content="' . $content . '"><i class="fa fa-question-circle text-warning"></i></a>';
}

// Helper to print metric with label
function storage_metric($label, $value, $unit = '', $popoverTitle = '', $popoverContent = '') {
    return '
    <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>' . $label . ($popoverTitle ? popover($popoverTitle, $popoverContent) : '') . '</span>
        <span class="badge badge-primary badge-pill"><h6>' . $value . ' ' . $unit . '</h6></span>
    </li>';
}
?>

<div class="page-header">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><?= $labels['home'] ?></li>
        <li class="breadcrumb-item"><?= $labels['storage'] ?></li>
        <li class="breadcrumb-item active"><?= $labels['overview'] ?></li>
    </ol>
</div>

<div class="main-container">
    <div class="row">
        <!-- Warehouse Space Card -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card h-250">
                <div class="card-header">
                    <div class="card-title"><?= $labels['warehouse_space'] ?></div>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?= storage_metric($lang->line('total_warehouse_size'), $total_warehouse_area, $labels['cubic_meter'], $lang->line('total_warehouse_size'), $lang->line('total_warehouse_size_help')) ?>
                        <?= storage_metric($lang->line('storage_area_size'), $storage_area, $labels['cubic_meter'], $lang->line('storage_area_size'), $lang->line('storage_area_size_help')) ?>
                        <?= storage_metric($lang->line('potential_storage_area'), number_format($potential_storage_area, 2), '%', $lang->line('potential_storage_area'), $lang->line('potential_storage_area_help')) ?>
                        <?= storage_metric($lang->line('space_utilization'), number_format($space_utilzation, 2), '%', $lang->line('space_utilization'), $lang->line('space_utilization_help')) ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card h-250">
                <div class="card-header">
                    <div class="card-title"><?= $labels['warehouse_space_chart'] ?></div>
                </div>
                <div class="card-body">
                    <canvas id="barChart" style="min-height: 250px; height: 210px; max-height: 210px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>

        <!-- Storage Organization -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card h-250">
                <div class="card-header">
                    <div class="card-title"><?= $labels['storage_organization'] ?></div>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <?= storage_metric($lang->line('max_nb_asiles'), $nb_aisles, $labels['aisles'], $lang->line('max_nb_asiles'), $lang->line('max_nb_asiles_help')) ?>
                        <?= storage_metric($lang->line('max_nb_racks_line'), $nb_aisles * 2, $labels['rack_lines']) ?>
                        <?= storage_metric($lang->line('max_nb_racks'), $nb_racks, $labels['racks']) ?>
                        <?= storage_metric($lang->line('max_nb_shelves'), $nb_shelves, $labels['shelves']) ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Barcode Section -->
        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12">
            <div class="card h-250">
                <div class="card-header">
                    <div class="card-title"><?= $labels['aisle_barcoding'] ?></div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <img src="<?= base_url('assets/img/label_barcode.png') ?>" class="img-fluid" alt="<?= $labels['aisle_barcoding'] ?>">
                        </div>
                        <div class="col-md-8 mb-2">
                            <div class="form-group">
                                <label><?= $labels['barcode_technology'] ?></label>
                                <select class="form-control select2" name="barcodeTechnology" id="barcodeTechnology" required>
                                    <option value="1" selected><?= $labels['barcode_1d'] ?></option>
                                    <option value="2"><?= $labels['barcode_2d'] ?></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><?= $labels['barcode_type'] ?></label>
                                <select class="form-control select2" name="barcodeType" id="barcodeType" required>
                                    <option value="1" selected><?= $labels['barcode_39'] ?></option>
                                    <option value="2"><?= $labels['barcode_128'] ?></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Script -->
    <script>
        const WAREHOUSE_SPACE_LABEL = "<?= $labels['warehouse_space'] ?>";
        const STORAGE_AREA_LABEL = "<?= $lang->line('storage_area_size') ?>";
        const SPACE_UTILIZATION_LABEL = "<?= $lang->line('space_utilization') ?>";

        const TOTAL_WAREHOUSE_AREA = "<?= $total_warehouse_area ?>";
        const STORAGE_AREA = "<?= $storage_area ?>";
        const TOTAL_INVENTORY_VOLUME = "<?= $totalInventoryVolume ?>";
    </script>
</div>
