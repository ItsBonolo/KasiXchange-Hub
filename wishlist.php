<?php

session_start();

include 'db.php';

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM wishlist
INNER JOIN products
ON wishlist.product_id = products.id
WHERE wishlist.user_id='$user_id'";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Wishlist</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="hero">

<h1>
My Wishlist
</h1>

<p>
Saved products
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