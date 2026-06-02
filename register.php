<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Page</title>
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
     <header style="margin-bottom: auto;">
        <a href="#" class="logo">MS <span>Fashion.</span></a>
        <div class="bx bx-menu" id="menu-icon"></div>
            <ul class="navbar">
                <li><a href="index.php">Home</a></li>
            </ul>
        </div>
    </header>
    <div style="padding-top: 7%;">
    <section class="sec" style="max-width: 400px;">
    <?php
        include("database.php");
        $fnameErr = $emailErr = $passwordErr = $securityque1Err = $securityque2Err= "";
        $fname =filter_input(INPUT_POST,"fname",FILTER_SANITIZE_SPECIAL_CHARS);
        $lname =filter_input(INPUT_POST,"lname",FILTER_SANITIZE_SPECIAL_CHARS);
        $email =filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        $securityque1 =filter_input(INPUT_POST,"securityque1",FILTER_SANITIZE_SPECIAL_CHARS);
        $securityque2 =filter_input(INPUT_POST,"securityque2",FILTER_SANITIZE_SPECIAL_CHARS);
        $password =filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
        $password_hash=password_hash($password,PASSWORD_DEFAULT);
        if($_SERVER["REQUEST_METHOD"]=="POST"){
            if(empty($_POST["fname"]) || empty($_POST["email"]) || empty($_POST["password"]) || empty($_POST["securityque1"]) || empty($_POST["securityque2"])){
                if(empty($_POST["fname"])){ $fnameErr= "Please enter First name";}
                else{ $fnameErr="";}
                if(empty($_POST["email"])){ $emailErr= "Please enter your email";}
                else{$emailErr="";}
                if(empty($_POST["password"])){ $passwordErr= "Please enter password";}
                else{$passwordErr="";}
                if(empty($_POST["securityque1"])){ $securityque1Err= "Please enter answer";}
                else{$securityque1Err="";}
                if(empty($_POST["securityque2"])){ $securityque2Err= "Please enter answer";}
                else{$securityque2Err="";}
            }
        }
    ?> 
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="POST">
            <p class="p">Register</p>
            <label class="lable"><b>Name:</b></label><br>
            <input type="text" class="ipt1" placeholder="First Name" name="fname" style="width: 43%;" value="<?php echo htmlspecialchars($fname);?>"/>
            <input type="text" class="ipt1" placeholder="Last Name" name="lname"style="width: 43%;" value="<?php echo htmlspecialchars($lname);?>">
            <span class="error"><?php echo $fnameErr;?></span><br><br>
            
            <label class="lable"><b>Email:</b></label><br>
            <input type="text" class="ipt" placeholder="name@gmail.com" name="email" id="email" value="<?php echo htmlspecialchars($email);?>">
            <span class="error"><?php echo $emailErr;?></span><br><br>
            
            <label class="lable"><b>Password:</b></label><br>
            <input type="password" class="ipt" placeholder="Password" name="password" id="password" value="<?php echo htmlspecialchars($password);?>"> 
            <span class="error"><?php echo $passwordErr;?></span><br><br>
            
            <label class="lable"><b>Security Question 1:</b></label><br>
            <input type="text" class="ipt" placeholder="In what city were you born?" name="securityque1" id="securityque1" value="<?php echo htmlspecialchars($securityque1);?>"> 
            <span class="error"><?php echo $securityque1Err;?></span><br><br>

            <label class="lable"><b>Security Question 2:</b></label><br>
            <input type="text" class="ipt" placeholder="Name of your first school.." name="securityque2" id="securityque2" value="<?php echo htmlspecialchars($securityque2);?>">
            <span class="error"><?php echo $securityque2Err;?></span><br><br>

            <p>By creating an account you agree to our<br> <a href="privacy.php">Terms & Privacy</a>.</p> <br>    
            <button type="submit" value="register" name="submit" class="btn">Register</button><br><br>
            <div class="d">
                <p>Already have an account?<a href="login.php" class="a">Login</a></p> 
            </div> 
    <?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $fname =filter_input(INPUT_POST,"fname",FILTER_SANITIZE_SPECIAL_CHARS);
        $lname =filter_input(INPUT_POST,"lname",FILTER_SANITIZE_SPECIAL_CHARS);
        $email =filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        $securityque1 =filter_input(INPUT_POST,"securityque1",FILTER_SANITIZE_SPECIAL_CHARS);
        $securityque2 =filter_input(INPUT_POST,"securityque2",FILTER_SANITIZE_SPECIAL_CHARS);
        $password =filter_input(INPUT_POST,"password",FILTER_SANITIZE_SPECIAL_CHARS);
        $password_hash=password_hash($password,PASSWORD_DEFAULT);
        if    (empty($_POST["fname"]))       { echo "";}
        elseif(empty($_POST["email"]))       { echo "";}
        elseif(empty($_POST["password"]))    { echo "";}
        elseif(empty($_POST["securityque1"])){ echo "";}
        elseif(empty($_POST["securityque2"])){ echo "";}
        else{
            $sql="INSERT INTO user_mast(fname,lname,email,password,securityque1,securityque2) VALUES ('$fname','$lname','$email','$password_hash','$securityque1','$securityque2')";
            try{
                mysqli_query($conn,$sql);
                $user_id=$conn->insert_id;
                $_SESSION['user_id']=$user_id;
                $_SESSION['email']=$email;
                $_SESSION['username']=$fname.' '.$lname;
                header("Location:index.php");    
            }catch(mysqli_sql_exception){
                echo"<p style='color:red'>Sign up failed..</p>";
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