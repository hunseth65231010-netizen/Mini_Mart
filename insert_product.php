<?php


session_start();
include "../config/db.php";

/* ONLY ADMIN CAN ACCESS */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $category = $_POST['category'];
    $des = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Upload Folder
    $uploadDir = "uploads/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Image 1
    $img1 = "";
    if (!empty($_FILES['image1']['name'])) {
        $img1 = time() . "_" . $_FILES['image1']['name'];
        move_uploaded_file(
            $_FILES['image1']['tmp_name'],
            $uploadDir . $img1
        );
    }

    // Image 2
    $img2 = "";
    if (!empty($_FILES['image2']['name'])) {
        $img2 = time() . "_2_" . $_FILES['image2']['name'];
        move_uploaded_file(
            $_FILES['image2']['tmp_name'],
            $uploadDir . $img2
        );
    }

    // Image 3
    $img3 = "";
    if (!empty($_FILES['image3']['name'])) {
        $img3 = time() . "_3_" . $_FILES['image3']['name'];
        move_uploaded_file(
            $_FILES['image3']['tmp_name'],
            $uploadDir . $img3
        );
    }

    $sql = "INSERT INTO tbl_product
(name, category, des, price, stock, img1, img2, img3,created_at)
VALUES
('$name','$category','$des','$price','$stock','$img1','$img2','$img3',NOW())";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>
                        Product added successfully!
                    </div>";
    } else {
        $message = "<div class='alert alert-danger'>
                        Error: {$conn->error}
                    </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Mart - Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .product-card {
            max-width: 700px;
            width: 100%;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .2);
        }

        .card-header {
            background: #0d6efd;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .card-header h2 {
            margin: 0;
            font-weight: bold;
        }

        .btn-save {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
        }

        .form-control {
            border-radius: 10px;
        }

        label {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="card product-card">
        <?= $message ?>

        <div class="card-header">
            <h2>🛒 Add New Product</h2>
            <p class="mb-0">Mini Mart Management System</p>
        </div>

        <div class="card-body p-4">


            <form action="" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text"
                        class="form-control"
                        name="name"
                        placeholder="Enter product name"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select class="form-control" name="category" required>
                        <option value="">Select Category</option>
                        <option value="Drink">Drink</option>
                        <option value="Snack">Snack</option>
                        <option value="Food">Food</option>
                        <option value="Cosmetic">Cosmetic</option>
                        <option value="Household">Household</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control"
                        rows="3"
                        name="description"
                        placeholder="Enter product description"></textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number"
                            step="0.01"
                            class="form-control"
                            name="price"
                            placeholder="0.00"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number"
                            class="form-control"
                            name="stock"
                            placeholder="0"
                            required>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image 1</label>
                    <input type="file"
                        class="form-control"
                        name="image1"
                        accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Product Image 2</label>
                    <input type="file"
                        class="form-control"
                        name="image2"
                        accept="image/*">
                </div>

                <div class="mb-4">
                    <label class="form-label">Product Image 3</label>
                    <input type="file"
                        class="form-control"
                        name="image3"
                        accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary btn-save">
                    Save Product
                </button>

            </form>

        </div>

    </div>

</body>

</html>