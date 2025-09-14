<?php
include("connection.php");
error_reporting(1);
$id = $_GET['id'];
$sql = "SELECT * FROM teams WHERE id=$id";
$result = $connection->query($sql);
$team = mysqli_fetch_array($result);
$old_img = $team['image'];

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $new_img = $_FILES['image']['name'];
    $positon = $_POST['position'];

    if ($new_img) {
        $image = $new_img;

        if (file_exists('pj_img/'. $old_img)) {
            unlink('pj_img/'. $old_img);
        }

        move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/'. $image);
    } else {
        $image = $old_img;
    }

    $query = "UPDATE teams SET name='$name',image='$image',position='$positon' WHERE id=$id";
    $connection->query($query);
    header('location:team.php');
    exit();
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>



    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Promotion From</h3>

            <input type="text" placeholder="Enter the name of team Member" value="<?php echo $team['name']; ?>" name="name" class="box" required>

            <input type="file" name="image" class="box">
            <input type="text" value="<?php echo $team['position'] ?>" class="box" placeholder="Position" disabled>
            <select name="position">
                <option value="" disabled>Selete Position</option>
                <option value="web dev">Web Developer</option>
                <option value="Software Dev">Software Developer</option>
                <option value="IT support">IT support</option>
                <option value="Pro Dev">Senior Developer</option>
            </select>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>