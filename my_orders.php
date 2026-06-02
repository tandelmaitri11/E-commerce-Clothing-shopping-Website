<?php
session_start();
include("header.php");
include("database.php");
if (!isset($_SESSION['user_id'])) {
    echo "<p style='margin-top:7%'>Please log in to view your orders.</p>";
    exit();
}

$user_id = $_SESSION['user_id'];
$order_query = "
   SELECT 
        om.order_id, 
        GROUP_CONCAT(pm.p_name ORDER BY pm.p_name ASC SEPARATOR '<br>') AS product_names, 
        bm.grand_total, 
        om.order_status, 
        bm.created_at
    FROM 
        order_mast om
    JOIN 
        order_detail od ON om.order_id = od.order_id
    JOIN 
        bill_mast bm ON od.bill_id = bm.bill_id
    JOIN 
        product_mast pm ON od.p_id = pm.p_id
    WHERE 
        om.user_id = '$user_id'
    GROUP BY 
        om.order_id
    ORDER BY 
        bm.created_at DESC;
";

$order_result = mysqli_query($conn, $order_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id']) && isset($_POST['action'])) {
    $order_id = $_POST['order_id'];
    $action = $_POST['action'];
    if ($action == 'Returned' || $action == 'Cancelled') {
        $update_status_query = "UPDATE order_mast SET order_status = '$action' WHERE order_id = '$order_id'";
        mysqli_query($conn, $update_status_query);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .orders-container {
            margin: 50px auto;
            margin-top: 7%;
            width: 80%;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .order-image {
            width: 80px;
            height: auto;
        }
        .details-link {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .details-link:hover {
            text-decoration: underline;
        }
        .action-buttons button {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            margin: 5px;
        }
        .return-button {
            background-color: #28a745;
            color: white;
        }
        .cancel-button {
            background-color: #dc3545;
            color: white;
        }
    </style>
    <script>
        function confirmAction(action = "return") {
            return confirm("Are you sure you want to return this order?");
        }
        function confirmAction(action = "cancel") {
            return confirm("Are you sure you want to cancel this order? \n\n(Contact us for refund of google pay or credit/debit card payment..!)");
        }
    </script>
</head>
<body>
    <div class="orders-container">
        <h2>My Orders</h2>
        <?php if ($order_result && mysqli_num_rows($order_result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Products</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Details</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($order_result)): ?>
                        <tr>
                            <td><?php echo $order['order_id']; ?></td>
                            <td><?php echo $order['product_names']; ?></td>
                            <td>₹<?php echo $order['grand_total']; ?></td>
                            <td><?php echo ucfirst($order['order_status']); ?></td>
                            <td><?php echo date("d-M-Y H:i:s", strtotime($order['created_at'])); ?></td>
                            <td>
                                <a class="details-link" href="history_order_details.php?order_id=<?php echo $order['order_id']; ?>">
                                    View Details
                                </a>
                            </td>
                            <td class="action-buttons">
                                <?php if ($order['order_status'] == 'Completed'): ?>
                                    <form method="POST" style="display:inline;" onsubmit="return confirmAction('return');">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                        <input type="hidden" name="action" value="Returned">
                                        <button type="submit" class="return-button">Return</button>
                                    </form>
                                <?php elseif (in_array($order['order_status'], ['Paid', 'Pending', 'Processing'])): ?>
                                    <form method="POST" style="display:inline;" onsubmit="return confirmAction('cancel');">
                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                        <input type="hidden" name="action" value="Cancelled">
                                        <button type="submit" class="cancel-button">Cancel</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="text-align: center; font-size: 18px; color: #666;">You have not placed any orders yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php include("footer.php") ?>
