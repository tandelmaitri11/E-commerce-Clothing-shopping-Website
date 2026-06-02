<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/reg-login.css" type="text/css">
</head>
<body>
    <div style="padding-top: 4%;">
    <section class="sec">
    <?php
        include("database.php");
        $emailErr= $passwordErr = "";
        $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                if (empty($_POST["email"]) || empty($_POST["password"])) {
                    if(empty($_POST["email"]))
                        $emailErr = "email is required.."; 
                    else
                        $emailErr="";
                    if(empty($_POST["passowrd"]))
                        $passwordErr = "password is required..";
                    else {
                        $passwordErr="";
                    }
                }
            }
    ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST">
            <p class="p">Admin Login</p>
            <div><label class="label">Email ID:</label><br></div>
            <input type="email" class="email-pass" name="email" placeholder="name@mail.com" value="<?php echo htmlspecialchars($email);?>"/>
            <span class="error"><?php echo $emailErr;?></span><br><br>
        
            <label class="label">Password:</label><br>
            <input type="password" class="email-pass" name="password" placeholder="password" value="<?php echo htmlspecialchars($password);?>"/>
            <span class="error"><?php echo $passwordErr;?></span><br><br><br>

            <button type="submit" value="login" name="submit" class="btn">Login</button><br><br>
    <?php
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
            $password = filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);          
            if(!empty($email) && !empty($password))
            {
                $sql = "SELECT * FROM admin_mast WHERE email = '$email'";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    $user = mysqli_fetch_assoc($result);
                    if ($password === $user["password"]){
                        $_SESSION['admin_id']=$user['admin_id'];
                        $_SESSION['admin_name']=$user['name'];
                        header("location:admin_index.php");
                        exit;
                    } else {
                        echo "<p style='color:red'>Incorrect password..!</p>";
                    }
                } else {
                    echo "<p style='color:red'>Invalid email..!</p>";
                }
            }
        }
        mysqli_close($conn);
    ?>
    </form>
    </section>
    </div>
</body>
</html>