<?php
    session_start();
    include("header.php");
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <style>
        .detail-body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .detail-section {
            margin: 0 auto;
            max-width: 1200px;
            padding: 20px;
        }
        .product-container {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .image-slider {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            width: 400px;
        }
        .image-slider img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            object-fit: cover;
            display: none; 
        }
        .image-slider img.active {
            display: block; 
        }
        .prev, .next {
            position: absolute;
            top: 50%;
            font-size: 24px;
            color: #333;
            background-color: #fff;
            border: none;
            padding: 10px;
            cursor: pointer;
            transform: translateY(-50%);
            z-index: 1;
        }
        .prev {
            left: 10px;
        }
        .next {
            right: 10px;
        }
        .prev:hover, .next:hover {
            background-color: #e0e0e0;
        }
        .product-details {
            flex: 1;
            padding-left: 30px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .product-details h3 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .product-details span {
            font-size: 20px;
            font-weight: bold;
            color: #27ae60;
        }
        .product-details span i {
            color: #999;
        }
        .product-details p {
            font-size: 16px;
            margin-bottom: 20px;
        }
        form .detail-button {
            background-color: #27ae60;
            color: #fff;
            border: none;
            padding: 10px 20px !important;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px;
            transition: background-color 0.3s ease;
            font-size: 16px;
        }
        form .detail-button:hover {
            background-color: #218c53;
        }
        .buy-now {
            background-color: #e74c3c;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 25PX;
            transition: background-color 0.3s ease;
            font-size: 16px;
            width: 140px;
            height: 44PX;
        }
        .buy-now:hover {
            background-color: #c0392b;
        }
        /* Media Queries */
        @media screen and (max-width: 768px) {
            .product-container {
                flex-direction: column;
            }

            .image-slider {
                width: 100%;
            }

            .product-details {
                padding-left: 0;
                text-align: center;
            }
        }
        .size-qnt-container {
            display: flex;
            align-items: center;
            gap: 15px; 
            margin-bottom: 17px; 
        }
        .size-select {
            padding: 8px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 150px;
        }
        .qnt-input {
            padding: 8px;
            font-size: 14px;
            width: 80px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .size-qnt-container label {
            font-size: 16px;
            font-weight: bold;
            margin-right: 5px;
        }

    </style>
</head>
<body class="detail-body">
    <section style="margin-top: 6%;" class="detail-section">
        <div class="product-container">
            <div class="image-slider">
                <?php
                    include("database.php");
                    if(isset($_GET['p_id'])){
                        $p_id = $_GET['p_id'];
                    }
                    $query="SELECT * FROM `product_mast` WHERE p_id='$p_id'";
                    $query_run=mysqli_query($conn,$query);
                    $check_product=mysqli_num_rows($query_run)>0;
                    if($check_product){
                        $images = [];
                        while($row = mysqli_fetch_array($query_run)){
                            $images[] = $row;
                        }

                        foreach ($images as $index => $image) {
                            ?>
                            <img class="<?php echo $index === 0 ? 'active' : ''; ?>" src="img/<?php echo $image['p_img1']?>" alt="Product Image">
                            <img class="<?php echo $index === 0 ? 'active' : ''; ?>" src="img/<?php echo $image['p_img2']?>" alt="Product Image">
                            <img class="<?php echo $index === 0 ? 'active' : ''; ?>" src="img/<?php echo $image['p_img3']?>" alt="Product Image">
                            <?php
                        }
                    } else {
                        echo "No Product Found..!";
                    }
                ?>
                <button class="prev">&#10094;</button>
                <button class="next">&#10095;</button>
            </div>

            <div class="product-details">
                <?php
                    if($check_product){
                        foreach ($images as $row) {
                            ?>
                            <h3><?php echo $row['p_name']?></h3>
                            <span>₹<?php echo $row['price']?>.00 &nbsp <i style="text-decoration: line-through; opacity: 10px; font-size:15px">₹<?php echo $row['del_price'];?>.00</i></span><br>
                            <p><b>Description:</b><br><?php echo $row['description']?></p>
                            <p><b>Detail:</b><br><?php echo $row['details']?></p>
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>"> 
                                <div class="size-qnt-container">
                                    <label for="size">Select Size:</label>
                                    <select name="size" id="size" class="size-select" required>
                                        <option value="">--Select Size--</option>
                                        <option value="S">Small</option>
                                        <option value="M">Medium</option>
                                        <option value="L">Large</option>
                                        <option value="XL">Extra Large</option>
                                    </select>
                                    <label for="qnt">Quantity:</label>
                                    <input type="number" name="qnt" id="qnt" class="qnt-input" value="1" min="1" required>
                                </div>
                                <button class="detail-button" type="submit" name="add_to_cart">Add To Cart</button>                        
                                <button class="buy-now" type="submit" name="buy_now">&nbsp Buy Now &nbsp</button>
                            </form>
                            <?php        
                        }
                    }
                ?>
            </div>
        </div>
    </section>
    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.image-slider img');
        const totalSlides = slides.length;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (i === index) {
                    slide.classList.add('active');
                }
            });
        }
        document.querySelector('.prev').addEventListener('click', () => {
            currentSlide = (currentSlide === 0) ? totalSlides - 1 : currentSlide - 1;
            showSlide(currentSlide);
        });

        document.querySelector('.next').addEventListener('click', () => {
            currentSlide = (currentSlide === totalSlides - 1) ? 0 : currentSlide + 1;
            showSlide(currentSlide);
        });
        showSlide(currentSlide);
    </script>
    <?php
    include("footer.php");
    ?>
</body>
</html>