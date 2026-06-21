<?php

$conn = new mysqli("localhost", "root", "", "mini_mart_pos");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 1: Create the table structural schema safely
$table_sql = "CREATE TABLE IF NOT EXISTS `tbl_sales` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `invoice_no` VARCHAR(50) NOT NULL UNIQUE,
    `customer_name` VARCHAR(100) DEFAULT 'Walk-in Customer',
    `grand_total` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($table_sql) === TRUE) {
    echo "Table 'tbl_sales' verified/created successfully!<br>";

    // Step 2: Clear old dummy records to avoid "Duplicate entry" keys error on refresh
    $conn->query("TRUNCATE TABLE `tbl_sales`");

    // Step 3: Insert fresh data metrics for your dashboard counters
    $insert_sql = "INSERT INTO `tbl_sales` (`invoice_no`, `customer_name`, `grand_total`, `created_at`) VALUES
    ('INV-001', 'Sokha Meng', 45.50, '2026-06-15 10:30:00'),
    ('INV-002', 'Bona Kim', 120.00, '2026-06-16 14:15:00'),
    ('INV-003', 'Walk-in Customer', 15.00, CURRENT_TIMESTAMP),
    ('INV-004', 'Dara Phana', 335.00, CURRENT_TIMESTAMP)";

    if ($conn->query($insert_sql) === TRUE) {
        echo "Test sales records populated successfully!";
    } else {
        echo "Error inserting records: " . $conn->error;
    }
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
