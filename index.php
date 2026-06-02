<?php
    session_start();
    include("header.php");
?>
    <section class="session" style="margin-top:4%;margin-bottom:3%; position:relative; z-index:1; pointer-events:auto;">
    <?php
        if(isset($_SESSION['user_id'])) {
            echo "Welcome, " . $_SESSION['username'] . "...";
        }
    ?>
    </section>

    <?php
        if (isset($_GET['message']) && $_GET['message'] == 'logged_out') {
            echo "<script>alert('You have successfully logged out.');</script>";
        }
    ?>
    <section class="home" id="home" style="margin-top: -8.5%;">
    <div class="home-text">
        <div class="slider-container">
            <div class="slider">
                <?php
                $query = "SELECT * FROM advertisement";
                $query_run = mysqli_query($conn, $query);
                $check_product = mysqli_num_rows($query_run) > 0;
                if ($check_product) {
                    while ($row = mysqli_fetch_array($query_run)) {
                        ?>
                        <div class="slide">
                            <img src="img/<?php echo $row['ad_img']; ?>" alt="" style="width:100%; height:auto;">
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
            <button class="prev-btn">&#10094;</button>
            <button class="next-btn">&#10095;</button>
        </div>
    </div>
</section>
<style>
    .slider-container {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .slider {
        display: flex;
        transition: transform 0.5s ease-in-out;
        width: 100%;
    }

    .slide {
        min-width: 100%;
        box-sizing: border-box;
    }

    .prev-btn, .next-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(0, 0, 0, 0.5);
        color: white;
        border: none;
        padding: 10px;
        cursor: pointer;
        z-index: 10;
    }

    .prev-btn {
        left: 10px;
    }

    .next-btn {
        right: 10px;
    }

    .text-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        text-align: center;
    }
</style>
 <script>
    document.addEventListener("DOMContentLoaded", () => {
        const slider = document.querySelector(".slider");
        const slides = document.querySelectorAll(".slide");
        const prevBtn = document.querySelector(".prev-btn");
        const nextBtn = document.querySelector(".next-btn");

        let currentIndex = 0;

        const updateSliderPosition = () => {
            slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        };

        nextBtn.addEventListener("click", () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSliderPosition();
        });

        prevBtn.addEventListener("click", () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateSliderPosition();
        });
    });
</script>
    
    <section class="shop" id="shop">
        <div class="heading" style="margin-top: -7%;">
            <span>Collection</span>
            <h2>Best Selling</h2>
        </div>
        <div class="shop-container">
            <?php
                include("database.php");
                $query="SELECT * FROM product_mast ORDER BY stock LIMIT 6;";
                $query_run=mysqli_query($conn,$query);
                $check_product=mysqli_num_rows($query_run)>0;
                if($check_product){
                    while($row = mysqli_fetch_array($query_run)){
                        ?>
                        <div class="box">
                        <div class="box-img">
                            <a href="detail.php?p_id=<?php echo urlencode($row['p_id'])?>"><img src="img/<?php echo $row['p_img1']?>" alt=""></a>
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

    <section class="new" id="new" style="margin-top: -4%;">
        <div class="heading">
            <span>New Arrival</span>
            <h2>Shop Now</h2>
        </div>
        <div class="new-container">
            
            <?php
                include("database.php");
                $query="SELECT * FROM product_mast ORDER by p_id DESC LIMIT 3;";
                $query_run=mysqli_query($conn,$query);
                $check_product=mysqli_num_rows($query_run)>0;
                if($check_product){
                    while($row = mysqli_fetch_array($query_run)){
                        ?>
                        <div class="box">
                        <div class="box-img">
                            <a href="detail.php?p_id=<?php echo urlencode($row['p_id'])?>"><img src="img/<?php echo $row['p_img1']?>" alt=""></a>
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
    <section class="about" id="about">
        <div class="about-img">
            <?php
                $query="SELECT * FROM about";
                $query_run=mysqli_query($conn,$query);
                $check_product=mysqli_num_rows($query_run)>0;
                if($check_product){
                    while($row = mysqli_fetch_array($query_run)){
                        ?>
                            <img src="img/<?php echo $row['a_img']?>" alt=""></a>
                        <?php
                    }
                }
                ?>
        </div>
        <div class="about-text">
            <span>About Us</span>
            <h3><br>Trendy style,timeless elegence,effortless chic</h3>
            <p>At MS Fashion, we blend timeless elegance with contemporary trends to offer fashion-forward clothing that empowers and inspires. 
                <br><br>Discover your unique style with our curated collections that redefine everyday chic.</p>
            <a href="aboutus.php" class="btn">Learn More.</a>
        </div>
    </section>
    <section>
        <div class="detail" >
        <div class="detail-box">
            <img src="img\delivery.png" alt="" style="width: 55px;">
            <p>Free Delivery</p>
        </div>
        <div class="detail-box">
            <img src="img\return.png" alt="" style="width: 45px;">
            <p>Easy Return</p>
        </div>
        <div class="detail-box">
            <img src="img\quality.png" alt="" style="width: 43px; height:45px;">
            <p>Best Quality</p>
        </div>
        </div>
    </section>
<?php
    include("footer.php");
?>
</body>
</html>