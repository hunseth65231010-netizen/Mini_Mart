<?php
session_start();
include "../config/db.php";

/* =========================
   SECURITY CHECK
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

/* =========================
   ONLY CURRENT USER REPORT
========================= */
$user_id = $_SESSION['user_id'];

$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

/* =========================
   ORDERS (ONLY THIS USER)
========================= */
$stmt = $conn->prepare("
    SELECT *
    FROM orders
    WHERE user_id = ?
    AND DATE(created_at) BETWEEN ? AND ?
    ORDER BY id DESC
");
$stmt->bind_param("iss", $user_id, $from, $to);
$stmt->execute();
$orders = $stmt->get_result();

/* =========================
   TOTAL SALES (ONLY THIS USER)
========================= */
$stmt2 = $conn->prepare("
    SELECT IFNULL(SUM(grand_total),0) AS total
    FROM orders
    WHERE user_id = ?
    AND DATE(created_at) BETWEEN ? AND ?
");
$stmt2->bind_param("iss", $user_id, $from, $to);
$stmt2->execute();
$totalSales = $stmt2->get_result()->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Sales Report</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f8;
    font-family:Segoe UI;
}

.card-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.table th{
    background:#0d6efd;
    color:#fff;
}

/* PRINT */
@media print {
    body * { visibility: hidden; }
    .print-area, .print-area * { visibility: visible; }

    .print-area{
        position:absolute;
        top:0;
        left:0;
        width:100%;
    }

    .no-print{ display:none !important; }
}
</style>
</head>

<body>

<div class="container mt-4 print-area">

    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <h3>📊 My Sales Report</h3>
        <button onclick="window.print()" class="btn btn-dark">🖨 Print</button>
    </div>

    <!-- FILTER -->
    <div class="card-box mb-3 no-print">
        <form method="GET" class="row g-2">

            <div class="col-md-6">
                <label>From</label>
                <input type="date" name="from" value="<?= $from ?>" class="form-control">
            </div>

            <div class="col-md-6">
                <label>To</label>
                <input type="date" name="to" value="<?= $to ?>" class="form-control">
            </div>

            <div class="col-12 mt-2">
                <button class="btn btn-primary w-100">Filter</button>
            </div>

        </form>
    </div>

    <!-- SUMMARY -->
    <div class="card-box mb-3">
        <h5>💰 My Total Sales</h5>
        <h2 class="text-success">$<?= number_format($totalSales,2) ?></h2>
        <small class="text-muted">
            User ID: <?= $user_id ?> | <?= $_SESSION['fullname'] ?>
        </small>
    </div>

    <!-- TABLE -->
    <div class="card-box">

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Subtotal</th>
                    <th>Tax</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($orders->num_rows > 0): ?>
                    <?php while($o = $orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $o['id'] ?></td>
                            <td>$<?= number_format($o['subtotal'],2) ?></td>
                            <td>$<?= number_format($o['tax'],2) ?></td>
                            <td><b>$<?= number_format($o['grand_total'],2) ?></b></td>
                            <td><?= $o['created_at'] ?></td>
                            
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No orders found</td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>

    </div>

</div>

</body>

</html>