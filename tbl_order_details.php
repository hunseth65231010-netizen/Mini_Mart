<?php

$conn = new mysqli("localhost", "root", "", "mini_mart_pos");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,
    product_id INT NOT NULL,

    qty INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(10,2) GENERATED ALWAYS AS (qty * price) STORED,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX (order_id),
    INDEX (product_id),

    CONSTRAINT fk_order
        FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_product
        FOREIGN KEY (product_id)
        REFERENCES tbl_product(id)
        ON DELETE RESTRICT

)";

if ($conn->query($sql) === TRUE) {
    echo 'Table "tbl_product" created successfully!';
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();

