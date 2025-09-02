<?php
// Database setup script
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Create database if it doesn't exist
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS dashboard_db");
    $pdo->exec("USE dashboard_db");
    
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
    $pdo->exec($sql);
    
    // Insert sample data
    $employees = [
        ['Tiger Nixon', 'System Architect', 'Edinburgh', 61, '2011-04-25', 320800],
        ['Garrett Winters', 'Accountant', 'Tokyo', 63, '2011-07-25', 170750],
        ['Ashton Cox', 'Junior Technical Author', 'San Francisco', 66, '2009-01-12', 86000],
        ['Cedric Kelly', 'Senior Javascript Developer', 'Edinburgh', 22, '2012-03-29', 433060],
        ['Airi Satou', 'Accountant', 'Tokyo', 33, '2008-11-28', 162700],
        ['Brielle Williamson', 'Integration Specialist', 'New York', 61, '2012-12-02', 372000],
        ['Herrod Chandler', 'Sales Assistant', 'San Francisco', 59, '2012-08-06', 137500],
        ['Rhona Davidson', 'Integration Specialist', 'Tokyo', 55, '2010-10-14', 327900],
        ['Colleen Hurst', 'Javascript Developer', 'San Francisco', 39, '2009-09-15', 205500],
        ['Sonya Frost', 'Software Engineer', 'Edinburgh', 23, '2008-12-13', 103600],
        ['Jena Gaines', 'Office Manager', 'London', 30, '2008-12-19', 90560],
        ['Quinn Flynn', 'Support Lead', 'Edinburgh', 22, '2013-03-03', 342000],
        ['Charde Marshall', 'Regional Director', 'San Francisco', 36, '2008-10-16', 470600],
        ['Haley Kennedy', 'Senior Marketing Designer', 'London', 43, '2012-12-18', 313500],
        ['Tatyana Fitzpatrick', 'Regional Director', 'London', 19, '2010-03-17', 385750]
    ];
    
    // Clear existing data
    $pdo->exec("DELETE FROM employees");
    
    // Insert new data
    $stmt = $pdo->prepare("INSERT INTO employees (name, position, office, age, start_date, salary) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($employees as $employee) {
        $stmt->execute($employee);
    }
    
    // Create sales_data table for charts
    $sql = "CREATE TABLE IF NOT EXISTS sales_data (
        id INT AUTO_INCREMENT PRIMARY KEY,
        month VARCHAR(20) NOT NULL,
        sales DECIMAL(10,2) NOT NULL,
        year INT NOT NULL
    )";
    $pdo->exec($sql);
    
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
    $pdo->exec("DELETE FROM sales_data");
    
    // Insert new sales data
    $stmt = $pdo->prepare("INSERT INTO sales_data (month, sales, year) VALUES (?, ?, ?)");
    foreach ($sales_data as $sale) {
        $stmt->execute($sale);
    }
    
    echo "Database setup completed successfully!";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

