<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

}

$seller_name = $_SESSION['user_name'];

$query = "SELECT * FROM products
          WHERE seller_name='$seller_name'
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Products</title>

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

<div>

<a href="add-product.php"
class="btn btn-nav">

Add Product

</a>

</div>

</div>

</nav>

<div class="hero">

<h1>
My Listings
</h1>

<p>
Manage all the products you uploaded.
</p>

</div>

<div class="container mb-5">

<div class="row">

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<div class="col-lg-4 mb-4">

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>"
class="card-img-top">

<div class="card-body">

<h3 class="card-title">
<?php echo $row['title']; ?>
</h3>

<p class="price">
R<?php echo $row['price']; ?>
</p>

<p class="description">
<?php echo $row['description']; ?>
</p>

<a href="edit-product.php?id=<?php echo $row['id']; ?>"
class="btn btn-main w-100 mb-2">

Edit Product

</a>

<a href="delete-product.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger-custom w-100">

Delete Product

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

<div class="footer">

KasiXchange © 2026 | Community Marketplace Platform

</div>

</body>

</html>