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

    <?php
    include('connection.php');
    error_reporting(1);

    $query = "SELECT * FROM blog";
    $result = $connection->query($query);

   ?>
   

    <?php include('connection.php'); ?>

    <?php include('header.php'); ?>


    <?php include('navbar.php'); ?>

    <!-- heading section start -->

    <section class="heading">
        <h3>our shop</h3>
        <p><a href="index.php">home</a> / <span>blog</span></p>
    </section>

    <!-- heading section end -->

    <!-- blog section start -->

    <section class="blog">
        <h1 class="title"> <span>our blogs</span> <a href="blog_create.php" class="btn title-btn">Add new blog</a> </h1>


        <div class="box-container">
             <?php
            while ($row = mysqli_fetch_array($result)) { ?>


                <div class="box">
                    <div class="image">
                        <img src="pj_img/<?php echo $row['image']; ?>" alt="">
                    </div>
                    <div class="content">
                        <h3><?php echo $row['title'] ?></h3>
                        <p><?php echo $row['description'] ?></p>
                        <a href="blog_update.php?id=<?php echo $row['id'] ?>&image=<?php echo $row['image'] ?>" class="btn">Update Blog</a>
                        <a href="blog_delete.php?id=<?php echo $row['id'] ?>&image=<?php echo $row['image'] ?>" class="btn">Delete Blog</a>
                        <div class="icons">
                            <a href="#"> <i class="fas fa-calendar"></i> <?php echo $row['date'] ?></a>
                            <a href="#"> <i class="fas fa-user"></i> by <?php echo $row['creator'] ?></a>
                        </div>
                    </div>
                </div>


            <?php
            }

            ?>

            

        </div>
    </section>

    <!-- blog section end -->



    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>