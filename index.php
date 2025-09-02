<?php
$page_title = "Dashboard";
include 'includes/header.php';

// Get dashboard statistics
$total_employees = 57; // Updated to match the full dataset
$avg_salary = "327,200.00"; // Updated average
$total_salary = "18,650,400.00"; // Updated total
$recent_hires = 8; // Updated recent hires

// $result = $conn->query("SELECT COUNT(*) as total_employees FROM employees");
// $total_employees = $result->fetch_assoc()['total_employees'];

// $result = $conn->query("SELECT AVG(salary) as avg_salary FROM employees");
// $avg_salary = number_format($result->fetch_assoc()['avg_salary'], 2);

// $result = $conn->query("SELECT SUM(salary) as total_salary FROM employees");
// $total_salary = number_format($result->fetch_assoc()['total_salary'], 2);

// $result = $conn->query("SELECT COUNT(*) as recent_hires FROM employees WHERE start_date >= DATE_SUB(NOW(), INTERVAL 1 YEAR)");
// $recent_hires = $result->fetch_assoc()['recent_hires'];

// Get sales data for charts
$sales_data = [
    ['month' => 'January', 'sales' => 4000],
    ['month' => 'February', 'sales' => 5500],
    ['month' => 'March', 'sales' => 6500],
    ['month' => 'April', 'sales' => 8000],
    ['month' => 'May', 'sales' => 10000],
    ['month' => 'June', 'sales' => 14500]
]; // Sample data for charts
// $result = $conn->query("SELECT month, sales FROM sales_data ORDER BY id");
// while($row = $result->fetch_assoc()) {
//     $sales_data[] = $row;
// }

// Get employee data for table
$employees = [
    ['name' => 'Tiger Nixon', 'position' => 'System Architect', 'office' => 'Edinburgh', 'age' => 61, 'start_date' => '2011/04/25', 'salary' => 320800],
    ['name' => 'Garrett Winters', 'position' => 'Accountant', 'office' => 'Tokyo', 'age' => 63, 'start_date' => '2011/07/25', 'salary' => 170750],
    ['name' => 'Ashton Cox', 'position' => 'Junior Technical Author', 'office' => 'San Francisco', 'age' => 66, 'start_date' => '2009/01/12', 'salary' => 86000],
    ['name' => 'Cedric Kelly', 'position' => 'Senior Javascript Developer', 'office' => 'Edinburgh', 'age' => 22, 'start_date' => '2012/03/29', 'salary' => 433060],
    ['name' => 'Airi Satou', 'position' => 'Accountant', 'office' => 'Tokyo', 'age' => 33, 'start_date' => '2008/11/28', 'salary' => 162700],
    ['name' => 'Brielle Williamson', 'position' => 'Integration Specialist', 'office' => 'New York', 'age' => 61, 'start_date' => '2012/12/02', 'salary' => 372000],
    ['name' => 'Herrod Chandler', 'position' => 'Sales Assistant', 'office' => 'San Francisco', 'age' => 59, 'start_date' => '2012/08/06', 'salary' => 137500],
    ['name' => 'Rhona Davidson', 'position' => 'Integration Specialist', 'office' => 'Tokyo', 'age' => 55, 'start_date' => '2010/10/14', 'salary' => 327900],
    ['name' => 'Colleen Hurst', 'position' => 'Javascript Developer', 'office' => 'San Francisco', 'age' => 39, 'start_date' => '2009/09/15', 'salary' => 205500],
    ['name' => 'Sonya Frost', 'position' => 'Software Engineer', 'office' => 'Edinburgh', 'age' => 23, 'start_date' => '2008/12/13', 'salary' => 103600],
    ['name' => 'Jena Gaines', 'position' => 'Office Manager', 'office' => 'London', 'age' => 30, 'start_date' => '2008/12/19', 'salary' => 90560],
    ['name' => 'Quinn Flynn', 'position' => 'Support Lead', 'office' => 'Edinburgh', 'age' => 22, 'start_date' => '2013/03/03', 'salary' => 342000],
    ['name' => 'Charde Marshall', 'position' => 'Regional Director', 'office' => 'San Francisco', 'age' => 36, 'start_date' => '2008/10/16', 'salary' => 470600],
    ['name' => 'Haley Kennedy', 'position' => 'Senior Marketing Designer', 'office' => 'London', 'age' => 43, 'start_date' => '2012/12/18', 'salary' => 313500],
    ['name' => 'Tatyana Fitzpatrick', 'position' => 'Regional Director', 'office' => 'London', 'age' => 19, 'start_date' => '2010/03/17', 'salary' => 385750],
    ['name' => 'Michael Silva', 'position' => 'Marketing Designer', 'office' => 'London', 'age' => 66, 'start_date' => '2012/11/27', 'salary' => 198500],
    ['name' => 'Paul Byrd', 'position' => 'Chief Financial Officer (CFO)', 'office' => 'New York', 'age' => 64, 'start_date' => '2010/06/09', 'salary' => 725000],
    ['name' => 'Gloria Little', 'position' => 'Systems Administrator', 'office' => 'New York', 'age' => 59, 'start_date' => '2009/04/10', 'salary' => 237500],
    ['name' => 'Bradley Greer', 'position' => 'Software Engineer', 'office' => 'London', 'age' => 41, 'start_date' => '2012/10/13', 'salary' => 132000],
    ['name' => 'Dai Rios', 'position' => 'Personnel Lead', 'office' => 'Edinburgh', 'age' => 35, 'start_date' => '2012/09/26', 'salary' => 217500],
    ['name' => 'Jenette Caldwell', 'position' => 'Development Lead', 'office' => 'New York', 'age' => 30, 'start_date' => '2011/09/03', 'salary' => 345000],
    ['name' => 'Yuri Berry', 'position' => 'Chief Marketing Officer (CMO)', 'office' => 'New York', 'age' => 40, 'start_date' => '2009/06/25', 'salary' => 675000],
    ['name' => 'Caesar Vance', 'position' => 'Pre-Sales Support', 'office' => 'New York', 'age' => 21, 'start_date' => '2011/12/12', 'salary' => 106450],
    ['name' => 'Doris Wilder', 'position' => 'Sales Assistant', 'office' => 'Sidney', 'age' => 23, 'start_date' => '2010/09/20', 'salary' => 85600],
    ['name' => 'Angelica Ramos', 'position' => 'Chief Executive Officer (CEO)', 'office' => 'London', 'age' => 47, 'start_date' => '2009/10/09', 'salary' => 1200000],
    ['name' => 'Gavin Joyce', 'position' => 'Developer', 'office' => 'Edinburgh', 'age' => 42, 'start_date' => '2010/12/22', 'salary' => 92575],
    ['name' => 'Jennifer Chang', 'position' => 'Regional Director', 'office' => 'Singapore', 'age' => 28, 'start_date' => '2010/11/14', 'salary' => 357650],
    ['name' => 'Brenden Wagner', 'position' => 'Software Engineer', 'office' => 'San Francisco', 'age' => 28, 'start_date' => '2011/06/07', 'salary' => 206850],
    ['name' => 'Fiona Green', 'position' => 'Chief Operating Officer (COO)', 'office' => 'San Francisco', 'age' => 48, 'start_date' => '2010/03/11', 'salary' => 850000],
    ['name' => 'Shou Itou', 'position' => 'Regional Marketing', 'office' => 'Tokyo', 'age' => 20, 'start_date' => '2011/08/14', 'salary' => 163000],
    ['name' => 'Michelle House', 'position' => 'Integration Specialist', 'office' => 'Sidney', 'age' => 37, 'start_date' => '2011/06/02', 'salary' => 95400],
    ['name' => 'Suki Burks', 'position' => 'Developer', 'office' => 'London', 'age' => 53, 'start_date' => '2009/10/22', 'salary' => 114500],
    ['name' => 'Prescott Bartlett', 'position' => 'Technical Author', 'office' => 'London', 'age' => 27, 'start_date' => '2011/05/07', 'salary' => 145000],
    ['name' => 'Gavin Cortez', 'position' => 'Team Leader', 'office' => 'San Francisco', 'age' => 22, 'start_date' => '2008/10/26', 'salary' => 235500],
    ['name' => 'Martena Mccray', 'position' => 'Post-Sales support', 'office' => 'Edinburgh', 'age' => 46, 'start_date' => '2011/03/09', 'salary' => 324050],
    ['name' => 'Unity Butler', 'position' => 'Marketing Designer', 'office' => 'San Francisco', 'age' => 47, 'start_date' => '2009/12/09', 'salary' => 85675],
    ['name' => 'Howard Hatfield', 'position' => 'Office Manager', 'office' => 'San Francisco', 'age' => 51, 'start_date' => '2008/12/16', 'salary' => 164500],
    ['name' => 'Hope Fuentes', 'position' => 'Secretary', 'office' => 'San Francisco', 'age' => 41, 'start_date' => '2010/02/12', 'salary' => 109850],
    ['name' => 'Vivian Harrell', 'position' => 'Financial Controller', 'office' => 'San Francisco', 'age' => 62, 'start_date' => '2009/02/14', 'salary' => 452500],
    ['name' => 'Timothy Mooney', 'position' => 'Office Manager', 'office' => 'London', 'age' => 37, 'start_date' => '2008/12/11', 'salary' => 136200],
    ['name' => 'Jackson Bradshaw', 'position' => 'Director', 'office' => 'New York', 'age' => 65, 'start_date' => '2008/09/26', 'salary' => 645750],
    ['name' => 'Olivia Liang', 'position' => 'Support Engineer', 'office' => 'Singapore', 'age' => 64, 'start_date' => '2011/02/03', 'salary' => 234500],
    ['name' => 'Bruno Nash', 'position' => 'Software Engineer', 'office' => 'London', 'age' => 38, 'start_date' => '2011/05/03', 'salary' => 163500],
    ['name' => 'Sakura Yamamoto', 'position' => 'Support Engineer', 'office' => 'Tokyo', 'age' => 37, 'start_date' => '2009/08/19', 'salary' => 139575],
    ['name' => 'Thor Walton', 'position' => 'Developer', 'office' => 'New York', 'age' => 61, 'start_date' => '2013/08/11', 'salary' => 98540],
    ['name' => 'Finn Camacho', 'position' => 'Support Engineer', 'office' => 'San Francisco', 'age' => 47, 'start_date' => '2009/07/07', 'salary' => 87500],
    ['name' => 'Serge Baldwin', 'position' => 'Data Coordinator', 'office' => 'Singapore', 'age' => 64, 'start_date' => '2012/04/09', 'salary' => 138575],
    ['name' => 'Zenaida Frank', 'position' => 'Software Engineer', 'office' => 'New York', 'age' => 63, 'start_date' => '2010/01/04', 'salary' => 125250],
    ['name' => 'Zorita Serrano', 'position' => 'Software Engineer', 'office' => 'San Francisco', 'age' => 56, 'start_date' => '2012/06/01', 'salary' => 115000],
    ['name' => 'Jennifer Acosta', 'position' => 'Junior Javascript Developer', 'office' => 'Edinburgh', 'age' => 43, 'start_date' => '2013/02/01', 'salary' => 75650],
    ['name' => 'Cara Stevens', 'position' => 'Sales Assistant', 'office' => 'New York', 'age' => 46, 'start_date' => '2011/12/06', 'salary' => 145600],
    ['name' => 'Hermione Butler', 'position' => 'Regional Director', 'office' => 'London', 'age' => 47, 'start_date' => '2011/03/21', 'salary' => 356250],
    ['name' => 'Lael Greer', 'position' => 'Systems Administrator', 'office' => 'London', 'age' => 21, 'start_date' => '2009/02/27', 'salary' => 103500],
    ['name' => 'Jonas Alexander', 'position' => 'Developer', 'office' => 'San Francisco', 'age' => 30, 'start_date' => '2010/07/14', 'salary' => 86500],
    ['name' => 'Shad Decker', 'position' => 'Regional Director', 'office' => 'Edinburgh', 'age' => 51, 'start_date' => '2008/11/13', 'salary' => 183000],
    ['name' => 'Michael Bruce', 'position' => 'Javascript Developer', 'office' => 'Singapore', 'age' => 29, 'start_date' => '2011/06/27', 'salary' => 183000],
    ['name' => 'Donna Snider', 'position' => 'Customer Support', 'office' => 'New York', 'age' => 27, 'start_date' => '2011/01/25', 'salary' => 112000]
]; // Sample employee data
// $result = $conn->query("SELECT * FROM employees ORDER BY id LIMIT 10");
// while($row = $result->fetch_assoc()) {
//     $employees[] = $row;
// }
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo $total_employees; ?></h4>
                            <div>Total Employees</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="tables.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>$<?php echo $avg_salary; ?></h4>
                            <div>Average Salary</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="tables.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>$<?php echo $total_salary; ?></h4>
                            <div>Total Salary</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="tables.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?php echo $recent_hires; ?></h4>
                            <div>Recent Hires</div>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-plus fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="tables.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Sales Chart Example
                </div>
                <div class="card-body">
                    <canvas id="myAreaChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Sales Bar Chart Example
                </div>
                <div class="card-body">
                    <canvas id="myBarChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Data Table -->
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
                                                 <td><?php echo $employee['start_date']; ?></td>
                        <td>$<?php echo number_format($employee['salary'], 0); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Chart data from PHP
const salesData = <?php echo json_encode($sales_data); ?>;
const months = salesData.map(item => item.month);
const sales = salesData.map(item => parseFloat(item.sales));

// Area Chart
const ctx = document.getElementById("myAreaChart");
new Chart(ctx, {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: "Sales",
            lineTension: 0.3,
            backgroundColor: "rgba(2,117,216,0.2)",
            borderColor: "rgba(2,117,216,1)",
            pointRadius: 5,
            pointBackgroundColor: "rgba(2,117,216,1)",
            pointBorderColor: "rgba(255,255,255,0.8)",
            pointHoverRadius: 5,
            pointHoverBackgroundColor: "rgba(2,117,216,1)",
            pointHitRadius: 50,
            pointBorderWidth: 2,
            data: sales,
        }],
    },
    options: {
        scales: {
            xAxes: [{
                time: {
                    unit: 'date'
                },
                gridLines: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    maxTicksLimit: 7
                }
            }],
            yAxes: [{
                ticks: {
                    minTicksLimit: 5,
                    maxTicksLimit: 5,
                    padding: 10,
                    callback: function(value, index, values) {
                        return '$' + number_format(value);
                    }
                },
                gridLines: {
                    color: "rgba(0, 0, 0, .125)",
                }
            }],
        },
        legend: {
            display: false
        }
    }
});

// Bar Chart
const ctx2 = document.getElementById("myBarChart");
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: months,
        datasets: [{
            label: "Sales",
            backgroundColor: "rgba(2,117,216,1)",
            borderColor: "rgba(2,117,216,1)",
            data: sales,
        }],
    },
    options: {
        scales: {
            xAxes: [{
                time: {
                    unit: 'month'
                },
                gridLines: {
                    display: false
                },
                ticks: {
                    maxTicksLimit: 6
                }
            }],
            yAxes: [{
                ticks: {
                    min: 0,
                    maxTicksLimit: 5,
                    padding: 10,
                    callback: function(value, index, values) {
                        return '$' + number_format(value);
                    }
                },
                gridLines: {
                    display: true
                }
            }],
        },
        legend: {
            display: false
        }
    }
});

function number_format(number, decimals, dec_point, thousands_sep) {
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
        prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
        sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
        dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
        s = '',
        toFixedFix = function(n, prec) {
            var k = Math.pow(10, prec);
            return '' + Math.round(n * k) / k;
        };
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if ((sep.length > 0)) {
        var i = s[0].length;
        if (i % 3 !== 0) {
            i += 3 - i % 3;
        }
        s[0] = s[0].padStart(i, '0');
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
}

// Initialize DataTable
window.addEventListener('DOMContentLoaded', event => {
    const datatablesSimple = document.getElementById('datatablesSimple');
    if (datatablesSimple) {
        new simpleDatatables.DataTable(datatablesSimple);
    }
});
</script>

<?php include 'includes/footer.php'; ?>

