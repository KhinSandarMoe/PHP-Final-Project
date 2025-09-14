<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

     <?php
    include("connection.php");
    error_reporting(1);

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $image = $_FILES['image']['name'];


        $query = "INSERT INTO categories(name,image)VALUE('$name','$image')";
        move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
        $connection->query($query);
        header('location:shop.php');
    }

    ?>

    <!-- category form start  -->


    <div class="register-form">
        <form method="POST"enctype="multipart/form-data">
            <h3>Category Create Form</h3>

            <input type="text" name="name" placeholder="Enter category name" class="box" required>
            <input type="file" name="image" class="box" id="image" required>
            <input type="submit" name="submit"value="Create Now" class="btn">
        </form>
    </div>

    <!-- category form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>