<?php
session_start();

include "./config/db.php";



if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");

    exit();

}



if ($_SESSION['role'] == "admin") {

    header("Location: dashboard.php");

    exit();

}

$sql = "SELECT * FROM tbl_product";
$re = $conn->query($sql);

$products = [];
while ($row = $re->fetch_assoc()) {
    $products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickServe POS - Mini Mart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            overflow: hidden;
        }

        .main-layout {
            height: 100vh;
        }

        /* Products Grid */
        .scrollable-content {
            height: calc(100vh - 110px);
            overflow-y: auto;
            padding-right: 5px;
        }

        .product-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .product-img-wrapper {
            height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            overflow: hidden;
        }

        .product-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Cart Area */
        .cart-panel {
            background-color: #ffffff;
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .cart-scrollable {
            flex-grow: 1;
            overflow-y: auto;
        }

        .cart-qty-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #fff;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.1s ease;
        }

        .cart-qty-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        /* OUT OF STOCK STYLE */
        .out-of-stock {
            border: 1px solid #ef4444 !important;
            background: #fef2f2 !important;
            opacity: 0.75;
        }
        
        .out-of-stock .product-img-wrapper {
            opacity: 0.5;
            filter: grayscale(1);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row main-layout">

        <main class="col-md-7 col-lg-8 p-4">
            <header class="d-flex justify-content-between align-items-center mb-4">
                <div class="position-relative w-50">
                    <input id="searchInput" class="form-control form-control-lg bg-white border-1 shadow-sm px-4" style="border-radius: 10px;" placeholder="Search products...">
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-light text-dark p-2 border">
                     <span class="text-muted">

                 + <a href="./cashier/stock_report.php">add stock</a>

            </span>
            </span>
                    <span class="badge bg-light text-dark p-2 border">
                       
                        <span class="text-muted">

                ⚙ <a href="./cashier/order_report.php">Report</a>

            </span>
                    </span>
                    <span class="badge bg-light text-dark p-2 border">
                        <span class="text-muted">

                👤 <?= $_SESSION['fullname'] ?>

            </span>
                    </span>
                </div>
            </header>

            <section class="scrollable-content">
                <div class="row g-3" id="productsGrid">
                    <?php foreach ($products as $item): ?>
                    <div class="col-6 col-sm-4 col-lg-3 product-card-item" data-name="<?= strtolower(htmlspecialchars($item['name'])) ?>">
                        <div class="card product-card h-100" id="product-card-<?= $item['id'] ?>">
                            <div class="product-img-wrapper">
                                <img src="./product/uploads/<?= $item['img1'] ?>" onerror="this.src='https://placehold.co/150?text=No+Image'">
                            </div>
                            <div class="p-3 text-center d-flex flex-column justify-content-between flex-grow-1">
                                <div>
                                    <h6 class="text-dark fw-semibold mb-1 text-truncate"><?= htmlspecialchars($item['name']) ?></h6>
                                    <p class="text-primary fw-bold mb-3">$<?= number_format($item['price'], 2) ?></p>
                                </div>
                                <button class="btn btn-primary btn-sm w-100 py-2 shadow-sm add-to-cart-btn"
                                    id="btn-prod-<?= $item['id'] ?>"
                                    data-id="<?= $item['id'] ?>"
                                    data-name="<?= htmlspecialchars($item['name']) ?>"
                                    data-price="<?= $item['price'] ?>"
                                    data-stock="<?= $item['stock'] ?>">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <aside class="col-md-5 col-lg-4 cart-panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold m-0 d-flex align-items-center gap-2">
                    <i class="material-icons text-secondary">shopping_basket</i> Current Order
                </h5>
                <span id="cartCount" class="badge bg-secondary rounded-pill">0 items</span>
            </div>

            <div id="cartContainer" class="cart-scrollable my-2"></div>

            <div class="border-top pt-3 mt-auto">
                <div class="d-flex justify-content-between text-muted mb-2">
                    <span>Subtotal</span>
                    <span id="subtotalTxt" class="fw-medium">$0.00</span>
                </div>
                <div class="d-flex justify-content-between text-muted mb-2">
                    <span>Tax (10%)</span>
                    <span id="taxTxt" class="fw-medium">$0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fs-5 fw-bold">Grand Total</span>
                    <span id="totalTxt" class="fs-4 fw-bold text-success">$0.00</span>
                </div>

                <div class="row g-2">
                    <div class="col-4">
                        <button id="clearAllBtn" class="btn btn-outline-danger w-100 py-2.5">Clear</button>
                    </div>
                    <div class="col-8">
                        <button id="checkoutBtn" class="btn btn-success w-100 py-2.5 fw-bold shadow-sm">Proceed to Checkout</button>
                    </div>
                </div>
            </div>
        </aside>

    </div>
</div>

<script>
let cart = [];

const cartContainer = document.getElementById("cartContainer");
const subtotalTxt = document.getElementById("subtotalTxt");
const taxTxt = document.getElementById("taxTxt");
const totalTxt = document.getElementById("totalTxt");
const cartCount = document.getElementById("cartCount");
const clearAllBtn = document.getElementById("clearAllBtn");
const checkoutBtn = document.getElementById("checkoutBtn");
const searchInput = document.getElementById("searchInput");

/* =========================
   ADD TO CART
========================= */
document.querySelectorAll(".add-to-cart-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const price = parseFloat(btn.dataset.price);
        const stock = parseInt(btn.dataset.stock);

        let item = cart.find(i => i.id === id);

        if (item) {
            if (item.quantity + 1 > stock) {
                toggleOutOfStockUI(id, true);
                alert("Insufficient stock available.");
                return;
            }
            item.quantity++;
            if(item.quantity === stock) toggleOutOfStockUI(id, true);
        } else {
            if (stock < 1) {
                toggleOutOfStockUI(id, true);
                alert("Item is out of stock.");
                return;
            }
            cart.push({ id, name, price, stock, quantity: 1 });
            if(stock === 1) toggleOutOfStockUI(id, true);
        }

        updateCart();
    });
});

/* =========================
   STOCK UI MONITOR
========================= */
function toggleOutOfStockUI(id, isOut) {
    const card = document.getElementById(`product-card-${id}`);
    const button = document.getElementById(`btn-prod-${id}`);
    
    if(!card || !button) return;

    if (isOut) {
        card.classList.add("out-of-stock");
        button.disabled = true;
        button.innerText = "Out of Stock";
    } else {
        card.classList.remove("out-of-stock");
        button.disabled = false;
        button.innerText = "Add to Cart";
    }
}

/* =========================
   CHANGE QUANTITY
========================= */
function changeQty(id, qty) {
    let item = cart.find(i => i.id === id);
    if (!item) return;

    let newQty = item.quantity + qty;

    if (newQty <= 0) {
        cart = cart.filter(i => i.id !== id);
        toggleOutOfStockUI(id, false);
    } else if (newQty > item.stock) {
        alert("Stock limit reached.");
        return;
    } else {
        item.quantity = newQty;
        // If reduced below stock, restore active button status
        if(item.quantity < item.stock) {
            toggleOutOfStockUI(id, false);
        }
    }

    updateCart();
}

/* =========================
   UPDATE CART VIEW
========================= */
function updateCart() {
    cartContainer.innerHTML = "";
    let subtotal = 0;
    let totalItems = 0;

    if (cart.length === 0) {
        cartContainer.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="material-icons fs-1 mb-2">shopping_cart</i>
                <p class="mb-0">Cart is empty</p>
            </div>`;
        subtotalTxt.innerText = "$0.00";
        taxTxt.innerText = "$0.00";
        totalTxt.innerText = "$0.00";
        cartCount.innerText = "0 items";
        return;
    }

    cart.forEach(item => {
        let total = item.price * item.quantity;
        subtotal += total;
        totalItems += item.quantity;

        const cartRow = document.createElement("div");
        cartRow.className = "d-flex justify-content-between align-items-center border-bottom py-3";
        cartRow.innerHTML = `
            <div style="max-width: 50%;">
                <span class="fw-semibold text-dark d-block text-truncate">${item.name}</span>
                <small class="text-muted">$${item.price.toFixed(2)} each</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="cart-qty-btn dec-btn">-</button>
                <span class="fw-medium px-1" style="min-width:20px; text-align:center">${item.quantity}</span>
                <button class="cart-qty-btn inc-btn">+</button>
            </div>
            <div class="fw-bold text-dark">$${total.toFixed(2)}</div>
        `;

        // Event handling without messy inline HTML attributes
        cartRow.querySelector(".dec-btn").addEventListener("click", () => changeQty(item.id, -1));
        cartRow.querySelector(".inc-btn").addEventListener("click", () => changeQty(item.id, 1));

        cartContainer.appendChild(cartRow);
    });

    let tax = subtotal * 0.10;
    let total = subtotal + tax;

    subtotalTxt.innerText = "$" + subtotal.toFixed(2);
    taxTxt.innerText = "$" + tax.toFixed(2);
    totalTxt.innerText = "$" + total.toFixed(2);
    cartCount.innerText = `${totalItems} item${totalItems > 1 ? 's':''}`;
}

/* =========================
   CLEAR ALL
========================= */
clearAllBtn.onclick = () => {
    if(cart.length === 0) return;
    cart.forEach(item => toggleOutOfStockUI(item.id, false));
    cart = [];
    updateCart();
};

/* =========================
   CHECKOUT
========================= */
checkoutBtn.onclick = async () => {

    if (cart.length === 0) {
        alert("Cart empty");
        return;
    }

    const subtotal = parseFloat(subtotalTxt.innerText.replace("$",""));
    const tax = parseFloat(taxTxt.innerText.replace("$",""));
    const total = parseFloat(totalTxt.innerText.replace("$",""));

    try {
        let res = await fetch("./cashier/save_order.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                items: cart,
                subtotal,
                tax,
                grand_total: total
            })
        });

        let data = await res.json();

        if (data.status === "success") {
            alert("Order saved! Invoice #" + data.invoice_id);

            cart = [];
            updateCart();

        } else {
            alert(data.message);
        }

    } catch (err) {
        alert("Server error");
        console.log(err);
    }
};

/* =========================
   LIVE ACCURATE SEARCH
========================= */
searchInput.oninput = e => {
    let val = e.target.value.toLowerCase().trim();
    document.querySelectorAll(".product-card-item").forEach(card => {
        card.style.display = card.dataset.name.includes(val) ? "block" : "none";
    });
};

// Initial run
updateCart();
</script>

</body>
</html>