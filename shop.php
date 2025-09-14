<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    
    <?php include('css.php'); ?>

</head>

<body>

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>

    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>shop</span></p>
    </section>

    <!-- heading section end -->


    <!-- category section start -->
     <?php
    include('connection.php');
    error_reporting(1);
    $query = "SELECT * FROM categories";
    $result = $connection->query($query);

    ?>

    <section class="category">
        <h1 class="title"> <span>our categories</span> <a href="category_create.php" class="btn title-btn">Add new category</a> </h1>

        <div class="box-container">
            <?php
            while ($row = mysqli_fetch_array($result)) { ?>

                <div class="box">
                    <img src="Pj_img/<?php echo $row['image']; ?>" class="card-img-top" alt="">
                    <h3><?php echo $row['name']; ?></h3>
                    <a href="category_update.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Update</a>
                    <a href="category_delete.php?id=<?php echo $row['id']; ?>&image=<?php echo $row['image'] ?>" class="btn btn-danger">Delete</a>
                </div>


            <?php
            }
            ?>

        </div>
    </section>

    <!-- category section end -->


    <!-- products section start--->

    <?php
    include('connection.php');
    error_reporting(1);

    $query = "SELECT id, name, image, price, description, quantity FROM products";
    $result = $connection->query($query);

    ?>

    <section class="products">
        <h1 class="title"> <span>our products</span> <button onclick="window.location.href='product_create.php'" class="btn title-btn">Add new product</button></h1>

        <div class="box-container">
            <?php
            while ($row = mysqli_fetch_array($result)) { ?>

            <div class="box">
                <div class="icons">
                    <a href="product_update.php?id=<?php echo $row['id']; ?>"><i class="ri-pencil-line"></i></a>
                    <a href="product_delete.php?id=<?php echo $row['id']; ?>&image=<?php echo $row['image']; ?>"><i class="ri-delete-bin-line"></i></a>
                    <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="ri-eye-line"></a>
                </div>
                <div class="image">
                    <img src="./pj_img/<?php echo $row['image']; ?>" class="card-img-top" alt="">
                </div>
                <div class="content">
                    <div class="price">$ <?php echo $row['price'] ?></div>
                    <h3><?php echo $row['name']; ?></h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <span> (<?php echo $row['quantity']; ?>) </span>
                    </div>
                </div>
            </div>
            <?php
             }

             ?>

            


        </div>
    </section> 

    <!-- products section end--->

    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

   
</body>

</html>