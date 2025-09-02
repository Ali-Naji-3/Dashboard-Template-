<?php
// Quick database setup
$conn = new mysqli('localhost', 'root', '', 'dashboard_db');

if ($conn->connect_error) {
    // Create database if it doesn't exist
    $conn = new mysqli('localhost', 'root', '');
    $conn->query("CREATE DATABASE IF NOT EXISTS dashboard_db");
    $conn->select_db("dashboard_db");
}

// Create sales_data table
$conn->query("CREATE TABLE IF NOT EXISTS sales_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    month VARCHAR(20) NOT NULL,
    sales DECIMAL(10,2) NOT NULL,
    year INT NOT NULL
)");

// Insert sample sales data
$conn->query("INSERT INTO sales_data (month, sales, year) VALUES 
    ('January', 4000, 2023),
    ('February', 5500, 2023),
    ('March', 6500, 2023),
    ('April', 8000, 2023),
    ('May', 10000, 2023),
    ('June', 14500, 2023)
");

echo "Database setup complete!";
?>

