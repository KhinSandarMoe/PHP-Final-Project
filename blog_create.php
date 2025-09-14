<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Create</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <?php
    include('connection.php');
    error_reporting(1);
    $image = $_FILES['image']['name'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $creator = $_POST['creator'];
    $submit = $_POST['submit'];

    if (isset($submit)) {
        $query = "INSERT INTO blog(image,title,description,date,creator) VALUES ('$image','$title','$description','$date','$creator')";
        move_uploaded_file($_FILES['image']['tmp_name'],'pj_img/'.$image);
        $connection->query($query);
        header('location:blog.php');
    }
    ?>



    <!-- blog form start  -->

    <div class="register-form">
        <form method="POST"enctype="multipart/form-data">
            <h3>Blog Create Form</h3>
            <input type="file" name="image" class="box" id="image" required>
            <input type="text" name="title" placeholder="Enter your title" class="box" required>
            <textarea class="form-control" name="description" id="description" row="10"></textarea>
            <input type="date" name="date" placeholder="Enter date" class="box" required>
            <input type="text" name="creator" placeholder="Enter creator" class="box" required>
            <input type="submit" name="submit" value="Create Now" class="btn">
        </form>
    </div>

    <!-- blog form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>