<?php
include("database.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['search_keyword'])) {
    $search_keyword = trim($_POST['search_keyword']);
    $search_keyword = mysqli_real_escape_string($conn, $search_keyword);
    $sql = "
        SELECT 'category' AS type, cate_name AS name,cate_id as id 
        FROM category_mast 
        WHERE cate_name LIKE '%$search_keyword%'
        UNION
        SELECT 'product' AS type, p_name AS name ,p_id as id
        FROM product_mast 
        WHERE p_name LIKE '%$search_keyword%';
    ";  
    $result = mysqli_query($conn, $sql);  
    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            if ($row['type'] == 'category') {
                header("Location: product.php?category=" . urlencode($row['name']));
                exit();
            } elseif ($row['type'] == 'product') {
                header("Location: detail.php?p_id=" . urlencode($row['id']));
                exit();
            }
        } else {
            $message = "No record found..!";
            echo "<script type='text/javascript'>alert('$message');</script>";
        }
    } else {
        $message = "Error executing query..!";
        echo "<script type='text/javascript'>alert('$message');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MS Fashion</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
</head>
<body>
    <header style="margin-bottom: auto;">
        <a href="#" class="logo">MS <span>Fashion.</span></a>
        <div class="bx bx-menu" id="menu-icon"></div>
        <ul class="navbar">
            <li><a href="index.php">Home</a></li>
            <li><a href="index.php#new">New Arrival</a></li>
            <li class="dropdown"><a>Women's</a>
                <ul class="dropdown-menu">
                    <?php
                        include("database.php");
                        $query="SELECT * FROM category_mast WHERE cate_name LIKE 'women%'";
                        $query_run=mysqli_query($conn,$query);
                        $check_product=mysqli_num_rows($query_run)>0;
                        if($check_product){
                            while($row = mysqli_fetch_array($query_run)){
                                $only_cate_name=str_replace('women ','',$row['cate_name']);
                                ?>
                                    <li><a href="product.php?category=<?php echo urldecode($row['cate_name'])?>"><?php echo $only_cate_name?></a></li>
                                <?php
                            }
                        }
                    ?>
                </ul>
            </li>
            <li class="dropdown"><a>Men's</a>
                <ul class="dropdown-menu">
                <?php
                        include("database.php");
                        $query="SELECT * FROM category_mast WHERE cate_name LIKE 'men%'";
                        $query_run=mysqli_query($conn,$query);
                        $check_product=mysqli_num_rows($query_run)>0;
                        if($check_product){
                            while($row = mysqli_fetch_array($query_run)){
                                $only_cate_name=str_replace('men ','',$row['cate_name']);
                                ?>
                                    <li><a href="product.php?category=<?php echo urldecode($row['cate_name'])?>"><?php echo $only_cate_name?></a></li>
                                <?php
                            }
                        }
                    ?>
                </ul>
            </li>
            <li><a href="product.php?category=<?php echo urldecode("couple")?>">Couple's</a></li>
            <li><a href="my_orders.php">My orders</a></li>
        </ul>
        </div>
        <form action="" method="POST" class="search-form">
        <div  class="search-div">
            <input type="search"  name="search_keyword" placeholder="Type to Search.." >
            <button name="search" class="search-btn"><i class='bx bx-search' style="font-size: 16px; color:black;"></i></button>
        </div>
        </form>
        <ul class="navbar secondary-nav">
            <?php
            if(!isset($_SESSION['user_id'])){?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php
            }else{?>
                <li><a href="logout.php">Log Out</a></li><?php
            }
            ?>
            <li><a href="account.php"><i class='bx bx-user' style="font-size: 21px; color:black; " onmouseover="this.style.color='#83b735';" onmouseout="this.style.color='black';" title="Your Account"></i></a></li>
            <li><a href="cart_detail.php"><i class='bx bx-cart' style="font-size: 22px; color:black; " onmouseover="this.style.color='#83b735';" onmouseout="this.style.color='black';" title="Cart"></i></a></li>
        </ul>
    </header>
</body>
</html>