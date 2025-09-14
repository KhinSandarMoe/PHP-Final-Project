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
    include('connection.php');
    error_reporting(1);
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    $submit = $_POST['submit'];

    if (isset($submit)) {
        $query = "INSERT INTO products(name,price,image,quantity,description) VALUES ('$name','$price','$image','$quantity','$description')";
        move_uploaded_file($_FILES['image']['tmp_name'],'pj_img/'.$image);
        $connection->query($query);
        header('location:shop.php');
    }
    ?>

    <!-- product form start  -->

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Product Create Form</h3>

            <input type="text" placeholder="Enter your product name" name="name" class="box" required>
            <input type="number" placeholder="Enter your price" name="price" class="box" required>
            <input type="number" placeholder="Enter your quantity" name="quantity" class="box" required>
            <input type="file" name="image" class="box" id="image" required>
            <textarea class="form-control" name="description" id="description" row="10"></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- product form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>