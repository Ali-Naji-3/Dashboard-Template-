<?php
$page_title = "Tables";
include 'includes/header.php';

// Get all employees for the table
$employees = [
    ['name' => 'Tiger Nixon', 'position' => 'System Architect', 'office' => 'Edinburgh', 'age' => 61, 'start_date' => '2011-04-25', 'salary' => 320800],
    ['name' => 'Garrett Winters', 'position' => 'Accountant', 'office' => 'Tokyo', 'age' => 63, 'start_date' => '2011-07-25', 'salary' => 170750],
    ['name' => 'Ashton Cox', 'position' => 'Junior Technical Author', 'office' => 'San Francisco', 'age' => 66, 'start_date' => '2009-01-12', 'salary' => 86000],
    ['name' => 'Cedric Kelly', 'position' => 'Senior Javascript Developer', 'office' => 'Edinburgh', 'age' => 22, 'start_date' => '2012-03-29', 'salary' => 433060],
    ['name' => 'Airi Satou', 'position' => 'Accountant', 'office' => 'Tokyo', 'age' => 33, 'start_date' => '2008-11-28', 'salary' => 162700],
    ['name' => 'Brielle Williamson', 'position' => 'Integration Specialist', 'office' => 'New York', 'age' => 61, 'start_date' => '2012-12-02', 'salary' => 372000],
    ['name' => 'Herrod Chandler', 'position' => 'Sales Assistant', 'office' => 'San Francisco', 'age' => 59, 'start_date' => '2012-08-06', 'salary' => 137500],
    ['name' => 'Rhona Davidson', 'position' => 'Integration Specialist', 'office' => 'Tokyo', 'age' => 55, 'start_date' => '2010-10-14', 'salary' => 327900],
    ['name' => 'Colleen Hurst', 'position' => 'Javascript Developer', 'office' => 'San Francisco', 'age' => 39, 'start_date' => '2009-09-15', 'salary' => 205500],
    ['name' => 'Sonya Frost', 'position' => 'Software Engineer', 'office' => 'Edinburgh', 'age' => 23, 'start_date' => '2008-12-13', 'salary' => 103600],
    ['name' => 'Jena Gaines', 'position' => 'Office Manager', 'office' => 'London', 'age' => 30, 'start_date' => '2008-12-19', 'salary' => 90560],
    ['name' => 'Quinn Flynn', 'position' => 'Support Lead', 'office' => 'Edinburgh', 'age' => 22, 'start_date' => '2013-03-03', 'salary' => 342000],
    ['name' => 'Charde Marshall', 'position' => 'Regional Director', 'office' => 'San Francisco', 'age' => 36, 'start_date' => '2008-10-16', 'salary' => 470600],
    ['name' => 'Haley Kennedy', 'position' => 'Senior Marketing Designer', 'office' => 'London', 'age' => 43, 'start_date' => '2012-12-18', 'salary' => 313500],
    ['name' => 'Tatyana Fitzpatrick', 'position' => 'Regional Director', 'office' => 'London', 'age' => 19, 'start_date' => '2010-03-17', 'salary' => 385750]
]; // Sample employee data for tables page
// $result = $conn->query("SELECT * FROM employees ORDER BY id");
// while($row = $result->fetch_assoc()) {
//     $employees[] = $row;
// }
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tables</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Tables</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-body">
            This is a dynamic DataTable that pulls data from the MySQL database. The table below shows employee information with sorting, searching, and pagination capabilities.
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Employee DataTable Example
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Office</th>
                        <th>Age</th>
                        <th>Start date</th>
                        <th>Salary</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Office</th>
                        <th>Age</th>
                        <th>Start date</th>
                        <th>Salary</th>
                    </tr>
                </tfoot>
                <tbody>
                    <?php foreach ($employees as $employee): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($employee['name']); ?></td>
                        <td><?php echo htmlspecialchars($employee['position']); ?></td>
                        <td><?php echo htmlspecialchars($employee['office']); ?></td>
                        <td><?php echo htmlspecialchars($employee['age']); ?></td>
                        <td><?php echo date('Y/m/d', strtotime($employee['start_date'])); ?></td>
                        <td>$<?php echo number_format($employee['salary'], 0); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Initialize DataTable
window.addEventListener('DOMContentLoaded', event => {
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

<?php include 'includes/footer.php'; ?>

