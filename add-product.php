<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

}

if(isset($_POST['add_product'])){

    $title = $_POST['title'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $category = $_POST['category'];

    $seller_name = $_SESSION['user_name'];

    $rating = "5.0";

    $image = $_FILES['image']['name'];

    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name, "uploads/$image");

    $insert = "INSERT INTO products(title,description,price,image,category,seller_name,rating)
               VALUES('$title','$description','$price','$image','$category','$seller_name','$rating')";

    mysqli_query($conn, $insert);

    header("Location: add-product.php?success=1");
    exit();

    $success = "Product Added Successfully";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Add Product | KasiXchange</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="dashboard.php">

KasiXchange

</a>

<div>

<a href="dashboard.php"
class="btn btn-nav">

Dashboard

</a>

</div>

</div>

</nav>

<div class="hero">

<h1>
Sell Your Product
</h1>

<p>
Upload your product and start selling in your community.
</p>

</div>

<div class="container mb-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="form-box">

<h2 class="section-title text-center">
Add New Product
</h2>

<?php

if(isset($success)){

?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php
}

?>

<?php

if(isset($_GET['success'])){

?>

<div class="alert alert-custom">

✅ Product added successfully.

</div>

<?php
}
?>

<form method="POST"
enctype="multipart/form-data">

<div class="mb-4">

<label class="fw-bold mb-2">
Product Title
</label>

<input type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Description
</label>

<textarea name="description"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Price
</label>

<input type="number"
name="price"
class="form-control"
required>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Category
</label>

<select name="category"
class="form-control"
required>

<option value="">
Choose Category
</option>

<option>
Electronics
</option>

<option>
Fashion
</option>

<option>
Beauty
</option>

<option>
Home
</option>

<option>
Books
</option>

<option>
Other
</option>

</select>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Upload Product Image
</label>

<input type="file"
name="image"
class="form-control"
required>

</div>

<button type="submit"
name="add_product"
class="btn btn-main w-100">

Upload Product

</button>

</form>

</div>

</div>

</div>

</div>

<div class="footer">

KasiXchange © 2026 | Community Marketplace Platform

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>