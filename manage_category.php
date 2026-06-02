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
        $name = $_POST['cate_name'];
        
        $sql = "INSERT INTO category_mast (cate_name) VALUES ('$name')";
        mysqli_query($conn, $sql);
        $message = "Category added successfully!";
    }

    if ($action == 'edit') {
        $id = $_POST['cate_id'];
        $name = $_POST['cate_name'];

        $sql = "UPDATE category_mast SET cate_name='$name' WHERE cate_id='$id'";
        mysqli_query($conn, $sql);
        $message = "Category updated successfully!";
    }

    if ($action == 'delete') {
        $id = $_POST['cate_id'];
        $sql = "DELETE FROM category_mast WHERE cate_id='$id'";
        mysqli_query($conn, $sql);
        $message = "Category deleted successfully!";
    }
}
$sql = "SELECT * FROM category_mast";
$result = mysqli_query($conn, $sql);
$categories = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Categories</title>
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
        input[type="text"], textarea {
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
            width: 50%;
            margin: 20px auto; 
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background-color: #4caf50;
            color: #ffffff;
            font-size: 1.1em;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        td {
            color: #555;
        }
        td:last-child {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Admin - Manage Categories</h1>
    <?php if (isset($message)) { echo "<p>$message</p>"; } ?>
    <h2><?php echo isset($_POST['edit_category']) ? 'Edit Category' : 'Add New Category'; ?></h2>
    <form action="manage_category.php" method="post">
        <input type="hidden" name="action" value="<?php echo isset($_POST['edit_category']) ? 'edit' : 'add'; ?>">
        
        <?php if (isset($_POST['edit_category'])): ?>
            <input type="hidden" name="cate_id" value="<?= $_POST['cate_id']; ?>">
        <?php endif; ?>
        
        <label for="cate_name">Category Name:</label>
        <input type="text" name="cate_name" value="<?= isset($_POST['cate_name']) ? $_POST['cate_name'] : ''; ?>" required><br><br>

        <input type="submit" value="<?php echo isset($_POST['edit_category']) ? 'Update Category' : 'Add Category'; ?>"><br><br>

        <div style="text-align: right;"><a href="admin_index.php"><--admin dashboard</a></div>
    </form>
    <h2>Categories</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($categories as $category): ?>
            <tr>
                <td><?= $category['cate_id'] ?></td>
                <td><?= $category['cate_name'] ?></td>
                <td>
                    <form action="manage_category.php" method="post" style="display:inline;">
                        <input type="hidden" name="edit_category" value="true">
                        <input type="hidden" name="cate_id" value="<?= $category['cate_id'] ?>">
                        <input type="hidden" name="cate_name" value="<?= $category['cate_name'] ?>">
                        <input type="submit" value="Edit">
                    </form>
                    <form action="manage_category.php" method="post" style="display:inline; margin:5%;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="cate_id" value="<?= $category['cate_id'] ?>">
                        <input type="submit" value="Delete" onclick="return confirm('Are you sure?');">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
