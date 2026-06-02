<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}
include 'database.php';
if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];

    $sql = "UPDATE order_mast SET order_status = '$order_status' WHERE order_id = '$order_id'";
    if (mysqli_query($conn, $sql)) {
        $message = "Order status updated successfully!";
    } else {
        $message = "Failed to update order status!";
    }
}
$orderSql = "SELECT o.order_id, o.user_id, o.order_date, o.order_status, 
                    SUM(d.quantity * d.price) AS total_amount, p.p_name
             FROM order_mast o 
             JOIN order_detail d ON o.order_id = d.order_id 
             JOIN product_mast p ON d.p_id = p.p_id
             GROUP BY o.order_id";
$orderResult = mysqli_query($conn, $orderSql);
$orders = mysqli_fetch_all($orderResult, MYSQLI_ASSOC);
$searchCondition = '';
if (isset($_GET['search_order_id']) && !empty(trim($_GET['search_order_id']))) {
    $search_order_id = mysqli_real_escape_string($conn, trim($_GET['search_order_id']));
    $searchCondition = "WHERE o.order_id = '$search_order_id'";
}
$orderSql = "SELECT o.order_id, o.user_id, o.order_date, o.order_status, 
                    SUM(d.quantity * d.price) AS total_amount, p.p_name
             FROM order_mast o 
             JOIN order_detail d ON o.order_id = d.order_id 
             JOIN product_mast p ON d.p_id = p.p_id
             $searchCondition
             GROUP BY o.order_id";
$orderResult = mysqli_query($conn, $orderSql);
$orders = mysqli_fetch_all($orderResult, MYSQLI_ASSOC);
if (empty($orders)) {
    $message = "No orders found for the given Order ID.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #2e7d32;
            text-align: center;
        }
        p {
            color: #555;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #c8e6c9;
        }
        th {
            background-color: #a5d6a7;
        }
        tr:hover {
            background-color: #F0FFF0;
        }
        select {
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #c8e6c9;
        }
        input[type="submit"] {
            background-color: #4caf50;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>Manage Orders</h1>
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>
    <form method="get" action="manage_order.php" style="text-align: right; margin-bottom: 20px;">
        <input type="text" name="search_order_id" placeholder="Search by Order ID" 
            value="<?= isset($_GET['search_order_id']) ? htmlspecialchars($_GET['search_order_id']) : '' ?>" style="padding: 8px; width: 200px; border: 1px solid #c8e6c9; border-radius: 4px;">
        <input type="submit" value="Search" style="background-color: #4caf50; color: white; padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer;">
    </form>
    <table>
    <tr>
        <th>Order ID</th>
        <th>User ID</th>
        <th>Product Name</th> 
        <th>Order Date</th>
        <th>Status</th>
        <th>Total Amount</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= $order['order_id'] ?></td>
            <td><?= $order['user_id'] ?></td>
            <td><?= $order['p_name'] ?></td>
            <td><?= $order['order_date'] ?></td>
            <td><?= $order['order_status'] ?></td>
            <td>₹<?= number_format($order['total_amount'], 2) ?></td>
            <td>
                <?php if (!in_array($order['order_status'], ['Cancelled', 'Returned'])): ?>
                    <form action="manage_order.php" method="post">
                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                        <select name="order_status">
                            <option value="Pending" <?= $order['order_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Processing" <?= $order['order_status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                            <option value="Completed" <?= $order['order_status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                        </select>
                        <input type="submit" name="update_order" value="Update">
                    </form>
                <?php elseif(in_array($order['order_status'], ['Returned'])): ?>
                    <form action="manage_order.php" method="post">
                        <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                        <input type="text" name="order_status" style="width: 85px; border:0" value="Exchanged" <?= $order['order_status'] == 'Exchanged' ? 'selected' : '' ?>>
                        <input type="submit" name="update_order" value="Update">
                    </form>
                <?php else: ?>
                    <span>-</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
    <br><div style="text-align: right;"><a href="admin_index.php"><--admin dashboard</a></div>
</body>
</html>
