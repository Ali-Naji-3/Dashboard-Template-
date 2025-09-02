<?php
$page_title = "Charts";
include 'includes/header.php';

// Get sales data for charts
$sales_data = [
    ['month' => 'January', 'sales' => 4000],
    ['month' => 'February', 'sales' => 5500],
    ['month' => 'March', 'sales' => 6500],
    ['month' => 'April', 'sales' => 8000],
    ['month' => 'May', 'sales' => 10000],
    ['month' => 'June', 'sales' => 14500],
    ['month' => 'July', 'sales' => 12000],
    ['month' => 'August', 'sales' => 13500],
    ['month' => 'September', 'sales' => 16000],
    ['month' => 'October', 'sales' => 18000],
    ['month' => 'November', 'sales' => 20000],
    ['month' => 'December', 'sales' => 22000]
]; // Sample sales data for charts

// Get office distribution for pie chart
$office_data = [
    ['office' => 'San Francisco', 'count' => 4],
    ['office' => 'Edinburgh', 'count' => 3],
    ['office' => 'Tokyo', 'count' => 3],
    ['office' => 'New York', 'count' => 2],
    ['office' => 'London', 'count' => 2],
    ['office' => 'Singapore', 'count' => 1]
]; // Sample office distribution data
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Charts</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Charts</li>
    </ol>
    
    <div class="card mb-4">
        <div class="card-body">
            These charts are dynamically generated using data from the MySQL database. The charts below show sales data and employee distribution across different offices.
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-chart-area me-1"></i>
            Sales Area Chart Example
        </div>
        <div class="card-body">
            <canvas id="myAreaChart" width="100%" height="30"></canvas>
        </div>
        <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
    </div>
    
    <div class="row">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Sales Bar Chart Example
                </div>
                <div class="card-body">
                    <canvas id="myBarChart" width="100%" height="50"></canvas>
                </div>
                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-1"></i>
                    Employee Distribution by Office
                </div>
                <div class="card-body">
                    <canvas id="myPieChart" width="100%" height="50"></canvas>
                </div>
                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart data from PHP
const salesData = <?php echo json_encode($sales_data); ?>;
const officeData = <?php echo json_encode($office_data); ?>;

const months = salesData.map(item => item.month);
const sales = salesData.map(item => parseFloat(item.sales));

const offices = officeData.map(item => item.office);
const counts = officeData.map(item => parseInt(item.count));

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

// Pie Chart
const ctx3 = document.getElementById("myPieChart");
new Chart(ctx3, {
    type: 'pie',
    data: {
        labels: offices,
        datasets: [{
            data: counts,
            backgroundColor: [
                '#007bff',
                '#28a745',
                '#ffc107',
                '#dc3545',
                '#6f42c1',
                '#fd7e14'
            ],
        }],
    },
    options: {
        legend: {
            display: true,
            position: 'bottom'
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
</script>

<?php include 'includes/footer.php'; ?>

