```php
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

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

body{
    background:#fff7f8;
    font-family:'Poppins', sans-serif;
}

.checkout-box{
    width:90%;
    max-width:900px;
    margin:40px auto;
    background:white;
    padding:40px;
    border-radius:30px;
    box-shadow:0px 4px 20px rgba(0,0,0,0.06);
}

.checkout-title{
    font-size:42px;
    font-weight:800;
    color:#d87093;
    margin-bottom:30px;
}

.form-control{
    height:55px;
    border-radius:14px;
    margin-bottom:20px;
}

textarea.form-control{
    height:120px;
}

.total-box{
    background:#fdf0f5;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
}

.total-box h3{
    color:#d87093;
    font-weight:800;
}

.btn-pay{
    background:#d87093;
    color:white;
    border:none;
    width:100%;
    padding:16px;
    border-radius:16px;
    font-size:18px;
    font-weight:700;
}

.btn-pay:hover{
    background:#c76084;
}

</style>

</head>

<body>

<div class="checkout-box">

<h1 class="checkout-title">

Checkout

</h1>

<?php

while($row = mysqli_fetch_assoc($result)){

$item_total = $row['price'] * $row['quantity'];

$total += $item_total;

}

?>

<div class="total-box">

<h3>

Total: R<?php echo $total; ?>

</h3>

</div>

<form action="place-order.php"
method="POST">

<input type="hidden"
name="total_price"
value="<?php echo $total; ?>">

<div class="row">

<div class="col-md-6">

<input type="text"
name="fullname"
class="form-control"
placeholder="Full Name"
required>

</div>

<div class="col-md-6">

<input type="email"
name="email"
class="form-control"
placeholder="Email Address"
required>

</div>

</div>

<textarea name="address"
class="form-control"
placeholder="Delivery Address"
required></textarea>

<div class="row">

<div class="col-md-6">

<input type="text"
name="city"
class="form-control"
placeholder="City"
required>

</div>

<div class="col-md-6">

<input type="text"
name="card_name"
class="form-control"
placeholder="Name On Card"
required>

</div>

</div>

<div class="row">

<div class="col-md-6">

<input type="text"
name="card_number"
class="form-control"
placeholder="Card Number"
required>

</div>

<div class="col-md-3">

<input type="text"
name="expiry"
class="form-control"
placeholder="MM/YY"
required>

</div>

<div class="col-md-3">

<input type="text"
name="cvv"
class="form-control"
placeholder="CVV"
required>

</div>

</div>

<button type="submit"
class="btn-pay">

Pay Now

</button>

</form>

</div>

</body>

</html>

