<?php
    session_start();
    include("header.php");
?>
     <section class="shop" id="shop" style="margin-top:3%">
        
            <?php
                include("database.php");
                if(isset($_GET['category'])){
                    $cate_name = $_GET['category'];
                }?>
                    <div class="heading">
                    <span style="font-size: 30px;"><?php echo $cate_name ?></span>
                    </div>
                    <div class="shop-container"> 
                <?php
                $query="SELECT * FROM `product_mast` WHERE cate_name='$cate_name'";
                $query_run=mysqli_query($conn,$query);
                $check_product=mysqli_num_rows($query_run)>0;
                if($check_product){
                    while($row = mysqli_fetch_array($query_run)){
                        $p_id=$row['p_id'];
                        ?>
                        <div class="box">
                        <div class="box-img">
                            <a href="detail.php?p_id=<?php echo urlencode($p_id); ?>"><img src="img/<?php echo $row['p_img1']?>" alt=""></a>
                        </div>
                        <div class="title-price">
                            <h3><?php echo $row['p_name']?></h3>
                        </div>
                        <span>₹<?php echo $row['price']?>.00</span><span style="font-size: 14px;"><i style="text-decoration: line-through; opacity: 10px;" >₹<?php echo $row['del_price'];?>.00</i></span>
                        <div class='view' title='view details'><a href="detail.php?p_id=<?php echo urlencode($row['p_id'])?>">view</a></div>
                        </div>
                        <?php        
                    }
                }
                else{
                    echo "No Product Found..!";
                }
            ?>
        </div>
    </section>
<?php
    include("footer.php");
?>
</body>
</html>