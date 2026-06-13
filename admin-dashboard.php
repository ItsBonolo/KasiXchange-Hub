<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

$user_id = $_SESSION['user_id'];

$check_admin = "SELECT * FROM users
                WHERE id='$user_id'
                AND (
                    role='admin'
                    OR role='super_admin'
                    OR role='product_admin'
                )";

$admin_result = mysqli_query($conn, $check_admin);

if(mysqli_num_rows($admin_result) == 0){

    echo "Access Denied";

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

<title>Admin Dashboard</title>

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
href="admin-dashboard.php">

KasiXchange

</a>

<div>

<a href="logout.php"
class="btn btn-nav">

Logout

</a>

</div>

</div>

</nav>

<div class="hero">

<h1>
Admin Dashboard
</h1>

<p>
Manage products and marketplace activity.
</p>

</div>

<div class="container mb-5">

<div class="table-box">

<h2 class="section-title">
All Products
</h2>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Price</th>
<th>Seller</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

while($row = mysqli_fetch_assoc($product_result)){

?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>

<img src="uploads/<?php echo $row['image']; ?>"
width="90"
style="border-radius:15px;">

</td>

<td>
<?php echo $row['title']; ?>
</td>

<td>
R<?php echo $row['price']; ?>
</td>

<td>
<?php echo $row['seller_name']; ?>
</td>

<td>

<a href="edit-product.php?id=<?php echo $row['id']; ?>"
class="btn btn-main btn-sm">

Edit

</a>

<a href="delete-product.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger-custom btn-sm">

Delete

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>

<div class="footer">

KasiXchange © 2026 | Community Marketplace Platform

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>