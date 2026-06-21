<?php
session_start();
include "../config/db.php";

header("Content-Type: application/json");

/* SECURITY */
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status"=>"error","message"=>"Unauthorized"]);
    exit();
}

/* READ JSON */
$data = json_decode(file_get_contents("php://input"), true);

$product_id = (int)$data['product_id'];
$qty = (int)$data['qty'];

if ($product_id <= 0 || $qty <= 0) {
    echo json_encode(["status"=>"error","message"=>"Invalid input"]);
    exit();
}

/* UPDATE STOCK */
$stmt = $conn->prepare("UPDATE tbl_product SET stock = stock + ? WHERE id = ?");
$stmt->bind_param("ii", $qty, $product_id);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>"Database error"]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Stock</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:Segoe UI;
}

/* CARD STYLE */
.stock-card{
    max-width:500px;
    margin:auto;
    margin-top:80px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    border:none;
}

/* HEADER */
.stock-header{
    background:linear-gradient(135deg,#0d6efd,#4f9cff);
    color:white;
    padding:20px;
    border-radius:15px 15px 0 0;
    text-align:center;
}

/* BUTTON */
.btn-save{
    background:#198754;
    border:none;
    font-weight:600;
}

.btn-save:hover{
    background:#157347;
}

/* SMALL TEXT */
.small-note{
    font-size:13px;
    color:#777;
}
</style>
</head>

<body>

<div class="container">

    <!-- CARD -->
    <div class="card stock-card">

        <!-- HEADER -->
        <div class="stock-header">
            <h4 class="mb-0">📦 Add Stock</h4>
            <small>Increase product inventory</small>
        </div>

        <!-- BODY -->
        <div class="card-body p-4">

            <form action="add_stock.php" method="POST">

                <!-- PRODUCT -->
                <div class="mb-3">
                    <label class="form-label">Select Product</label>
                    <select class="form-select" name="product_id" required>
                        <option value="">-- Choose Product --</option>
                        <option value="1">Coca Cola</option>
                        <option value="2">Pepsi</option>
                        <option value="3">Water Bottle</option>
                    </select>
                    <div class="small-note">Choose product to update stock</div>
                </div>

                <!-- QUANTITY -->
                <div class="mb-3">
                    <label class="form-label">Add Quantity</label>
                    <input type="number" class="form-control" name="qty" min="1" placeholder="Enter stock amount" required>
                </div>

                <!-- NOTE -->
                <div class="mb-3">
                    <label class="form-label">Note (Optional)</label>
                    <input type="text" class="form-control" name="note" placeholder="e.g. new shipment">
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-success w-100 btn-save">
                    ➕ Add Stock
                </button>

                <a href="stock_report.php" class="btn btn-outline-secondary w-100 mt-2">
                    ← Back to Stock Report
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>