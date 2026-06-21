<?php
session_start();
include "../config/db.php";

/* ONLY ADMIN CAN ACCESS */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khmer Mart POS Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        /* Fixed Navigation Sidebar */
        .sidebar {
            min-height: 100vh;
            background: #0f172a;
            padding: 24px 16px;
            position: fixed;
            top: 0;
            left: 0;
            width: 16.666667%;
            /* Grid fallback for col-md-2 */
            z-index: 1000;
        }

        /* Viewport Main Adjustments */
        .main-content {
            margin-left: 16.666667%;
            padding: 2rem !important;
        }

        .sidebar a,
        .sidebar .dropdown-toggle {
            color: #94a3b8;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            transition: all 0.2s ease-in-out;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active,
        .sidebar .dropdown-toggle:hover {
            background: #1e293b;
            color: #ffffff;
        }

        .sidebar a.btn-logout {
            color: #ef4444;
            margin-top: 20px;
        }

        .sidebar a.btn-logout:hover {
            background: #fef2f2;
            color: #ef4444;
        }

        /* Metric Architecture cards */
        .metric-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02) !important;
        }

        .stat {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.5px;
        }

        /* Data Ledger Components */
        .data-table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
        }

        .table th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            padding: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table td {
            padding: 16px;
            vertical-align: middle;
            color: #334155;
        }

        .product-img-preview {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .stock-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .progress {
            background: #e2e8f0;
            border-radius: 20px;
        }

        .progress-bar {
            border-radius: 20px;
        }

        .badge {
            font-size: 11px;
            font-weight: 700;
            padding: 6px 10px;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <div class="col-md-2 sidebar d-flex flex-column justify-content-between">
                <div>
                    <h4 class="text-white fw-bold px-2 mb-4 d-flex align-items-center gap-2">
                        <span class="material-icons text-primary">storefront</span> Khmer Mart
                    </h4>

                    <nav class="nav flex-column gap-1">
                        <a href="../dashboard.php"><span class="material-icons fs-5">dashboard</span> Dashboard</a>
                        <a href="#" class="active"><span class="material-icons fs-5">inventory_2</span> Products</a>
                        <a href="#"><span class="material-icons fs-5">layers</span> Categories</a>
                        <a href="../user/add_user.php"><span class="material-icons fs-5">receipt_long</span> Seller</a>
                        <a href="#"><span class="material-icons fs-5">group</span> Customers</a>
                        <a href="../order/sales_report.php"><span class="material-icons fs-5">analytics</span> Reports</a>

                        <div class="dropdown w-100">
                            <a class="dropdown-toggle border-0 bg-transparent w-100 text-start" href="#" role="button" id="settingsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="material-icons fs-5">settings</span> Settings
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark border-0 shadow mt-1" aria-labelledby="settingsDropdown">
                                <li><a class="dropdown-item py-2" href="./config/include.php">Create TABLE</a></li>
                                <li><a class="dropdown-item py-2" href="#">Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider border-secondary">
                                </li>
                                <li><a class="dropdown-item py-2" href="#">More Options</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>

                <a href="logout.php" class="btn-logout"><span class="material-icons fs-5">logout</span> Logout</a>
            </div>

            <div class="col-md-10 main-content">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold text-slate-900 mb-1">POS Overview Console</h2>
                        <p class="text-muted small mb-0">System status overview metrics.</p>
                    </div>
                    <a href="insert_product.php" class="btn btn-primary px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                        <span class="material-icons fs-5">add</span> Add Product
                    </a>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card metric-card shadow-sm">
                            <div class="card-body p-4">
                                <span class="text-muted small fw-semibold d-block mb-1">Total Products</span>
                                <div class="stat">120</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card metric-card shadow-sm">
                            <div class="card-body p-4">
                                <span class="text-muted small fw-semibold d-block mb-1">Active Customers</span>
                                <div class="stat">45</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card metric-card shadow-sm">
                            <div class="card-body p-4">
                                <span class="text-muted small fw-semibold d-block mb-1">Sales Today</span>
                                <div class="stat">$350.00</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card metric-card shadow-sm">
                            <div class="card-body p-4">
                                <span class="text-muted small fw-semibold d-block mb-1">Gross Revenue</span>
                                <div class="stat text-success">$2,500.00</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card data-table-card shadow-sm">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="fw-bold mb-0 text-dark">Master Inventory Ledger</h5>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Stock Pool</th>
                                        <th class="text-center">Image</th>
                                        <th>Created At</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $conn = new mysqli("localhost", "root", "", "mini_mart_pos");

                                    if ($conn->connect_error) {
                                        die("<tr><td colspan='9' class='text-center text-danger py-4'>Connection failed: " . htmlspecialchars($conn->connect_error) . "</td></tr>");
                                    }

                                    $sql = "SELECT * FROM tbl_product ORDER BY id DESC";
                                    $re = $conn->query($sql);

                                    if ($re === false) {
                                        echo "<tr><td colspan='9' class='text-center text-danger py-4'>Error: " . htmlspecialchars($conn->error) . "</td></tr>";
                                    } elseif ($re->num_rows > 0) {
                                        while ($row = $re->fetch_assoc()) {
                                    ?>
                                            <tr>
                                                <td class="text-muted fw-bold">#<?= $row['id'] ?></td>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($row['name']) ?></td>
                                                <td><span class="badge bg-light text-secondary border"><?= htmlspecialchars($row['category']) ?></span></td>
                                                <td class="text-muted small" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    <?= htmlspecialchars($row['des']) ?>
                                                </td>
                                                <td class="fw-bold text-dark">$<?= number_format($row['price'], 2) ?></td>

                                                <td style="min-width:260px;">
                                                    <?php
                                                    $stock = (int)$row['stock'];

                                                    if ($stock <= 0) {
                                                        $badgeClass = "bg-danger";
                                                        $status = "Out of Stock";
                                                        $icon = "❌";
                                                        $progress = 0;
                                                    } elseif ($stock <= 10) {
                                                        $badgeClass = "bg-warning text-dark";
                                                        $status = "Low Stock";
                                                        $icon = "⚠️";
                                                        $progress = min(($stock / 1000) * 100, 100);
                                                    } elseif ($stock <= 100) {
                                                        $badgeClass = "bg-info";
                                                        $status = "Normal";
                                                        $icon = "📦";
                                                        $progress = min(($stock / 1000) * 100, 100);
                                                    } else {
                                                        $badgeClass = "bg-success";
                                                        $status = "Available";
                                                        $icon = "✅";
                                                        $progress = min(($stock / 1000) * 100, 100);
                                                    }
                                                    ?>

                                                    <div class="stock-card p-2">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <span class="badge <?= $badgeClass ?>">
                                                                <?= $icon ?> <?= $status ?>
                                                            </span>
                                                            <span class="fw-bold">
                                                                <?= number_format($stock) ?> Units
                                                            </span>
                                                        </div>

                                                        <div class="progress" style="height:8px;">
                                                            <div class="progress-bar <?= explode(' ', $badgeClass)[0] ?>"
                                                                role="progressbar"
                                                                style="width: <?= $progress ?>%;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-center">
                                                    <img src="./uploads/<?= htmlspecialchars($row['img1']) ?>" class="product-img-preview" alt="Thumb">
                                                </td>
                                                <td class="text-muted small"><?= htmlspecialchars($row['created_at']) ?></td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a href="add_stock.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning d-inline-flex align-items-center gap-1">
                                                            📦 Add Stock
                                                        </a>
                                                        <a href="edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                                        <a href="delete_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to drop this record?')">Delete</a>
                                                    </div>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='9' class='text-center text-muted py-4'>No product records found in database pool.</td></tr>";
                                    }
                                    $conn->close();
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>