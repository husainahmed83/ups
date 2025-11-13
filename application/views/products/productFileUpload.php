<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Upload Products</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            max-width: 500px;
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        .card-header {
            background-color: #007bff;
            color: white;
            font-size: 1.25rem;
            text-align: center;
            font-weight: 600;
        }
        button[type="submit"] {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <i class="fa fa-upload"></i> Product Image zip Upload
    </div>
    <div class="card-body">
        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form id="uploadForm" method="post" enctype="multipart/form-data" action="<?= site_url('bulkimport/uploadZipFile') ?>">
            <div class="form-group">
                <label for="zip_file">Upload zip File</label>
                <input type="file" name="zip_file" id="zip_file" accept=".zip" required class="form-control">
                <small class="form-text text-muted">Allowed: Zip </small>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa fa-upload"></i> Upload
            </button>
        </form>
    </div>
</div>

</body>
</html>
