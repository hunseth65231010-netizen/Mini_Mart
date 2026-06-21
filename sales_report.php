<?php
session_start();
include "../config/db.php";

/* ONLY ADMIN CAN ACCESS */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Fallback values
$from    = $_GET['from'] ?? date('Y-m-01');
$to      = $_GET['to'] ?? date('Y-m-d');
$user_id = $_GET['user_id'] ?? '';

// 1. GET CASHIERS LIST
$users_stmt = $conn->query("SELECT id, fullname FROM users WHERE status='active'");

// 2. CONSTRUCT SECURE PREPARED STATEMENTS
$where_clause = "WHERE DATE(o.created_at) BETWEEN ? AND ?";
$params = [$from, $to];
$types = "ss";

if ($user_id !== '') {
    $where_clause .= " AND o.user_id = ?";
    $params[] = $user_id;
    $types .= "i";
}

// =====================
// TOTAL SALES & ORDERS
// =====================
$summary_sql = "
    SELECT 
        IFNULL(SUM(o.grand_total), 0) AS total_sales,
        COUNT(o.id) AS total_orders
    FROM orders o 
    $where_clause
";
$stmt = $conn->prepare($summary_sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$summary = $stmt->get_result()->fetch_assoc();
$totalSales = $summary['total_sales'];
$totalOrders = $summary['total_orders'];

// =====================
// TOP PRODUCTS BY USER
// =====================
$top_sql = "
    SELECT p.name, SUM(od.qty) AS total_qty
    FROM order_details od
    JOIN orders o ON o.id = od.order_id
    JOIN tbl_product p ON p.id = od.product_id
    $where_clause
    GROUP BY p.id
    ORDER BY total_qty DESC
    LIMIT 5
";
$stmt_top = $conn->prepare($top_sql);
$stmt_top->bind_param($types, ...$params);
$stmt_top->execute();
$topProducts = $stmt_top->get_result();

// =====================
// ORDERS LIST
// =====================
$orders_sql = "
    SELECT o.*, u.fullname
    FROM orders o
    LEFT JOIN users u ON u.id = o.user_id
    $where_clause
    ORDER BY o.id DESC
    LIMIT 50
";
$stmt_orders = $conn->prepare($orders_sql);
$stmt_orders->bind_param($types, ...$params);
$stmt_orders->execute();
$orders = $stmt_orders->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report by User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            color: #343a40;
        }

        .card-box {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .stat-val {
            font-size: 1.85rem;
            font-weight: 700;
        }

        /* PRINT STYLING STACK */
        @media print {
            body {
                background-color: #fff !important;
                color: #000 !important;
                font-size: 12px;
            }

            .no-print,
            .btn,
            form,
            label {
                display: none !important;
            }

            .card-box {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin-bottom: 20px !important;
            }

            .stat-val {
                font-size: 1.5rem !important;
            }

            .table {
                width: 100% !important;
                border-collapse: collapse !important;
            }

            .table th,
            .table td {
                border: 1px solid #dee2e6 !important;
                padding: 6px !important;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1"><i class="bi bi-bar-chart-line text-primary me-2"></i>Sales Report</h3>
                <p class="text-muted small mb-0">Track performance metrics filtered by cashiers and specific timelines.</p>
            </div>
            <div class="d-flex gap-2 no-print">
                <button onclick="window.print()" class="btn btn-dark btn-sm d-flex align-items-center gap-2 px-3">
                    <i class="bi bi-printer"></i> Print Report
                </button>
                <a href="../dashboard.php" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2 px-3">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <div class="card-box mb-4 no-print">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">From Date</label>
                    <input type="date" name="from" value="<?= htmlspecialchars($from) ?>" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted">To Date</label>
                    <input type="date" name="to" value="<?= htmlspecialchars($to) ?>" class="form-control">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted">Cashier / User</label>
                    <select name="user_id" class="form-select">
                        <option value="">All Cashiers</option>
                        <?php while ($u = $users_stmt->fetch_assoc()): ?>
                            <option value="<?= $u['id'] ?>" <?= $user_id == $u['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($u['fullname']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-6">
                <div class="card-box border-start border-4 border-success">
                    <div class="text-muted small text-uppercase fw-semibold tracking-wide">Total Sales Valuation</div>
                    <div class="stat-val text-success mt-1">$<?= number_format($totalSales, 2) ?></div>
                </div>
            </div>

            <div class="col-6">
                <div class="card-box border-start border-4 border-primary">
                    <div class="text-muted small text-uppercase fw-semibold tracking-wide">Total Processed Orders</div>
                    <div class="stat-val text-dark mt-1"><?= number_format($totalOrders) ?></div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-box h-100">
                    <h5 class="fw-bold mb-3 text-secondary"><i class="bi bi-fire text-danger me-1 no-print"></i> Top 5 Products</h5>

                    <?php if ($topProducts->num_rows > 0): ?>
                        <ul class="list-group list-group-flush">
                            <?php while ($p = $topProducts->fetch_assoc()): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                    <span class="fw-medium text-dark"><?= htmlspecialchars($p['name']) ?></span>
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-bold"><?= $p['total_qty'] ?> pcs</span>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted small my-3">No metrics available for selected range.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card-box h-100 p-0 overflow-hidden">
                    <div class="px-4 pt-4 pb-2">
                        <h5 class="fw-bold text-secondary mb-0"><i class="bi bi-receipt-cutoff me-1 no-print"></i> Orders Ledger</h5>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-uppercase fs-7">
                                <tr>
                                    <th class="ps-4 py-3 text-muted fw-semibold">ID</th>
                                    <th class="py-3 text-muted fw-semibold">Cashier</th>
                                    <th class="py-3 text-muted fw-semibold">Grand Total</th>
                                    <th class="pe-4 py-3 text-end text-muted fw-semibold">Transaction Date</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($orders->num_rows > 0): ?>
                                    <?php while ($o = $orders->fetch_assoc()): ?>
                                        <tr>
                                            <td class="ps-4 fw-medium text-primary">#<?= $o['id'] ?></td>
                                            <td class="fw-medium"><?= htmlspecialchars($o['fullname'] ?? 'System/Unknown') ?></td>
                                            <td class="fw-bold text-dark">$<?= number_format($o['grand_total'], 2) ?></td>
                                            <td class="pe-4 text-end text-muted small"><?= date('M d, Y h:i A', strtotime($o['created_at'])) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No orders found matching parameters.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>