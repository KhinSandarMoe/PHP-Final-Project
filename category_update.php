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

    <?php include('connection.php');
    error_reporting(E_ALL);

    $id = $_GET['id'];
    $query = "SELECT * FROM categories WHERE id=$id";
    $result = $connection->query($query);
    $category = mysqli_fetch_array($result);
    $old_image = $category['image'];

    if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $new_image = $_FILES['image']['name'];
        if ($new_image) {
            $image = $new_image;
            if (file_exists('pj_img/'. $old_image)) {
                unlink('pj_img/'. $old_image);
            }
            move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/'. $image);
        } else {
            $image = $old_image;
        }

        $sql = "UPDATE categories SET name='$name',image='$image' WHERE id=$id";
        $result = $connection->query($sql);
        header('location:shop.php');
    }
    ?>

    <div class="register-form">
        <form method="POST" enctype="multipart/form-data">
            <h3>Categories Update Form</h3>
            <input type="text" placeholder="Enter your product name" name="name" value="<?php echo $category['name']; ?>" class="box">
            <input type="file" class="box" name="image" value="<?php echo $category['image']; ?>">
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- register form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>
    
</body>

</html>