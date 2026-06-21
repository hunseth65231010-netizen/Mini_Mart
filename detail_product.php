<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Detail</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fdfefe;
            color: #1e293b;
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        /* Image Display Frame Container */
        .image-view-pane {
            width: 100%;
            height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            overflow: hidden;
            border-radius: 16px;
        }

        .product-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        /* Thumbnail Controls Styles */
        .product-thumbnail {
            width: 100%;
            height: 85px;
            object-fit: cover;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            border-radius: 12px;
            border: 2px solid transparent;
            background: #f8fafc;
            padding: 4px;
        }

        .product-thumbnail:hover {
            transform: translateY(-2px);
        }

        .product-thumbnail.active-thumb {
            border-color: #0d6efd;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        }

        /* UI Styling Components */
        .price {
            color: #0f172a;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .old-price {
            text-decoration: line-through;
            color: #94a3b8;
            font-size: 20px;
            font-weight: 500;
            margin-left: 12px;
        }

        .badge-sale {
            font-size: 13px;
            font-weight: 700;
            padding: 6px 16px;
            border-radius: 30px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .quantity-controller {
            max-width: 130px;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            padding: 0.5rem;
        }

        .btn-action {
            padding: 14px 28px;
            font-weight: 700;
            border-radius: 12px;
            transition: all 0.2s ease;
            
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .product-info {
            padding: 40px;
        }

        .spec-list {
            list-style: none;
            padding-left: 0;
        }

        .spec-list li {
            position: relative;
            padding-left: 26px;
            margin-bottom: 10px;
            color: #475569;
        }

        .spec-list li::before {
            content: "check_circle";
            font-family: "Material Icons";
            position: absolute;
            left: 0;
            top: 2px;
            font-size: 18px;
            color: #10b981;
        }
    </style>
</head>

<body>

    <?php
    include "./config/db.php";

    if (isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM tbl_product WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $re = $stmt->get_result();

        if ($re->num_rows > 0) {
            while ($row = $re->fetch_assoc()) {
                $current_price = $row['price'];
                $has_discount = false;

                if (isset($row['old_price']) && $row['old_price'] > $current_price) {
                    $discount_pct = round((($row['old_price'] - $current_price) / $row['old_price']) * 100);
                    $has_discount = true;
                }
    ?>
                <div class="container py-5">
                    <div class="product-card">
                        <div class="row g-0">

                            <div class="col-lg-6 bg-white d-flex flex-column justify-content-between p-4 border-end">
                                <div class="image-view-pane p-3 mb-3">
                                    <img id="mainFeaturedImage" src="./product/uploads/<?= htmlspecialchars($row['img1']) ?>"
                                        class="product-image"
                                        alt="<?= htmlspecialchars($row['name']) ?>">
                                </div>

                                <div class="row g-3 px-1">
                                    <div class="col-4">
                                        <img src="./product/uploads/<?= htmlspecialchars($row['img1']) ?>"
                                            class="product-thumbnail active-thumb"
                                            alt="Preview 1"
                                            onclick="switchActivePreview(this)">
                                    </div>
                                    <?php if (!empty($row['img2'])): ?>
                                        <div class="col-4">
                                            <img src="./product/uploads/<?= htmlspecialchars($row['img2']) ?>"
                                                class="product-thumbnail"
                                                alt="Preview 2"
                                                onclick="switchActivePreview(this)">
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($row['img3'])): ?>
                                        <div class="col-4">
                                            <img src="./product/uploads/<?= htmlspecialchars($row['img3']) ?>"
                                                class="product-thumbnail"
                                                alt="Preview 3"
                                                onclick="switchActivePreview(this)">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="product-info">

                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="text-uppercase tracking-wider text-muted small fw-bold">
                                            <?= htmlspecialchars($row['category']) ?>
                                        </span>
                                        <?php if ($has_discount): ?>
                                            <span class="badge bg-danger badge-sale"><?= $discount_pct ?>% OFF</span>
                                        <?php endif; ?>
                                    </div>

                                    <h1 class="mt-2 fw-bold text-slate-900 fs-2"><?= htmlspecialchars($row['name']) ?></h1>

                                    <div class="my-4 d-flex align-items-baseline">
                                        <span class="price">$<?= number_format($row['price'], 2) ?></span>
                                        <?php if (isset($row['old_price']) && !empty($row['old_price'])): ?>
                                            <span class="old-price">$<?= number_format($row['old_price'], 2) ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <p class="text-secondary lh-lg mb-4"><?= nl2br(htmlspecialchars($row['des'])) ?></p>

                                    <div class="row g-3 mb-4">
                                        <div class="col-sm-6">
                                            <label class="form-label fw-bold text-sm">Select Size</label>
                                            <select class="form-select py-2 rounded-3 border-secondary-subtle">
                                                <option>38</option>
                                                <option>39</option>
                                                <option>40</option>
                                                <option>41</option>
                                                <option>42</option>
                                                <option>43</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label fw-bold text-sm">Quantity</label>
                                            <input type="number" value="1" min="1" max="<?= intval($row['stock']) ?>" class="form-control quantity-controller py-2 border-secondary-subtle">
                                            <span class="text-muted d-block mt-1 style" style="font-size:11px;">
                                                Available stock: <strong><?= intval($row['stock']) ?> items</strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-3 pt-2 mb-4">
                                        <button class="btn btn-outline-primary btn-action flex-grow-1" <?= $row['stock'] < 1 ? 'disabled' : '' ?>>
                                            <span class="material-icons align-middle fs-5">shopping_cart</span> Add to Cart
                                        </button>
                                        <button class="btn btn-primary btn-action flex-grow-1" <?= $row['stock'] < 1 ? 'disabled' : '' ?>>
                                            Buy Now
                                        </button>
                                    </div>

                                    <hr class="text-secondary-subtle my-4">

                                    <div>
                                        <h5 class="fw-bold mb-3">Product Highlights</h5>
                                        <ul class="spec-list">
                                            <li>Premium Quality Material Guarantee</li>
                                            <li>Lightweight, Ergonomic Design</li>
                                            <li>Comfortable High-Response Cushioning</li>
                                            <li class="text-muted" style="list-style-type:none; padding-left:0; font-size:13px; margin-top:15px;">
                                                Registered item creation date: <?= htmlspecialchars($row['created_at']) ?>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
    <?php
            }
        } else {
            echo "<div class='container py-5'><div class='alert alert-warning border-0 rounded-4 shadow-sm p-4 text-center'>No results found matching this ID parameter.</div></div>";
        }
        $stmt->close();
    } else {
        echo "<div class='container py-5'><div class='alert alert-danger border-0 rounded-4 shadow-sm p-4 text-center'>Invalid Request Route. Product ID specification is required.</div></div>";
    }

    $conn->close();
    ?>

    <script>
        function switchActivePreview(thumbnailElement) {
            // Update active frame source
            document.getElementById('mainFeaturedImage').src = thumbnailElement.src;

            // Re-assign borders active design wrappers classes
            document.querySelectorAll('.product-thumbnail').forEach(thumb => {
                thumb.classList.remove('active-thumb');
            });
            thumbnailElement.classList.add('active-thumb');
        }
    </script>
</body>

</html>