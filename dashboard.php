<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}

$product_query = "SELECT * FROM products ORDER BY id DESC";

$product_result = mysqli_query($conn, $product_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
KasiXchange Hub
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid px-5">

<a class="navbar-brand"
href="dashboard.php">

KasiXchange

</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="navbarNav">

<ul class="navbar-nav ms-auto align-items-center">

<li class="nav-item">

<a class="nav-link"
href="index.php">

Marketplace

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="my-products.php">

My Listings

</a>

</li>

<li class="nav-item">

<a class="nav-link btn-nav ms-2"
href="logout.php">

<?php

if(
$user['role'] == 'admin' ||
$user['role'] == 'super_admin' ||
$user['role'] == 'product_admin' ||
$user['role'] == 'user_admin' ||
$user['role'] == 'review_admin'
){

?>

<a href="admin-dashboard.php"
class="btn btn-dark w-100 mb-3">

Admin Dashboard

</a>

<?php } ?>

Logout

</a>

</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<div class="hero">

<h1>

KasiXchange Hub

</h1>

<p>

Manage your marketplace activity in one place.

</p>

</div>

<!-- MAIN -->

<div class="main-wrapper">

<div class="row">

<!-- SIDEBAR -->

<div class="col-lg-3 mb-4">

<div class="sidebar">

<div class="sidebar-title">

Dashboard

</div>

<a href="dashboard.php">

 Dashboard Home

</a>

<a href="add-product.php">

 Add Product

</a>

<a href="my-products.php">

 My Products

 <a href="wishlist.php">

♡ Wishlist

</a>

<a href="index.php">

 Marketplace

</a>

<a href="admin-dashboard.php">

 Admin Panel

</a>

<a href="logout.php">

 Logout

</a>

</div>

</div>

<!-- MAIN CONTENT -->

<div class="col-lg-9">

<?php

if(isset($_SESSION['login_success'])){

?>

<div class="alert alert-custom">

✅ Welcome back,
<?php echo $_SESSION['user_name']; ?>

</div>

<?php

unset($_SESSION['login_success']);

}
?>

<div class="welcome-box">

<h2>

Welcome,
<?php echo $_SESSION['user_name']; ?>

</h2>

<p>

Track your listings, manage products,
and explore the latest marketplace activity.

</p>

</div>

<h2 class="section-title">

Latest Products

</h2>

<div class="row">

<?php

while($row = mysqli_fetch_assoc($product_result)){

?>

<div class="col-md-6 col-xl-4 mb-4">

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="card-body">

<div class="card-title">

<?php echo $row['title']; ?>

</div>

<div class="price">

R<?php echo $row['price']; ?>

</div>

<div class="description">

<?php echo $row['description']; ?>

</div>

<div class="info">

Category:
<?php echo $row['category']; ?>

</div>

<div class="info">

Seller:
<?php echo $row['seller_name']; ?>

</div>

<div class="rating">

⭐ <?php echo $row['rating']; ?> Trusted Seller

</div>

<a href="product-details.php?id=<?php echo $row['id']; ?>">

<button class="btn-view">

View Product

</button>

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

KasiXchange Hub © 2026

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>