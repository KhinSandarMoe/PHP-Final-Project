<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Create</title>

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
    $position = $_POST['position'];
    $submit = $_POST['submit'];

    if (isset($submit)) {
        $query = "INSERT INTO team(name,image,position) VALUES ('$name','$image','$position')";
        move_uploaded_file($_FILES['image']['tmp_name'],'image/'.$image);
        $connection->query($query);
        header('location:team.php');
    }
    ?>

    <!-- team form start  -->

    <div class="register-form">
        <form method="POST"enctype="multipart/form-data">
            <h3>Team Create Form</h3>
            <input type="text" placeholder="Enter name" name="name" class="box" required>
            <input type="file" name="image" class="box" id="image" required>
            <textarea class="form-control" name="position" id="position" row="10"></textarea>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- team form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>