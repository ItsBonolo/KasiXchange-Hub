<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

}

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_product'])){

    $title = $_POST['title'];

    $description = $_POST['description'];

    $price = $_POST['price'];

    $category = $_POST['category'];

    $update = "UPDATE products
               SET
               title='$title',
               description='$description',
               price='$price',
               category='$category'
               WHERE id='$id'";

    mysqli_query($conn, $update);

    header("Location: my-products.php");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Product</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="dashboard.php">

KasiXchange

</a>

</div>

</nav>

<div class="hero">

<h1>
Edit Product
</h1>

<p>
Update your product information.
</p>

</div>

<div class="container mb-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="form-box">

<h2 class="section-title text-center">

Edit Listing

</h2>

<form method="POST">

<div class="mb-4">

<label class="fw-bold mb-2">
Product Title
</label>

<input type="text"
name="title"
class="form-control"
value="<?php echo $row['title']; ?>"
required>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Description
</label>

<textarea name="description"
class="form-control"
rows="5"
required><?php echo $row['description']; ?></textarea>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Price
</label>

<input type="number"
name="price"
class="form-control"
value="<?php echo $row['price']; ?>"
required>

</div>

<div class="mb-4">

<label class="fw-bold mb-2">
Category
</label>

<input type="text"
name="category"
class="form-control"
value="<?php echo $row['category']; ?>"
required>

</div>

<button type="submit"
name="update_product"
class="btn btn-main w-100">

Update Product

</button>

</form>

</div>

</div>

</div>

</div>

<div class="footer">

KasiXchange © 2026 | Community Marketplace Platform

</div>

</body>

</html>