<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}
include 'database.php';
if (isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action == 'add') {
        $name = $_POST['p_name'];
        $price = $_POST['price'];
        $del_price = $_POST['del_price'];
        $category = $_POST['cate_name'];
        $description = $_POST['description'];
        $details = $_POST['details'];
        $stock = $_POST['stock'];
        $image1 = $_POST['p_img1'];
        $image2= $_POST['p_img2'];
        $image3 = $_POST['p_img3'];
        $sql = "INSERT INTO product_mast (p_name, price,del_price, cate_name, description,details, stock, p_img1,p_img2,p_img3)
                VALUES ('$name', '$price','$del_price' ,'$category', '$description','$details', '$stock', '$image1', '$image2', '$image3')";
        mysqli_query($conn, $sql);
        $message = "Product added successfully!";
    }
    if ($action == 'edit') {
        $id = $_POST['p_id'];
        $name = $_POST['p_name'];
        $price = $_POST['price'];
        $del_price = $_POST['del_price'];
        $category = $_POST['cate_name'];
        $description = $_POST['description'];
        $details = $_POST['details'];
        $stock = $_POST['stock'];
        $image1 = $_POST['p_img1'];
        $image2= $_POST['p_img2'];
        $image3 = $_POST['p_img3'];
        $sql = "UPDATE product_mast SET p_name='$name', price='$price',del_price='$del_price', cate_name='$category', description='$description',details='$details', stock='$stock' , p_img1='$image1' , p_img2='$image2' , p_img3='$image3'
                WHERE p_id='$id'";
        mysqli_query($conn, $sql);
        $message = "Product updated successfully!";
    }

    if ($action == 'delete') {
        $id = $_POST['p_id'];
        $sql = "DELETE FROM product_mast WHERE p_id='$id'";
        mysqli_query($conn, $sql);
        $message = "Product deleted successfully!";
    }
}
if (isset($_GET['sort_stock'])) {
    $sql = "SELECT * FROM product_mast ORDER BY stock ASC";
} else {
    $sql = "SELECT * FROM product_mast ORDER BY p_id"; 
}

$result = mysqli_query($conn, $sql);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Products</title>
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
        h2 {
            color: #388e3c; 
        }
        p {
            color: #555; 
            text-align: center;
        }
        form {
            background-color: #e8f5e9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input[type="text"],
        input[type="number"],
        textarea,
        select {
            width: 97%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #c8e6c9; 
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4caf50; 
            color: white; 
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        input[type="submit"]:hover {
            background-color: #45a049; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #c8e6c9; 
        }
        th {
            background-color: #a5d6a7; 
        }
        tr:hover {
            background-color: #F0FFF0; 
        }
        img {
            border-radius: 3px; 
        }
    </style>
    </head>
<body>
    <h1>Admin - Add / Update / Delete Product </h1>
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>
    <h2><?php echo isset($_POST['edit_product']) ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form action="manage_product.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="<?php echo isset($_POST['edit_product']) ? 'edit' : 'add'; ?>">
        <?php if (isset($_POST['edit_product'])): ?>
            <input type="hidden" name="p_id" value="<?= $_POST['p_id']; ?>">
        <?php endif; ?>
        <label for="name">Product Name:</label>
        <input type="text" name="p_name" value="<?= isset($_POST['p_name']) ? $_POST['p_name'] : ''; ?>" required><br>
        <label for="price">Price:</label>
         <input type="number" name="price" value="<?= isset($_POST['price']) ? $_POST['price'] : ''; ?>" required><br>
        <label for="price">Old Price:</label>
        <input type="number" name="del_price" value="<?= isset($_POST['del_price']) ? $_POST['del_price'] : ''; ?>" required><br>
        <?php
        $categorySql = "SELECT * FROM category_mast";
        $categoryResult = mysqli_query($conn, $categorySql);
        $categories = mysqli_fetch_all($categoryResult, MYSQLI_ASSOC);
        ?>
        <label for="category">Category:</label>
        <select name="cate_name" style="width: 98.5%;" required>
            <option value="">Select a category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['cate_name']; ?>" <?= isset($_POST['cate_name']) && $_POST['cate_name'] == $category['cate_name'] ? 'selected' : ''; ?>>
                    <?= $category['cate_name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label for="description">Description:</label>
        <textarea name="description" required><?= isset($_POST['description']) ? $_POST['description'] : ''; ?></textarea><br>
        <label for="description">Details:</label>
        <textarea name="details" required><?= isset($_POST['details']) ? $_POST['details'] : ''; ?></textarea><br>
        <label for="quantity">Stock:</label>
        <input type="number" name="stock" value="<?= isset($_POST['stock']) ? $_POST['stock'] : ''; ?>" required><br>
        <label for="image">Image 1:</label>
        <input type="text" name="p_img1" placeholder="category / image-name.xyz" value="<?= isset($_POST['p_img1']) ? $_POST['p_img1'] : ''; ?>" required><br>
        <label for="image">Image 2:</label>
        <input type="text" name="p_img2" placeholder="category / image-name.xyz" value="<?= isset($_POST['p_img2']) ? $_POST['p_img2'] : ''; ?>" required><br>
        <label for="image">Image 3:</label>
        <input type="text" name="p_img3" placeholder="category / image-name.xyz" value="<?= isset($_POST['p_img3']) ? $_POST['p_img3'] : ''; ?>" required><br><br>
        <input type="submit" value="<?php echo isset($_POST['edit_product']) ? 'Update Product' : 'Add Product'; ?>"><br><br>
        <div style="text-align: right;"><a href="admin_index.php"><--admin dashboard</a></div>
    </form>
    <form action="manage_product.php" method="get">
        <input type="submit" name="sort_stock" value="Sort by Stock (Low to High)">
    </form>
   
    <h2>Products</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Old Price</th>
            <th>Description</th>
            <th>Details</th>
            <th>Image</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['p_id'] ?></td>
                <td><?= $product['p_name'] ?></td>
                <td><?= $product['cate_name'] ?></td>
                <td><?= $product['price'] ?></td>
                <td><?= $product['del_price'] ?></td>
                <td style="width: 30%;"><?= $product['description'] ?></td>
                <td style="width: 20%;"><?= $product['details'] ?></td>
                <td style="display: flex;"><img src="img/<?= $product['p_img1'] ?>" width="100">
                                           <img src="img/<?= $product['p_img2'] ?>" width="100">
                                           <img src="img/<?= $product['p_img3'] ?>" width="100"></td>
                <td><?= $product['stock'] ?></td>
                <td style="width: 7%;">
                    <form action="manage_product.php" method="post">
                        <input type="hidden" name="edit_product" value="true">
                        <input type="hidden" name="p_id" value="<?= $product['p_id'] ?>">
                        <input type="hidden" name="p_name" value="<?= $product['p_name'] ?>">
                        <input type="hidden" name="cate_name" value="<?= $product['cate_name'] ?>">
                        <input type="hidden" name="price" value="<?= $product['price'] ?>">
                        <input type="hidden" name="del_price" value="<?= $product['del_price'] ?>">
                        <input type="hidden" name="description" value="<?= $product['description'] ?>">
                        <input type="hidden" name="details" value="<?= $product['details'] ?>">
                        <input type="hidden" name="stock" value="<?= $product['stock'] ?>">
                        <input type="hidden" name="p_img1" value="<?= $product['p_img1']?>">
                        <input type="hidden" name="p_img2" value="<?= $product['p_img2']?>">
                        <input type="hidden" name="p_img3" value="<?= $product['p_img3']?>">
                        <input type="submit" value="Edit">
                    </form>
                    <form action="manage_product.php" method="post">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="p_id" value="<?= $product['p_id'] ?>">
                        <input type="submit" value="Delete" onclick="return confirm('Are you sure?');">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
