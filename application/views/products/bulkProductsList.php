<!DOCTYPE html>
<html>

<head>
    <title>Product List</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Font Awesome 4.7 (or 5.x if needed) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        .pagination.pagination-custom {
            align-items: center;
            justify-content: right;
            font-size: 15px;

            a {
                background: transparent;
                color: #2e323c;
                margin: 0;
                border: 0;
                -webkit-border-radius: 2px;
                -moz-border-radius: 2px;
                border-radius: 2px;
                min-width: 28px;
                text-align: center;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: .25rem .5rem;
                font-size: .875rem;
                line-height: 1.5;
            }

            a:hover {
                background: #f2f4f9;
                color: #2e323c;
                text-decoration: none;
            }

            strong {
                background: #2596be;
                text-decoration: none;
                color: #ffffff;
                pointer-events: none;
                box-shadow: 0 0 0 0.2rem rgba(26, 142, 95, 0.2);
                padding: .25rem .5rem;
                font-size: .875rem;
                line-height: 1.5;
            }

            a:last-child,
            .a:first-child {
                background: #f2f4f9;
                color: #8796af;
                color: #2e323c;
                padding: 7px 9px;
                text-decoration: none;
            }
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h3>Products</h3>

        <form method="get" class="form-inline mb-3">
            <input type="text" name="search" class="form-control mr-2" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary mr-2">Search</button>

            <?php if (!empty($search)) { ?>
                <a href="<?php echo site_url('product/bulkProductsList'); ?>" class="btn btn-secondary">Reset</a>
            <?php } ?>
        </form>

        <?php echo "base-Url: " . base_url(); ?>

        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Barcode</th>
                    <th>SKU/Part Number</th>
                    <th>Category</th>
                    <th>Sub Categories</th>
                    <th>Customer</th>
                    <th>Quantity</th>
                    <th>Warehouse</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $index => $product): $ct = $index + 1; ?>
                        <tr>

                            <td><?= htmlspecialchars($product->product_barcode ?? 'NA') ?></td>
                            <td><?= htmlspecialchars($product->sku_part_number ?? 'NA') ?></td>
                            <td><?= htmlspecialchars($product->category_name ?? 'NA') ?></td>
                            <td><?= htmlspecialchars($product->sub_category_name ?? 'NA') ?></td>
                            <td><?= htmlspecialchars($product->fullName ?? 'NA') ?></td>
                            <td><?= htmlspecialchars($product->qty ?? '0') ?></td>
                            <td><?= htmlspecialchars($product->warehouseName ?? 'NA') ?></td>
                            <td>
                                <a href="<?php echo base_url('products/edit/' . $product->product_id); ?>"
                                    class="btn btn-sm btn-primary mr-1"
                                    title="<?php echo $this->lang->line('edit_product'); ?>">
                                    <i class="fa fa-edit"></i>
                                </a>

                                <a href="<?php echo base_url('products/details/' . $product->product_id); ?>"
                                    class="btn btn-sm btn-primary mr-1"
                                    title="<?php echo $this->lang->line('product_details'); ?>">
                                    <i class="fa fa-eye"></i>
                                </a>

                                <a href="<?php echo base_url('product/delete_product?productid=' . $product->product_id); ?>"
                                    class="btn btn-sm btn-danger mr-1"
                                    onclick="return confirm('Are you sure you want to delete the product?')">
                                    <i class="fa fa-trash" style="margin-top: -3px;"></i>
                                </a>
                            </td>


                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No data found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination pagination-custom"> <?= $pagination ?> </div>
    </div>
</body>

</html>