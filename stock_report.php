<?php
session_start();
include "../config/db.php";

/* SECURITY */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

/* GET PRODUCTS */
$sql = "SELECT * FROM tbl_product ORDER BY stock ASC";
$result = $conn->query($sql);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:Segoe UI;
}

.card-box{
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.low-stock{
    background:#fff3cd !important;
}

.out-stock{
    background:#f8d7da !important;
}

.badge-stock{
    font-size:12px;
    padding:6px 10px;
}
</style>
</head>

<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>📦 Stock Report</h3>
        <div>
            <a href="javascript:window.print()" class="btn btn-dark">🖨 Print</a>
            <a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>
        </div>
    </div>

    <div class="card-box">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach($products as $p): ?>

                <?php
                    $stock = (int)$p['stock'];

                    if ($stock <= 0) {
                        $status = "Out of Stock";
                        $class = "out-stock";
                        $badge = "danger";
                    } elseif ($stock <= 5) {
                        $status = "Low Stock";
                        $class = "low-stock";
                        $badge = "warning";
                    } else {
                        $status = "Available";
                        $class = "";
                        $badge = "success";
                    }
                ?>

                <tr class="<?= $class ?>">
                    <td>#<?= $p['id'] ?></td>

                    <td class="fw-bold">
                        <?= htmlspecialchars($p['name']) ?>
                    </td>

                    <td>
                        <img src="../product/uploads/<?= $p['img1'] ?>"
                             width="50" height="50"
                             style="object-fit:cover;border-radius:8px;">
                    </td>

                    <td>$<?= number_format($p['price'],2) ?></td>

                    <td>
                        <span class="fw-bold">
                            <?= $stock ?>
                            <button class="btn btn-sm btn-success"
    onclick="addStock(<?= $p['id'] ?>)">
    + Add Stock
</button>
                        </span>
                    </td>
                    

                    <td>
                        <span class="badge bg-<?= $badge ?> badge-stock">
                            <?= $status ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
<script>
function addStock(id){
    let qty = prompt("Enter stock quantity to add:");

    if(!qty || isNaN(qty) || qty <= 0){
        alert("Invalid quantity");
        return;
    }

    fetch("add_stock.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            product_id: id,
            qty: qty
        })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === "success"){
            alert("Stock updated!");
            location.reload();
        } else {
            alert(data.message);
        }
    });
}
</script>
</html>