<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include("database.php");
$lowStockQuery = "SELECT p_name, stock FROM product_mast WHERE stock < 15";
$lowStockResult = mysqli_query($conn, $lowStockQuery);
$lowStockProducts = [];
while ($row = mysqli_fetch_assoc($lowStockResult)) {
    $lowStockProducts[] = $row;
}
$salesQuery = "SELECT MONTH(created_at) AS month, SUM(total) AS total_sales FROM order_detail GROUP BY MONTH(created_at) ORDER BY MONTH(created_at)";
$salesResult = mysqli_query($conn, $salesQuery);
$ordersQuery = "SELECT MONTH(created_at) AS month, COUNT(*) AS total_orders FROM order_detail GROUP BY MONTH(created_at) ORDER BY MONTH(created_at)";
$ordersResult = mysqli_query($conn, $ordersQuery);
$salesData = array_fill(0, 12, 0); 
$ordersData = array_fill(0, 12, 0); 
$currentMonth = date("n"); 
$months = [];
for ($i = 1; $i <= $currentMonth; $i++) {
    $months[] = date("M", mktime(0, 0, 0, $i, 10)); 
}
$yearQuery = "SELECT DISTINCT YEAR(created_at) AS year FROM order_detail ORDER BY year DESC";
$yearResult = mysqli_query($conn, $yearQuery);
$years = [];
while ($row = mysqli_fetch_assoc($yearResult)) {
    $years[] = $row['year'];
}

while ($salesRow = mysqli_fetch_assoc($salesResult)) {
    $monthIndex = $salesRow['month'] - 1; 
    if ($salesRow['month'] <= $currentMonth) { 
        $salesData[$monthIndex] = (int) $salesRow['total_sales'];
    }
}
while ($ordersRow = mysqli_fetch_assoc($ordersResult)) {
    $monthIndex = $ordersRow['month'] - 1;
    if ($ordersRow['month'] <= $currentMonth) { 
        $ordersData[$monthIndex] = (int) $ordersRow['total_orders'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fc;
            color: #333;
        }
        .sidebar {
            width: 250px;
            background-color: #ffffff;
            height: 100vh;
            position: fixed;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .sidebar-header {
            padding: 22px;
            font-size: 1.5em;
            font-weight: bold;
            text-align: center;
            color: #4CAF50;
            border-bottom: 1px solid #ddd;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        .sidebar-menu li {
            padding: 15px 20px;
        }
        .sidebar-menu li a {
            text-decoration: none;
            color: #333;
            display: block;
            transition: color 0.3s ease;
        }
        .sidebar-menu li a:hover {
            color: #4CAF50;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            
        }
        .dashboard-header h1 {
            font-size: 2em;
            font-weight: bold;
            color: #333;
        }
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .card {
            background-color: #ffffff;
            padding: 17px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .card h2 {
            font-size: 1.5em;
            color: #4CAF50;
            margin: 7px 0;
        }
        .card p {
            font-size: 1.2em;
            color: #666;
        }
        .chart-container {
            margin-top: 10px;
            background-color: #ffffff;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            justify-items: center;
        }
        .chart-title {
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
        }
        .admin-account {
            text-align: center;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .account-link {
            display: inline-block;
            margin-bottom: 5px;
            transition: transform 0.3s ease;
        }
        .account-link:hover {
            transform: scale(1.1);
        }
        .admin-name {
            font-size: 1.2em;
            color: #333;
            font-weight: bold;
        }
        .filter-container {
            margin: 4px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
        }   
        .filter-container label {
            font-weight: bold;
            color: #333;
        }
        .filter-container select {
            padding: 5px 8px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f8f9fc;
            color: #333;
            transition: border-color 0.3s ease;
        }
        .filter-container select:focus {
            outline: none;
            border-color: #4CAF50;
        }
        .filter-container button {
            padding: 8px 15px;
            font-size: 14px;
            color: #fff;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .filter-container button:hover {
            background-color: #3a9d43;
            transform: scale(1.05);
        }
        .filter-container button:active {
            transform: scale(1);
        }
        .notification {
            color: #333;
            padding: 14px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
        }
        .notification p {
            margin: 0;
            font-size: 1.2em;
        }
        .notification ul {
            list-style: none;
            padding-left: 0;
        }
        .notification li {
            font-size: 1em;
        }
        .notification a {
            color: #4CAF50;
            text-decoration: none;
            font-size: 0.8em;
        }
        .notification a:hover {
            text-decoration: underline;
        }
        
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-header">Admin Panel</div>
    <div class="admin-account">
        <a href="admin_account.php" class="account-link">
            <i class='bx bx-user' style="font-size: 30px; color: black;" 
               onmouseover="this.style.color='#83b735';" 
               onmouseout="this.style.color='black';"></i>
        </a>
        <div class="admin-name">
            Your Account
        </div>
        </div>
        <ul class="sidebar-menu">
            <li><a href="manage_product.php">Manage Products</a></li>
            <li><a href="manage_category.php">Manage Categories</a></li>
            <li><a href="manage_order.php">Manage Orders</a></li>
            <li><a href="manage_user.php">Manage Users</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header class="dashboard-header">
            <h1>Welcome, <?php echo $_SESSION['admin_name']; ?></h1>
        </header>

        <div class="dashboard-cards">
            <div class="card">
                <h2><?php
                        $sql = "SELECT SUM(total) FROM order_detail;";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo "₹".$row['SUM(total)'];
                    ?>
                </h2>
                <p>Total Sales</p>
            </div>
            <div class="card">
                <h2><?php
                        $sql = "SELECT COUNT(*) FROM order_detail;";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo $row['COUNT(*)'];
                    ?>
                </h2>
                <p>Total Orders</p>
            </div>
            <div class="card">
                <h2>
                    <?php
                        $sql = "SELECT COUNT(*) FROM user_mast;";
                        $result = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_assoc($result);
                        echo $row['COUNT(*)'];
                    ?>
                </h2>
                <p>Total Users</p>
            </div>
        </div>

        <?php if (!empty($lowStockProducts)): ?>
            <div class="notification">
                <p><strong>Low Stock Alert:</strong></p>
                <ul>
                    <?php foreach ($lowStockProducts as $product): ?>
                        <li><?php echo $product['p_name']; ?> - <?php echo $product['stock']; ?> left</li>
                    <?php endforeach; ?>
                </ul>
                <p><a href="manage_product.php">View Products</a></p>
            </div>
        <?php endif; ?>

    <div class="chart-container">
        <div class="filter-container">
        <form id="filterForm">
            <label for="startYear">Year:</label>
            <select id="startYear">
                <?php foreach ($years as $year): ?>
                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                <?php endforeach; ?>
            </select>&nbsp;&nbsp;

            <label for="startMonth">Start Month:</label>
            <select id="startMonth">
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?php echo $i; ?>"><?php echo date("F", mktime(0, 0, 0, $i, 10)); ?></option>
                <?php endfor; ?>
            </select>&nbsp;&nbsp;

            <label for="endMonth">End Month:</label>
            <select id="endMonth">
                <?php for ($i = 1; $i <= 12; $i++): ?>
                    <option value="<?php echo $i; ?>" <?php echo ($i === $currentMonth) ? 'selected' : ''; ?>>
                        <?php echo date("F", mktime(0, 0, 0, $i, 10)); ?>
                    </option>
                <?php endfor; ?>
            </select>&nbsp;&nbsp;

            <button type="button" onclick="applyFilter()">Apply</button>
        </form>

        </div>
    </div>
    <div class="chart-container">
        <div class="chart-title">Sales and Orders Chart</div>
        <canvas id="salesChart"></canvas>
    </div>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [
                    {
                        label: 'Sales',
                        data: <?php echo json_encode($salesData); ?>,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderWidth: 2,
                        tension: 0.3,
                        yAxisID: 'y1'
                    },
                    {
                        label: 'Orders',
                        data: <?php echo json_encode($ordersData); ?>,
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        borderWidth: 2,
                        tension: 0.3,
                        yAxisID: 'y2'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y1: {
                        beginAtZero: true,
                        position: 'left',
                        ticks: {
                            callback: function(value) {
                                return '₹' + value;
                            }
                        }
                    },
                    y2: {
                        beginAtZero: true,
                        position: 'right',
                        ticks: {
                            callback: function(value) {
                                return value;
                            }
                        }
                    }
                }
            }
        });
        function applyFilter() {
    const selectedYear = document.getElementById('startYear').value;
    const startMonth = parseInt(document.getElementById('startMonth').value, 10);
    const endMonth = parseInt(document.getElementById('endMonth').value, 10);

    if (startMonth > endMonth) {
        alert("Start month must be earlier than or equal to end month.");
        return;
    }
    const filteredMonths = <?php echo json_encode($months); ?>.slice(startMonth - 1, endMonth);
    const filteredSalesData = <?php echo json_encode($salesData); ?>.slice(startMonth - 1, endMonth);
    const filteredOrdersData = <?php echo json_encode($ordersData); ?>.slice(startMonth - 1, endMonth);
    salesChart.data.labels = filteredMonths.map((month, index) => `${month} ${selectedYear}`);
    salesChart.data.datasets[0].data = filteredSalesData;
    salesChart.data.datasets[1].data = filteredOrdersData;
    salesChart.update();
}
    </script>
</body>
</html>
