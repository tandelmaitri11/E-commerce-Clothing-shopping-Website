<?php
session_start();
ob_start(); 
include("header.php");
include("database.php");

$cart_items = []; 

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $cart_query = "SELECT * FROM cart_mast WHERE user_id='$user_id'";
    $cart_result = mysqli_query($conn, $cart_query);

    if ($cart_result) {
        $cart = mysqli_fetch_assoc($cart_result);

        if ($cart) {
            $cart_id = $cart['cart_id'];

            $cart_items_query = "
            SELECT cd.cart_detail_id, cd.qnt, cd.size, pm.p_name, pm.price, pm.p_img1, pm.p_id 
            FROM cart_detail cd
            JOIN product_mast pm ON cd.p_id = pm.p_id
            WHERE cd.cart_id='$cart_id'
            ";
            $cart_items_result = mysqli_query($conn, $cart_items_query);

            if ($cart_items_result) {
                $total = 0;
                $gst_rate = 0.02; 

                if (mysqli_num_rows($cart_items_result) > 0) {
                    while ($cart_item = mysqli_fetch_assoc($cart_items_result)) {
                        $item_total = $cart_item['price'] * $cart_item['qnt'];
                        $total += $item_total;
                        
                        $cart_items[] = $cart_item;
                    }
                    $gst = $total * $gst_rate;
                    $grand_total = $total + $gst;
                } else {
                    echo "<p>Your cart is empty.</p>";
                    $cart_items_result = null;
                }
            } else {
                echo "<p>Error fetching cart items: " . mysqli_error($conn) . "</p>";
            }
        } else {
            echo "<p>Your cart is empty.</p>";
        }
    } else {
        echo "<p>Error fetching cart: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='margin-top:7%'>Please log in to view your cart.</p>";
    exit;
}

if (isset($_POST['update_cart'])) {
    $cart_detail_id = $_POST['cart_detail_id'];
    $new_quantity = $_POST['quantity'];

    $update_query = "UPDATE cart_detail SET qnt='$new_quantity' WHERE cart_detail_id='$cart_detail_id'";
    if (mysqli_query($conn, $update_query)) {
        header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
        exit();
    } else {
        echo "<p style='color: red;'>Failed to update cart: " . mysqli_error($conn) . "</p>";
    }
}

if (isset($_POST['delete_item'])) {
    $cart_detail_id = $_POST['cart_detail_id'];

    $delete_query = "DELETE FROM cart_detail WHERE cart_detail_id='$cart_detail_id'";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
        exit();
    } else {
        echo "<p style='color: red;'>Failed to delete product: " . mysqli_error($conn) . "</p>";
    }
}

if (isset($_POST['buy_all'])) {
    header("Location: checkout.php?cart_id=$cart_id");
    exit();
}

if (isset($_POST['buy_item'])) {
    $cart_detail_id = $_POST['cart_detail_id'];
    header("Location: checkout.php?cart_detail_id=$cart_detail_id");
    exit();
}
?>

<style>
    .cart {
        color: black;
        margin-bottom: 22px;
        text-align: center;
    }
    .container {
        width: 80%;
        margin: 0 auto;
    }
    .cart-items {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        padding: 17px;
        margin-top: 20px;
    }
    .cart-items table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .cart-items table, th, td {
        border: 1px solid #ddd;
    }
    .cart-items th, td {
        padding: 10px;
        text-align: center;
    }
    .cart-items th {
        background-color:#282525;
        color: whitesmoke;
    }
    .cart-items tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .cart-items img {
        border-radius: 4px;
    }
    .cart-items button {
        background-color: #83b735;
        color: #fff;
        border: none;
        padding: 8px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }
    .cart-items button:hover {
        background-color: #83b735;
    }
    .cart-items form {
        display: inline;
    }
    .cart-items input[type="number"] {
        width: 60px;
        text-align: center;
        padding: 4px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    .cart-items p {
        font-size: 16px;
        color: #555;
        margin: 20px 0;
    }
    header {
        margin-bottom: 20px;
    }
    footer {
        margin-top: 20px;
    }
    .cart-summary{
        text-align: right;
    }
</style>

<section style="margin-top: 4%;" class="detail-section">
    <div class="product-container">
        <div class="cart-items">
            <h3 class="cart">Your Cart</h3>
            <?php if (count($cart_items) > 0): ?>
                <table border="1" cellpadding="10" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Size</th> 
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $cart_item): ?>
                            <tr>
                                <td><img src="img/<?php echo $cart_item['p_img1']; ?>" alt="Product Image" width="50"></td>
                                <td><?php echo $cart_item['p_name']; ?></td>
                                <td><?php echo $cart_item['size']; ?></td> 
                                <td>₹<?php echo $cart_item['price']; ?></td>
                                <td>
                                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                        <input type="hidden" name="cart_detail_id" value="<?php echo $cart_item['cart_detail_id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $cart_item['qnt']; ?>" min="1" required>
                                        <button type="submit" name="update_cart">Update</button>
                                    </form>
                                </td>
                                <td>₹<?php echo $cart_item['price'] * $cart_item['qnt']; ?></td>
                                <td>
                                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                        <input type="hidden" name="cart_detail_id" value="<?php echo $cart_item['cart_detail_id']; ?>">
                                        <button type="submit" name="delete_item">Delete</button>
                                    </form>
                                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                        <input type="hidden" name="cart_detail_id" value="<?php echo $cart_item['cart_detail_id']; ?>">
                                        <button type="submit" name="buy_item">Buy</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cart-summary">
                    <p>Total: ₹<?php echo number_format($total, 2); ?></p>
                    <p>GST (2%): ₹<?php echo number_format($gst, 2); ?></p>
                    <p><strong>Grand Total: ₹<?php echo number_format($grand_total, 2); ?></strong></p>
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <button type="submit" name="buy_all">&nbsp Buy All &nbsp</button>

                </div>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
            <div><a href="index.php"><--Continue Shopping</a></div></div>
    </div>
    
</section>

<?php
include("footer.php");
ob_end_flush(); 
?>
