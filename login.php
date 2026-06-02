<?php
    session_start();
    include("database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/reg-login.css" type="text/css">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700&display=swap");
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
            scroll-padding-top: 2rem;
            list-style: none;
            text-decoration: none;
            font-family: "Poppins", sans-serif;
        }
        :root {
            --text-color: #000000;
            --main-color: #83b735;
        }
        section {
            padding: 50px 10%;
        }
        header {
            position: fixed;
            width:100%;
            top: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 100px;
            background: #edecea;
        }
        .logo {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-color);
        }
        .logo span {
            color: var(--main-color);
        }
        .navbar {
            position: relative;
            display: flex;
        }
        .navbar a {
            font-size: 1rem;
            padding: 10px 20px;
            font-weight: 500;
            color: var(--text-color);
        }
        .navbar a:hover {
            color: var(--main-color);
        }
        #menu-icon {
            font-size: 2rem;
            cursor: pointer;
            display: none;
        }
    </style>
</head>
<body>
     <!-- Navbar -->
     <header style="margin-bottom: auto;">
        <a href="#" class="logo">MS <span>Fashion.</span></a>
        <div class="bx bx-menu" id="menu-icon"></div>
            <ul class="navbar">
                <li><a href="index.php">Home</a></li>
            </ul>
        </div>
    </header>
    <div style="padding-top: 10%;">
    <section class="sec" style="max-width: 350px;">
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
            <p class="p">Login to your Account</p>
            <br>
            <div><label class="label">Email ID:</label><br></div>
            <input type="email" class="email-pass" name="email" placeholder="name@mail.com" value="<?php echo htmlspecialchars($email);?>"/>
            <span class="error"><?php echo $emailErr;?></span><br><br>
        
            <label class="label">Password:</label><br>
            <input type="password" class="email-pass" name="password" placeholder="password" value="<?php echo htmlspecialchars($password);?>"/>
            <span class="error"><?php echo $passwordErr;?></span><br><br>

            <div class="d">
                <a href="forgotpassword.php" class="a">Forgot password?</a><br><br>
            </div>
            <button type="submit" value="login" name="submit" class="btn">Login</button><br><br>
            <div class="d">
                Don't have an account?
                <a href="register.php" class="a">Sign up</a><br><br>
            </div>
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
                    }
                }

                $sql = "SELECT * FROM user_mast WHERE email = '$email'";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    $user = mysqli_fetch_assoc($result);
                    if (password_verify($password, $user["password"])) {
                        $_SESSION['user_id']=$user['user_id'];
                        $_SESSION['email']=$email;
                        $_SESSION['username']=$user['fname'].' '.$user['lname'];
                        header("Location:index.php");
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