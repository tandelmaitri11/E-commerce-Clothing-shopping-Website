<?php
session_start();
include("header.php");
include("database.php");
if (!isset($_SESSION['user_id'])) {
    echo "<p>Please log in to view your order details.</p>";
    exit();
}
$user_id = $_SESSION['user_id'];
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;
if (!$order_id) {
    echo "<p>Order ID is missing.</p>";
    exit();
}
$order_query = "
    SELECT 
        om.order_id, 
        pm.p_name, 
        pm.p_img1, 
        bm.total_amount,
        bm.gst, 
        bm.grand_total, 
        om.order_status, 
        bm.created_at, 
        bm.first_name,
        bm.last_name, 
        bm.address, 
        bm.city, 
        bm.pincode, 
        bm.phone, 
        bm.payment_method,
        od.size,         -- Added size
        od.quantity      -- Added quantity
    FROM 
        order_mast om
    JOIN 
        order_detail od ON om.order_id = od.order_id
    JOIN 
        bill_mast bm ON od.bill_id = bm.bill_id
    JOIN 
        product_mast pm ON od.p_id = pm.p_id
    WHERE 
        om.user_id = '$user_id' AND om.order_id = '$order_id'
";
$order_result = mysqli_query($conn, $order_query);

if (mysqli_num_rows($order_result) > 0) {
    $order = mysqli_fetch_all($order_result, MYSQLI_ASSOC);
} else {
    echo "<p>Order not found.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .order-details-container {
            margin: 50px auto;
            margin-top: 7%;
            width: 80%;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
            width: 100%;
        }
        .order-info, .billing-info {
            width: 48%;
            margin-bottom: 20px;
        }
        .order-info p, .billing-info p {
            margin: 5px 0;
        }
        .order-image {
            width: 100px;
            height: auto;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .order-info, .billing-info {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="order-details-container">
        <h2>Order Details</h2>
        <div class="order-info">
            <p><strong>Order ID:</strong> <?php echo $order[0]['order_id']; ?></p>
            
            <?php foreach ($order as $product): ?>
                <p><strong>Product Name:</strong> <?php echo $product['p_name']; ?></p>
                <p><strong>Product Image:</strong></p>
                <img class="order-image" src="img/<?php echo $product['p_img1']; ?>" alt="Product Image">
                
                <p><strong>Size:</strong> <?php echo $product['size']; ?></p>
                <p><strong>Quantity:</strong> <?php echo $product['quantity']; ?></p>
                
                <hr>
            <?php endforeach; ?>
            
            <p><strong>Total:</strong> ₹<?php echo $order[0]['total_amount']; ?></p>
            <p><strong>GST:</strong> ₹<?php echo $order[0]['gst']; ?></p>
            <p><strong>Grand Total:</strong> ₹<?php echo $order[0]['grand_total']; ?></p>
            <p><strong>Status:</strong> <?php echo ucfirst($order[0]['order_status']); ?></p>
            <p><strong>Order Date:</strong> <?php echo date("d-M-Y H:i:s", strtotime($order[0]['created_at'])); ?></p>
        </div>

        <div class="billing-info">
            <h3>Billing Information</h3><br>
            <p><strong>Name:</strong> <?php echo $order[0]['first_name']. ' ' .$order[0]['last_name']; ?></p>
            <p><strong>Address:</strong> <?php echo $order[0]['address']; ?></p>
            <p><strong>City:</strong> <?php echo $order[0]['city']; ?></p>
            <p><strong>PIN Code:</strong> <?php echo $order[0]['pincode']; ?></p>
            <p><strong>Phone Number:</strong> <?php echo $order[0]['phone']; ?></p>
            <p><strong>Payment Type:</strong> <?php echo ucfirst($order[0]['payment_method']); ?></p>
        </div>
        <a class="back-link" href="my_orders.php">Back to My Orders</a>
    </div>  
</body>
</html>
<?php include("footer.php")?>
