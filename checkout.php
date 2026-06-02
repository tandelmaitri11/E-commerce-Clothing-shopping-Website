<?php
session_start();
include("header.php");
include("database.php");
$gst_rate = 0.02; 
$checkout_items = [];
$total = 0;
$gst = 0;
$grand_total = 0;
if (!isset($_SESSION['user_id'])) {
    echo "<p>Please log in to proceed to checkout.</p>";
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['cart_detail_id'])) {
    $cart_detail_id = $_GET['cart_detail_id'];
    $cart_query = "
        SELECT cd.qnt, cd.size, pm.p_name, pm.price, pm.p_img1, pm.p_id 
        FROM cart_detail cd 
        JOIN product_mast pm ON cd.p_id = pm.p_id 
        WHERE cd.cart_detail_id = '$cart_detail_id'";
}
if (isset($_GET['cart_id'])) {
    $cart_id = $_GET['cart_id'];
    $cart_query = "
        SELECT cd.qnt, cd.size, pm.p_name, pm.price, pm.p_img1, pm.p_id 
        FROM cart_detail cd 
        JOIN product_mast pm ON cd.p_id = pm.p_id 
        WHERE cd.cart_id = '$cart_id'";
}

$cart_result = mysqli_query($conn, $cart_query);

if ($cart_result && mysqli_num_rows($cart_result) > 0) {
    $checkout_items = mysqli_fetch_all($cart_result, MYSQLI_ASSOC);
    foreach ($checkout_items as $item) {
        $item_total = $item['price'] * $item['qnt'];
        $total += $item_total;
    }
    $gst = $total * $gst_rate;
    $grand_total = $total + $gst;
} else {
    echo "<p>Error fetching items: " . mysqli_error($conn) . "</p>";
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_SESSION['email'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $phone = $_POST['phone'];
    $payment_method = $_POST['payment_method'];
    $country = $_POST['country'];

    if (empty($email) || empty($first_name) || empty($last_name) || empty($address) || empty($city) || empty($state) || empty($pincode) || empty($phone) || empty($payment_method) || empty($country)) {
        echo "<p>All fields are required. Please fill in all details.</p>";
    } else {
        $bill_query = "
            INSERT INTO bill_mast (user_id, email, first_name, last_name, address, city, state, pincode, phone, payment_method, country, total_amount, gst, grand_total)
            VALUES ('$user_id', '$email', '$first_name', '$last_name', '$address', '$city', '$state', '$pincode', '$phone', '$payment_method', '$country', '$total', '$gst', '$grand_total')";
        
        if (mysqli_query($conn, $bill_query)) {
            $bill_id = mysqli_insert_id($conn);
            $order_query = "INSERT INTO order_mast (user_id, order_status) VALUES ('$user_id', 'Paid')";
            if (mysqli_query($conn, $order_query)) {
                $order_id = mysqli_insert_id($conn);
                foreach ($checkout_items as $item) {
                    $p_id = $item['p_id'];
                    $quantity = $item['qnt'];
                    $size = $item['size'];
                    $price = $item['price'];
                    $item_total = $price * $quantity;

                    $order_detail_query = "
                        INSERT INTO order_detail (order_id, user_id, bill_id, p_id, quantity, size, price, total)
                        VALUES ('$order_id', '$user_id', '$bill_id', '$p_id', '$quantity', '$size', '$price', '$item_total')";

                    if (mysqli_query($conn, $order_detail_query)) {
                        $stock_update_query = "
                            UPDATE product_mast 
                            SET stock = stock - '$quantity'
                            WHERE p_id = '$p_id'";
                        mysqli_query($conn, $stock_update_query);
                    } else {
                        echo "<p>Error saving order details for product ID $p_id: " . mysqli_error($conn) . "</p>";
                        exit();
                    }
                }
                echo "<script>alert('Order placed successfully!'); window.location.href = 'index.php';</script>";
                exit();
            } else {
                echo "<p>Error saving order: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p>Error saving billing details: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        h3{
            text-align: center;
        }
        .checkout-section {
            display: flex;
            justify-content: center;
            padding: 20px;
            margin-top: 4%;
        }
        .checkout-container {
            display: flex;
            justify-content: space-between;
            width: 80%;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .checkout-left, .checkout-right {
            width: 48%;
        }
        .checkout-header {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        form label {
            font-size: 16px;
            color: #555;
        }
        form input, form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        form textarea {
            resize: vertical;
        }
        form input[type="radio"] {
            margin-right: 5px;
        }
        .r{
            width: 5%;
        }
        .checkout-button {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .checkout-button:hover {
            background-color: #218838;
        }
        .checkout-items table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .checkout-items th, .checkout-items td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .checkout-items th {
            background-color: #f2f2f2;
            color: #333;
        }
        .checkout-items td img {
            max-width: 50px;
            height: auto;
        }
        .checkout-summary {
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            margin-top: 20px;
        }
        .checkout-summary p {
            font-size: 16px;
            color: #333;
            margin: 5px 0;
        }
        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
                align-items: center;
            }
            .checkout-left, .checkout-right {
                width: 100%;
                margin-bottom: 20px;
            }
            .checkout-items table {
                font-size: 14px;
            }
            .checkout-button {
                width: 100%;
            }
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }
        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            text-align: center;
        }
        .modal-content input,
        .modal-content button {
            display: block;
            margin: 10px auto;
            width: 80%;
            padding: 10px;
            font-size: 16px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <section style="margin-top: 6%;" class="checkout-section">
        <div class="checkout-container">
            <div class="checkout-left">
                <h3 class="checkout-header">Checkout</h3>
                <form id="checkoutForm" method="POST">
                    <h3>Billing Details</h3>
                    <label>Email:</label><br>
                    <?php echo $_SESSION['email']; ?><br><br>

                    <label>First Name:</label><br>
                    <input type="text" name="first_name" required><br><br>

                    <label>Last Name:</label><br>
                    <input type="text" name="last_name" required><br><br>

                    <label>Address:</label><br>
                    <textarea name="address" rows="3" required></textarea><br><br>

                    <label>City:</label><br>
                    <input type="text" name="city" required><br><br>

                    <label>State:</label><br>
                    <input type="text" name="state" required><br><br>

                    <label>PIN Code:</label><br>
                    <input type="text" name="pincode" required><br><br>

                    <label>Phone:</label><br>
                    <input type="tel" name="phone" required><br><br>

                    <label>Country:</label><br>
                    <input type="text" name="country" required><br><br>

                    <label>Payment Method:</label><br>
                    
                    <input type="radio" name="payment_method" class="r" value="Cash on Delivery" required onchange="togglePaymentFields()"> Cash on Delivery<br>
                    
                    <input type="radio" name="payment_method" class="r" value="Google Pay" required onchange="togglePaymentFields()"> Google Pay / Phone Pay<br>
                    
                    <div id="googlePayField" style="display: none; margin-left: 20px;">
                        <label for="upi_id">UPI ID:</label><br>
                        <input type="text" id="upi_id" name="upi_id" placeholder="Enter your UPI ID (name@bank)"><br>
                    </div>
                    
                    <input type="radio" name="payment_method" class="r" value="Credit/Debit Card" required onchange="togglePaymentFields()"> Credit / Debit Card<br>
                    
                    <div id="creditCardField" style="display: none; margin-left: 20px;">
                        <label for="card_number">Card Number:</label><br>
                        <input type="text" id="card_number" name="card_number" placeholder="Enter your card number"><br>
                        <label for="expiry_date">Expiry Date:</label><br>
                        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY"><br>
                        <label for="cvv">CVV:</label><br>
                        <input type="text" id="cvv" name="cvv" placeholder="Enter CVV"><br>
                    </div>

                    <button type="submit" class="checkout-button">Submit Billing Details</button>
                </form>

                <script>
                    function togglePaymentFields() {
                        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

                        const upiField = document.getElementById('upi_id');
                        const cardNumberField = document.getElementById('card_number');
                        const expiryDateField = document.getElementById('expiry_date');
                        const cvvField = document.getElementById('cvv');
                        document.getElementById('googlePayField').style.display = 'none';
                        document.getElementById('creditCardField').style.display = 'none';

                        upiField.required = false;
                        cardNumberField.required = false;
                        expiryDateField.required = false;
                        cvvField.required = false;

                        if (paymentMethod === 'Google Pay') {
                            document.getElementById('googlePayField').style.display = 'block';
                            upiField.required = true;
                        } else if (paymentMethod === 'Credit/Debit Card') {
                            document.getElementById('creditCardField').style.display = 'block';
                            cardNumberField.required = true;
                            expiryDateField.required = true;
                            cvvField.required = true;
                        }
                    }

                    document.getElementById('checkoutForm').addEventListener('submit', function (event) {
                        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
                        if (paymentMethod === 'Google Pay') {
                            const upiField = document.getElementById('upi_id').value;
                            const upiRegex = /^[a-zA-Z0-9.\-_]{3,}@[a-zA-Z]{3,}$/; 
                            if (!upiRegex.test(upiField)) {
                                alert('Please enter a valid UPI ID.');
                                event.preventDefault();
                                return false;
                            }
                        }

                        if (paymentMethod === 'Credit/Debit Card') {
                            const cardNumber = document.getElementById('card_number').value;
                            const expiryDate = document.getElementById('expiry_date').value;
                            const cvv = document.getElementById('cvv').value;

                            const cardRegex = /^\d{16}$/; 
                            const expiryRegex = /^(0[1-9]|1[0-2])\/\d{2}$/; 
                            const cvvRegex = /^\d{3}$/; 

                            if (!cardRegex.test(cardNumber)) {
                                alert('Please enter a valid 16-digit card number.');
                                event.preventDefault();
                                return false;
                            }
                            if (!expiryRegex.test(expiryDate)) {
                                alert('Please enter a valid expiry date in MM/YY format.');
                                event.preventDefault();
                                return false;
                            }
                            if (!cvvRegex.test(cvv)) {
                                alert('Please enter a valid 3-digit CVV.');
                                event.preventDefault();
                                return false;
                            }
                        }
                        return true;
                    });
                </script>
            </div>
        <div class="checkout-right">
                <?php if (count($checkout_items) > 0): ?>
                    <div class="checkout-items">
                        <table>
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Size</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($checkout_items as $item): ?>
                                    <tr>
                                        <td><img src="img/<?php echo $item['p_img1']; ?>" alt="Product Image" width="50"></td>
                                        <td><?php echo $item['p_name']; ?></td>
                                        <td>₹<?php echo $item['price']; ?></td>
                                        <td><?php echo $item['qnt']; ?></td>
                                        <td><?php echo $item['size']; ?></td>
                                        <td>₹<?php echo $item['price'] * $item['qnt']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="checkout-summary">
                        <p>Total: ₹<?php echo $total; ?></p>
                        <p>GST (2%): ₹<?php echo $gst; ?></p>
                        <p>Grand Total: ₹<?php echo $grand_total; ?></p>
                    </div>
                <?php else: ?>
                    <p>No items in your checkout.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php include("footer.php"); ?>
</body>
</html>
