```php id="y6v4mq"
<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$sql = "

SELECT cart.*, products.title,
products.price,
products.image

FROM cart

JOIN products

ON cart.product_id = products.id

WHERE cart.user_id='$user_id'

";

$result = mysqli_query($conn, $sql);

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#fff7f8;
    font-family:Poppins;
}

.cart-box{
    width:90%;
    margin:40px auto;
    background:white;
    padding:40px;
    border-radius:30px;
}

.cart-title{
    color:#d87093;
    font-weight:800;
    margin-bottom:30px;
}

.table img{
    width:80px;
    border-radius:12px;
}

.btn-checkout{
    background:#d87093;
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:14px;
    text-decoration:none;
    font-weight:700;
}

.btn-checkout:hover{
    background:#c76084;
    color:white;
}

.total{
    font-size:28px;
    font-weight:800;
    color:#d87093;
}

</style>

</head>

<body>

<div class="cart-box">

<h1 class="cart-title">

My Cart

</h1>

<table class="table">

<tr>

<th>Image</th>
<th>Product</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result)){

$item_total = $row['price'] * $row['quantity'];

$total += $item_total;

?>

<tr>

<td>

<img src="uploads/<?php echo $row['image']; ?>">

</td>

<td>

<?php echo $row['title']; ?>

</td>

<td>

R<?php echo $row['price']; ?>

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

R<?php echo $item_total; ?>

</td>

</tr>

<?php
}
?>

</table>

<div class="total">

Total: R<?php echo $total; ?>

</div>

<br>

<a href="checkout.php"
class="btn-checkout">

Proceed To Checkout

</a>

</div>

</body>

</html>
```
