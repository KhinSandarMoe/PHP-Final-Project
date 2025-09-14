<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product</title>

    <?php include('css.php'); ?>
</head>

<body>

    <?php include('header.php'); ?>
    <?php include('navbar.php'); ?>

    <?php
    include('connection.php');
    error_reporting(1);
     $id = $_GET['id'];
    $sql = "SELECT * FROM products WHERE id=$id";
    $result = $connection->query($sql);
    $product = mysqli_fetch_array($result);

   
    if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = $_POST['description'];
    $old_image = $select_data['image'];
    $new_image = $_FILES['image']['name'];

        if($new_image){
            $image = $new_image;
            if(file_exists('pj_img/'.$old_image)){
                unlink('pj_img/'.$old_image);
            }
            move_uploaded_file($_FILES['image']['tmp_name'],'pj_img/'.$image);
         }else{
            $image = $old_image;
         }

        $query = "update prodcuts SET name='$name',price='$price',image='$image',quantity='$quantity',description='$description')WHERE id=$id";
        $connection->query($query);
        header('location:shop.php');
    }

    ?>

    <!-- product update form start  -->

    <div class="update-form">
        <a href="index.php" class="ri-pencil-line">Go Back</a>
        <form method="POST" enctype="multipart/form-data">
            <h3>Product update Form</h3>
            
            <input type="text" placeholder="Enter your product name" name="name" value="<?php echo $product['name']; ?>"class="box" >
            <input type="number" placeholder="Enter your price" name="price"value="<?php echo $product['price']; ?>" class="box" >
            <input type="number" placeholder="Enter your quantity" name="quantity" value="<?php echo $product['quantity']; ?>" class="box">
            <input type="file" name="image"value="<?php echo $product['image']; ?>" class="box" id="image" >
            <textarea class="box" name="description" placeholder="message" id=""><?php echo $product['description'] ?></textarea>
            <input type="submit" name="submit"value="Update Now" class="btn">
             
        </form>
    </div>

    <!-- product form end  -->

    <?php include('footer.php'); ?>
    <?php include('js.php'); ?>

</body>

</html>