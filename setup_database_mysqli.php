<?php
// Database setup script using mysqli
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Create connection
    $conn = new mysqli($host, $user, $pass);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if it doesn't exist
    $conn->query("CREATE DATABASE IF NOT EXISTS dashboard_db");
    $conn->select_db("dashboard_db");
    
    // Create employees table
    $sql = "CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        position VARCHAR(100) NOT NULL,
        office VARCHAR(100) NOT NULL,
        age INT NOT NULL,
        start_date DATE NOT NULL,
        salary DECIMAL(10,2) NOT NULL
    )";
    $conn->query($sql);
    
    // Create sales_data table for charts
    $sql = "CREATE TABLE IF NOT EXISTS sales_data (
        id INT AUTO_INCREMENT PRIMARY KEY,
        month VARCHAR(20) NOT NULL,
        sales DECIMAL(10,2) NOT NULL,
        year INT NOT NULL
    )";
    $conn->query($sql);
    
    // Insert sample sales data
    $sales_data = [
        ['January', 4000, 2023],
        ['February', 5500, 2023],
        ['March', 6500, 2023],
        ['April', 8000, 2023],
        ['May', 10000, 2023],
        ['June', 14500, 2023]
    ];
    
    // Clear existing sales data
    $conn->query("DELETE FROM sales_data");
    
    // Insert new sales data
    $stmt = $conn->prepare("INSERT INTO sales_data (month, sales, year) VALUES (?, ?, ?)");
    foreach ($sales_data as $sale) {
        $stmt->bind_param("sdi", $sale[0], $sale[1], $sale[2]);
        $stmt->execute();
    }
    
    echo "Database setup completed successfully!";
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

