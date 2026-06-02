<?php
session_start();
include('database.php');
if (!isset($_SESSION['admin_name'])) {
    header("Location: admin_login.php");
    exit();
}
if (isset($_POST['delete'])) {
    $user_id = $_POST['user_id']; 
    $sql = "DELETE FROM user_mast WHERE user_id='$user_id'";
    $conn->query($sql);
    header("Location: manage_user.php"); 
    exit();
}
$sql = "SELECT * FROM user_mast";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f9f2;
            color: #333;
        }
        .container {
            width: 80%;
            margin: 20px auto;
            margin-top: 5%;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #eaf6ea;
        }
        input[type="submit"] {
            background-color: #f44336;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #d32f2f;
        }
        form {
            display: inline-block;
        }
        @media (max-width: 768px) {
            .container {
                width: 100%;
                padding: 10px;
            }

            table, th, td {
                font-size: 14px;
            }

            input[type="submit"] {
                padding: 6px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container" >
        <h1>Manage Users</h1>
        <table>
            <tr>
                <th>User ID</th>
                <th>First name</th>
                <th>Last name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['user_id']; ?></td>
                    <td><?php echo $row['fname']; ?></td>
                    <td><?php echo $row['lname']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td style="text-align: center;">
                        <form method="POST" action="">
                            <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                            <input type="submit" name="delete" value="Delete" onclick="return confirm('Are you sure you want to delete this user?');">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <div style="text-align: right;"><a href="admin_index.php"><--admin dashboard</a></div>
    </div>
</body>
</html>
