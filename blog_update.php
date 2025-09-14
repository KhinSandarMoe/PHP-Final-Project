<?php include('connection.php');
error_reporting(1);

$id = $_GET['id'];
$image_url = $_GET['image'];
$query = "SELECT * FROM blog WHERE id=$id";
$result = $connection->query($query);
$blog = mysqli_fetch_array($result);


if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $new_image = $_FILES['image']['name'];
    $old_image = $image_url;
    if ($new_image) {
        $image = $new_image;
        if (file_exists('pj_img/' . $old_image)) {
            unlink('pj_img/' . $old_image);
        }
        move_uploaded_file($_FILES['image']['tmp_name'], 'pj_img/' . $image);
    } else {
        $image = $old_image;
    }

    $sql = "UPDATE Blogs SET title='$title',image='$image',date='$date',description='$description' WHERE id=$id";
    $result = $connection->query($sql);
    header('location:blog.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">