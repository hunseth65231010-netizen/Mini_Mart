<?php
session_start();
include "./config/db.php";

/* UNIQUE SECURITY GUARDRAIL - ONLY ADMIN CAN ACCESS */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = "";

/* BACKEND: INSERT PRODUCT HANDLER */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $des = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Target upload folder matrix
    $uploadDir = "uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Managed Multi-Image Processing Engine
    $img1 = "";
    if (!empty($_FILES['image1']['name'])) {
        $img1 = time() . "_" . $_FILES['image1']['name'];
        move_uploaded_file($_FILES['image1']['tmp_name'], $uploadDir . $img1);
    }

    $img2 = "";
    if (!empty($_FILES['image2']['name'])) {
        $img2 = time() . "_2_" . $_FILES['image2']['name'];
        move_uploaded_file($_FILES['image2']['tmp_name'], $uploadDir . $img2);
    }

    $img3 = "";
    if (!empty($_FILES['image3']['name'])) {
        $img3 = time() . "_3_" . $_FILES['image3']['name'];
        move_uploaded_file($_FILES['image3']['tmp_name'], $uploadDir . $img3);
    }

    // SQL Engine Block
    $sql = "INSERT INTO tbl_product (name, category, des, price, stock, img1, img2, img3, created_at)
            VALUES ('$name', '$category', '$des', '$price', '$stock', '$img1', '$img2', '$img3', NOW())";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success m-0 mb-4 shadow-sm'>Product added successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger m-0 mb-4 shadow-sm'>Error: {$conn->error}</div>";
    }
}

/* LIVE METRICS DATA QUERIES */
// Top 5 Products Fallback Engine
$topProductsQuery = "SELECT name, stock as total_qty FROM tbl_product ORDER BY stock DESC LIMIT 5";
$topProducts = $conn->query($topProductsQuery);

// Recent Orders Ledger Fallback Engine
// Adjust query columns to match your tables if different (e.g. tracking sales total)
$ordersQuery = "SELECT id, 'Admin/System' as fullname, price as grand_total, created_at FROM tbl_product ORDER BY id DESC LIMIT 5";
$orders = $conn->query($ordersQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khmer Mart POS Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            color: #343a40;
        }

        /* Sidebar Viewport Constraints */
        .sidebar {
            min-height: 100vh;
            background-color: #1e293b;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
            position: fixed;
            top: 0;
            left: 0;
            width: 16.666667%;
            z-index: 1000;
        }

        .sidebar a,
        .sidebar .btn-dropdown {
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar .btn-dropdown:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #f8fafc;
        }

        .sidebar a.active {
            background: #0d6efd;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        /* Fluid Column Push Override */
        .main-content {
            margin-left: 16.666667%;
            padding: 2.5rem !important;
        }

        /* Custom Adaptive Cards Architecture */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
            background: #ffffff;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .stat-card {
            border-left: 4px solid;
        }

        .stat-card.products {
            border-left-color: #0d6efd;
        }

        .stat-card.customers {
            border-left-color: #17a2b8;
        }

        .stat-card.sales {
            border-left-color: #28a745;
        }

        .stat-card.revenue {
            border-left-color: #ffc107;
        }

        .stat {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-top: 5px;
        }

        .card-title-custom {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 600;
        }

        .sidebar .dropdown-menu {
            background-color: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.05);
            width: 100%;
        }

        .sidebar .dropdown-item {
            color: #94a3b8;
            padding: 8px 16px;
        }

        .sidebar .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <div class="sidebar p-3 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 px-2 py-3 mb-4 border-bottom border-secondary border-opacity-25">
                        <i class="bi bi-shop text-primary fs-3"></i>
                        <h4 class="text-white mb-0 fw-bold">Khmer Mart</h4>
                    </div>

                    <div class="d-flex flex-column gap-1">
                        <a href="#" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                        <a href="./product/product.php"><i class="bi bi-box-seam"></i> Products</a>
                        <a href="#"><i class="bi bi-tags"></i> Categories</a>
                        <a href="./user/add_user.php"><i class="bi bi-person-badge"></i> Seller</a>
                        <a href="#"><i class="bi bi-people"></i> Customers</a>
                        <a href="./order/sales_report.php"><i class="bi bi-bar-chart-line"></i> Reports</a>

                        <div class="dropdown">
                            <a href="#" class="btn-dropdown dropdown-toggle" role="button" id="settingsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-gear"></i> Settings
                            </a>
                            <ul class="dropdown-menu shadow animate slideIn" aria-labelledby="settingsDropdown">
                                <li><a class="dropdown-item" href="./config/include.php">Create TABLE</a></li>
                                <li><a class="dropdown-item" href="#">Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider border-secondary border-opacity-25">
                                </li>
                                <li><a class="dropdown-item" href="#">More Options</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-auto pt-3 border-top border-secondary border-opacity-25">
                    <a href="logout.php" class="text-danger w-100 p-2 d-inline-flex align-items-center gap-2" style="text-decoration:none; font-weight:500;">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </a>
                </div>
            </div>

            <div class="col main-content">

                <?= $message ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Dashboard Overview</h2>
                        <p class="text-muted small mb-0">Welcome back, Admin. Here's what's happening today.</p>
                    </div>
                    <div class="text-muted small fw-medium">
                        <i class="bi bi-calendar3 me-1"></i> <?php echo date('F d, Y'); ?>
                    </div>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card products h-100 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="card-title-custom">Total Products</div>
                                <div class="stat">120</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card stat-card customers h-100 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="card-title-custom">Customers</div>
                                <div class="stat">45</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card stat-card sales h-100 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="card-title-custom">Sales Today</div>
                                <div class="stat">$350.00</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card stat-card revenue h-100 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div class="card-title-custom">Revenue</div>
                                <div class="stat">$2,500.00</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="card shadow-sm h-100 p-4">
                            <h5 class="fw-bold mb-3 text-secondary d-flex align-items-center"><i class="bi bi-fire text-danger me-2"></i> Top 5 Products</h5>

                            <?php if ($topProducts && $topProducts->num_rows > 0): ?>
                                <ul class="list-group list-group-flush">
                                    <?php while ($p = $topProducts->fetch_assoc()): ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 bg-transparent">
                                            <span class="fw-medium text-dark"><?= htmlspecialchars($p['name']) ?></span>
                                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-bold"><?= $p['total_qty'] ?> units</span>
                                        </li>
                                    <?php endwhile; ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-muted small my-3">No metrics available for selected range.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="card shadow-sm h-100 p-0 overflow-hidden">
                            <div class="px-4 pt-4 pb-3 border-bottom bg-light">
                                <h5 class="fw-bold text-secondary mb-0 d-flex align-items-center"><i class="bi bi-receipt-cutoff me-2 text-primary"></i> Orders Ledger</h5>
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
                                        <?php if ($orders && $orders->num_rows > 0): ?>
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

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>