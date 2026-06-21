<?php

$conn = new mysqli("localhost", "root", "", "mini_mart_pos");

/* =========================
   CHECK CONNECTION
========================= */
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* Optional but IMPORTANT for POS systems */
$conn->set_charset("utf8mb4");

/* =========================
   CREATE USERS TABLE
========================= */
$sql = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cashier') DEFAULT 'cashier',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
";

if (!$conn->query($sql)) {
    die("Table error: " . $conn->error);
}

/* =========================
   CHECK ADMIN EXISTS
========================= */
$username = "admin";

$check = $conn->prepare("SELECT id FROM users WHERE username = ?");
$check->bind_param("s", $username);

if (!$check->execute()) {
    die("Check error: " . $check->error);
}

$result = $check->get_result();

/* =========================
   CREATE ADMIN USER
========================= */
if ($result->num_rows === 0) {

    $fullname = "Administrator";
    $email = "admin@gmail.com";
    $role = "admin";
    $status = "active";
    $passwordHash = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO users (fullname, username, email, password, role, status)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "ssssss",
        $fullname,
        $username,
        $email,
        $passwordHash,
        $role,
        $status
    );

    if ($stmt->execute()) {
        echo "✅ Admin created successfully!";
    } else {
        echo "❌ Insert error: " . $stmt->error;
    }

} else {
    echo "ℹ️ Admin already exists!";
}

?>