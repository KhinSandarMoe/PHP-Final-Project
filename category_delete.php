<?php

include("connection.php");
error_reporting(1);
$id = $_GET['id'];
$image = $_GET['image'];

if (file_exists('pj_img/' . $image)) {
    unlink("pj_img/" . $image);
}

$query = "DELETE FROM categories WHERE id=$id";
$connection->query($query);
header('location:shop.php');

?>