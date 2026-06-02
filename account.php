<?php
session_start();
include("database.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM user_mast WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    echo "User not found.";
    exit();
}
$message="";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $new_email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $fname = mysqli_real_escape_string($conn, $fname);
    $lname = mysqli_real_escape_string($conn, $lname);
    $new_email = mysqli_real_escape_string($conn, $new_email);
    $password = mysqli_real_escape_string($conn, $password);
    
    $stored_password_hash = $user['password']; 

    if (password_verify($password, $stored_password_hash)) {
        $update_query = "UPDATE user_mast SET fname='$fname',lname='$lname', email='$new_email' WHERE user_id='$user_id'";
        if (mysqli_query($conn, $update_query)) {
            $message = "Account details updated successfully!";
            $result = mysqli_query($conn, $query);
            if ($result && mysqli_num_rows($result) > 0) {
                $user = mysqli_fetch_assoc($result);
            }
        } else {
            $message = "Error updating account details.";
        }
    } else {
        $message = "Incorrect password. Please try again.";
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    $password = trim($_POST['password']);

    $password = mysqli_real_escape_string($conn, $password);
    $new_password = mysqli_real_escape_string($conn, $new_password);
    $confirm_password = mysqli_real_escape_string($conn, $confirm_password);

    if (password_verify($password,$user['password'])){
        
        if ($new_password === $confirm_password) {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            
            $update_query = "UPDATE user_mast SET password='$new_password_hash' WHERE user_id='$user_id'";
            if (mysqli_query($conn, $update_query)) {
                $message = "Password updated successfully!";
            } else {
                $message = "Error updating password.";
            }
        } else {
            $message = "Passwords do not match!";
        }
    } else {
        $message = "Old password is incorrect..!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .sec {
            position: relative;
            max-width: 420px;
            border: 1px solid gainsboro;
            margin: auto;
            border-radius: 13px;
            padding: 1rem 2rem;
            background: #FFFFFF;
            box-shadow: 0px 187px 75px rgba(0, 0, 0, 0.01), 
                        0px 105px 63px rgba(0, 0, 0, 0.05), 
                        0px 47px 47px rgba(0, 0, 0, 0.09), 
                        0px 12px 26px rgba(0, 0, 0, 0.1);
            height: fit-content;
            text-align: center;
        }
        .form-section {
            display: none;
        }
        .btn {
            width: 93%;
            height: 35px;
            background-color: #0066ff;
            border-radius: 7px;
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            margin-top: 1rem;
            padding-top: 2px;
            border: none;
        }
        .btn:hover {
            background-color: #005ce6;
            font-size: 16.5px;
        }
        .btn1 {
            width: auto;
            height: 30px;
            background-color: #0066ff;
            border-radius: 7px;
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            padding: 8px;
            padding-top: 2px;
            margin-top: 1rem;
            border: none;
        }
        .btn1:hover {
            background-color: #005ce6;
        }
        .email-pass, .ipt, .ipt1 {
            width: 90%;
            height: 30px;
            margin-bottom: 1rem;
            padding: 0.5rem;
            border: 1px solid #dcdcdc;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
        }
        .ipt1 {
            width: 43%;
        }
        .email-pass:hover, .ipt:hover, .ipt1:hover {
            border-color: black;
            transition: 0.2s;
        }
    </style>
</head>
<body style="margin-top: 10%;">
    <header>
        <h2>Your Account</h2>
        <nav>
            <a href="index.php">Home</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <section class="sec">
            <h2>Your Information</h2><br>
            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['fname']); echo ' '.htmlspecialchars($user['lname']); ?></p><br>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p><br>
            <p><strong>Password:</strong>*******</p><br>
            <button class="btn1" onclick="toggleForm('update-info-form')">Update Info</button>
            <button class="btn1" onclick="toggleForm('change-password-form')">Change Password</button>

            <form method="POST" id="update-info-form" class="form-section">
                <br><label for="name">Name:</label><br>
                <input type="text" id="fname" name="fname" class="ipt1" value="<?php echo htmlspecialchars($user['fname']); ?>" required>
                <input type="text" id="lname" name="lname" class="ipt1" value="<?php echo htmlspecialchars($user['lname']); ?>" required><br><br>

                <label for="email">New Email:</label>
                <input type="email" id="email" name="email" class="email-pass" value="<?php echo htmlspecialchars($user['email']); ?>" required><br><br>

                <label for="password">Current Password:</label>
                <input type="password" id="password" class="email-pass" name="password" required><br><br>

                <button type="submit" class="btn" name="update">Update</button><br>
            </form>
            <form method="POST" id="change-password-form" class="form-section">
                <br><h3>Verify Your Old Password</h3><br>
                <label for="password">Current Password:</label>
                <input type="password" id="password" class="email-pass" name="password" required><br><br>

                <h3>Enter Your New Password</h3><br>
                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" class="ipt" name="new_password" required><br><br>

                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" class="ipt" name="confirm_password" required><br><br>

                <button type="submit" class="btn" name="change_password">Change Password</button>
            </form>
        </section>
    </div>
    <?php
    if($message){
        echo "<script type='text/javascript'>alert('$message');</script>";
    }
    ?>
    <script>
        function toggleForm(formId) {
            var form = document.getElementById(formId);
            if (form.style.display === "none" || form.style.display === "") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
</body>
</html>
