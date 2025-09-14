<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Update</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>
    <?php
include('connection.php');
error_reporting(1);
$id = $_GET['id'];

$sql = "SELECT * FROM service WHERE id=$id";
$result = $connection->query($sql);
$service = mysqli_fetch_array($result);
$old_img = $service['image'];



if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $new_img = $_FILES['image']['name'];
    $description = $_POST['description'];

    if ($new_img) {
        $image = $new_img;
        if (file_exists('pj_img/' . $old_img)) {
            unlink('pj_img/' . $old_img);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
    } else {
        $image = $old_img;
    }


    $query = "UPDATE services SET name='$name',image='$image',description='$description' WHERE id=$id";
    $result = $connection->query($query);


    header('location: about.php');
    exit();
}


?>

    <!-- register form start  -->



    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Service Update Form</h3>
            <input type="text" placeholder="Enter your product name" name="name" value="<?php echo $service['name']; ?>" class="box" required>
            <input type="file" class="box" name="image" value="<?php echo $service['image']; ?>">
            <textarea class="box" name="description" placeholder="message" id=""><?php echo $service['description'] ?></textarea>
            <input type="submit" name="submit" value="update Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>