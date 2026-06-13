<?php

include 'db.php';

if(!isset($_GET['id'])){

    header("Location: index.php");

}

$id = $_GET['id'];

$query = "SELECT * FROM products WHERE id='$id'";

$result = mysqli_query($conn, $query);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Product Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="index.php">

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
Product Details
</h1>

<p>
View full information about this product.
</p>

</div>

<div class="container mb-5">

<div class="row align-items-center">

<div class="col-lg-6 mb-4">

<img src="uploads/<?php echo $row['image']; ?>"
class="img-fluid"
style="border-radius:30px;
width:100%;
height:550px;
object-fit:cover;
box-shadow:0px 4px 20px rgba(0,0,0,0.08);">

</div>

<div class="col-lg-6">

<div class="form-box">

<h1 class="card-title mb-3">

<?php echo $row['title']; ?>

</h1>

<p class="price mb-4">

R<?php echo $row['price']; ?>

</p>

<p class="description">

<?php echo $row['description']; ?>

</p>

<hr>

<p class="info">

<strong>Category:</strong>
<?php echo $row['category']; ?>

</p>

<p class="info">

<strong>Seller:</strong>
<?php echo $row['seller_name']; ?>

</p>

<p class="rating">

⭐ <?php echo $row['rating']; ?> Trusted Seller

</p>

<div class="mt-4">

<a href="add-to-cart.php?id=<?php echo $row['id']; ?>"
class="btn btn-main w-100 mb-3">

Add To Cart

</a>

<button class="btn btn-danger-custom w-100">

Buy Now

</button>

</div>

</div>

</div>

</div>

</div>

<div class="footer">

KasiXchange © 2026 | Community Marketplace Platform

</div>

</body>

</html>