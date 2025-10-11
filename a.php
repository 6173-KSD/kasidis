<?php
// --- 1. Database Connection ---
$servername = "127.0.0.1";
$username = "root";
$password = "Kim2546";
$dbname = "computer_shop";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- 2. Query for Total Sales Revenue ---
$total_sales_sql = "
    SELECT SUM(p.price * od.quantity) AS total_revenue
    FROM order_details od
    JOIN products p ON od.product_id = p.product_id
";
$total_sales_result = $conn->query($total_sales_sql);
$total_revenue = 0;
if ($total_sales_result->num_rows > 0) {
    $row = $total_sales_result->fetch_assoc();
    $total_revenue = $row['total_revenue'];
}


// --- 3. Query for Monthly Order Counts ---
$monthly_orders_sql = "
    SELECT 
        DATE_FORMAT(order_date, '%Y-%m') AS month, 
        COUNT(order_id) AS total_orders 
    FROM 
        orders 
    GROUP BY 
        month 
    ORDER BY 
        month
";
$monthly_orders_result = $conn->query($monthly_orders_sql);

$months = [];
$totals = [];
if ($monthly_orders_result->num_rows > 0) {
    while ($row = $monthly_orders_result->fetch_assoc()) {
        $months[] = $row['month'];
        $totals[] = $row['total_orders'];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>สรุปยอดขายรายเดือน</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 20px;
        }
        h1, h2 {
            color: #333;
        }
        .chart-container {
            width: 80%;
            max-width: 1200px;
            margin: 40px auto;
        }
    </style>
</head>
<body>

    <hr>

    <div class="chart-container">
        <h2>กราฟยอดขายรายเดือน (จำนวนออเดอร์) - กษิดิศ ศรีกงพลี (อาร์ม)</h2>
        <canvas id="salesChart"></canvas>
    </div>

    <script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line', // เปลี่ยนเป็น 'line' สำหรับกราฟเส้น
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'จำนวนออเดอร์ต่อเดือน',
                data: <?php echo json_encode($totals); ?>,
                backgroundColor: 'rgba(255, 99, 132, 0.5)', // พื้นหลังกราฟเส้นสีแดง
                borderColor: 'rgba(255, 99, 132, 1)',      // เส้นกราฟสีแดงเข้ม
                borderWidth: 2,                             // เพิ่มความหนาของเส้น
                fill: true,                                 // เติมสีพื้นหลังใต้เส้น
                lineTension: 0.4                            // ทำให้เส้นโค้งมนขึ้น
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'จำนวนออเดอร์'
                    }
                },
                x: {
                     title: {
                        display: true,
                        text: 'เดือน'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
    </script>

</body>
</html>