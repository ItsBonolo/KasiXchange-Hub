<?php

include 'db.php';

$seller = $_GET['seller'];

$query = "SELECT * FROM products
WHERE seller_name='$seller'";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Seller Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="hero">

<h1>

<?php echo $seller; ?>

</h1>

<p>
Trusted KasiXchange Seller
</p>

</div>

<div class="container mb-5">

<div class="row">

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<div class="col-md-4 mb-4">

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>"
class="card-img-top">

<div class="card-body">

<h5 class="card-title">

<?php echo $row['title']; ?>

</h5>

<p class="price">

R<?php echo $row['price']; ?>

</p>

<a href="product-details.php?id=<?php echo $row['id']; ?>"
class="btn btn-main w-100">

View Product

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

</body>

</html>