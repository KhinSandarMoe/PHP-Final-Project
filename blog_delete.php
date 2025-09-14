<?php
 include('connection.php');

 $id=$_GET['id'];
 $image=$_GET['image'];

 if(file_exists('pj_img/'.$image)){
        unlink('pj_img'.$image);
    }

$query = "DELETE FROM blog WHERE id=$id";
$connection ->query($query);
header('location: blog.php');

?>
