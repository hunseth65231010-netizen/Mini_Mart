<?php
session_start();
include "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$items = $data['items'] ?? [];
$subtotal = $data['subtotal'] ?? 0;
$tax = $data['tax'] ?? 0;
$grand_total = $data['grand_total'] ?? 0;

$user_id = $_SESSION['user_id'];

if (count($items) == 0) {
    echo json_encode(["status" => "error", "message" => "Cart empty"]);
    exit;
}

/* =========================
   START TRANSACTION (IMPORTANT)
========================= */
$conn->begin_transaction();

try {

    // 1. Insert ORDER
    $stmt = $conn->prepare("
        INSERT INTO orders (user_id, subtotal, tax, grand_total, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("iddd", $user_id, $subtotal, $tax, $grand_total);
    $stmt->execute();

    $order_id = $stmt->insert_id;

    // 2. Insert ORDER ITEMS + UPDATE STOCK
    foreach ($items as $item) {

        $product_id = $item['id'];
        $qty = $item['quantity'];
        $price = $item['price'];

        // CHECK STOCK FIRST (SECURITY)
        $check = $conn->prepare("SELECT stock FROM tbl_product WHERE id=?");
        $check->bind_param("i", $product_id);
        $check->execute();
        $stock = $check->get_result()->fetch_assoc()['stock'];

        if ($stock < $qty) {
            throw new Exception("Not enough stock for product ID $product_id");
        }

        // INSERT ORDER DETAILS
        $detail = $conn->prepare("
            INSERT INTO order_details (order_id, product_id, qty, price)
            VALUES (?, ?, ?, ?)
        ");
        $detail->bind_param("iiid", $order_id, $product_id, $qty, $price);
        $detail->execute();

        // REDUCE STOCK
        $update = $conn->prepare("
            UPDATE tbl_product 
            SET stock = stock - ?
            WHERE id = ?
        ");
        $update->bind_param("ii", $qty, $product_id);
        $update->execute();
    }

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "invoice_id" => $order_id
    ]);

} catch (Exception $e) {

    $conn->rollback();

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>