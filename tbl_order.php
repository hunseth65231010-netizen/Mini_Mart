<?php

$conn = new mysqli("localhost", "root", "", "mini_mart_pos");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fixed SQL query structure
$sql = "
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,

    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tax DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    grand_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,

    payment_method VARCHAR(50) DEFAULT 'cash',
    payment_status ENUM('paid','unpaid','partial') DEFAULT 'paid',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX (user_id),
    INDEX (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id)
)
";

if ($conn->query($sql) === TRUE) {
    echo "Table 'orders' created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
