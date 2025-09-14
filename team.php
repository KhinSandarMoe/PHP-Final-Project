<?php
include('connection.php');
error_reporting(1);
$query = "SELECT * FROM team";
$result = $connection->query($query);
?>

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
        <p><a href="index.php">home</a> / <span>team</span></p>
    </section>

    <!-- heading section end -->

    <!-- team section start -->

    <section class="team">

        <h1 class="title"> <span>our team</span> <a href="team_create.php" class="btn title-btn">Add new team</a> </h1>

        <div class="box-container">
             <?php
            while ($team = mysqli_fetch_array($result)) { ?>


                <div class="box">
                    <div class="share">
                        <a href="team_update.php?id=<?php echo $team['id']; ?>"><i class="fa-solid fa-pencil"></i></a>
                        <a href="team_delete.php?id=<?php echo $team['id']; ?>&image=<?php echo $team['image'] ?>" class="fa-solid fa-trash"></a>
                        <a href="#" class="ri-eye-line"></a>

                    </div>
                    <div class="image">
                        <img src="image/<?php echo $team['image']; ?>" alt="">
                    </div>
                    <div class="user">
                        <h3><?php echo $team['name']; ?></h3>
                        <span><?php echo $team['position']; ?></span>
                    </div>
                </div>
            <?php

            }
            ?>

            
            </div>

            
    </section>

    <!-- team section end -->







    <?php include('footer.php'); ?>

    <?php include('js.php'); ?>

</body>

</html>