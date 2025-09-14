<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <?php
    include('connection.php');
    error_reporting(1);
    $name = $_POST['name'];
    $image = $_FILES['image']['name'];
    $description = $_POST['description'];
    $submit = $_POST['submit'];

    if (isset($submit)) {
        $query = "INSERT INTO service(name,image,description) VALUES ('$name','$image','$description')";
        move_uploaded_file($_FILES['image']['tmp_name'],'pj_img/'.$image);
        $connection->query($query);
        header('location:about.php');
    }
    ?>

    <!-- service form start  -->

    <div class="register-form">
        <form method="POST"enctype="multipart/form-data">
            <h3>Service Create Form</h3>
            <input type="text" placeholder="Enter your service name" name="name" class="box" required>
            <input type="file" name="image" class="box" id="image" required>
            <textarea class="form-control" name="description" id="description" row="10"></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- service form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>