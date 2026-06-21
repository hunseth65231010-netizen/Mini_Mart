<?php

$message = '';

try {

    $conn = new mysqli('localhost', 'root', '');

    if ($conn->connect_error) {
        die('Connection Error: ' . $conn->connect_error);
    }

    // Create Database
    $sql = "CREATE DATABASE IF NOT EXISTS mini_mart_pos";

    if ($conn->query($sql) === TRUE) {
        $message .= "Database created successfully.<br>";
    } else {
        $message .= "Database Error: " . $conn->error;
    }

    // Select Database
    $conn->select_db("mini_mart_pos");

    $message .= "Database selected successfully.";

  

    
} catch (Exception $e) {
    echo "Message: " . $e->getMessage();
}
