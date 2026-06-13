```php
<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$fullname = $_POST['fullname'];

$email = $_POST['email'];

$address = $_POST['address'];

$city = $_POST['city'];

$card_name = $_POST['card_name'];

$card_number = $_POST['card_number'];

$expiry = $_POST['expiry'];

$cvv = $_POST['cvv'];

$total_price = $_POST['total_price'];

$sql = "INSERT INTO orders(

user_id,
fullname,
email,
address,
city,
card_name,
card_number,
expiry,
cvv,
total_price

)

VALUES(

'$user_id',
'$fullname',
'$email',
'$address',
'$city',
'$card_name',
'$card_number',
'$expiry',
'$cvv',
'$total_price'

)";

mysqli_query($conn, $sql);

$clear = "DELETE FROM cart WHERE user_id='$user_id'";

mysqli_query($conn, $clear);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Order Successful</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#fff7f8;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    font-family:Poppins;
}

.success-box{
    background:white;
    width:500px;
    padding:50px;
    border-radius:30px;
    text-align:center;
    box-shadow:0px 4px 20px rgba(0,0,0,0.06);
}

.success-box h1{
    color:#d87093;
    font-weight:800;
    margin-bottom:20px;
}

.success-box p{
    margin-bottom:20px;
}

.total{
    color:#d87093;
    font-size:28px;
    font-weight:800;
    margin-bottom:30px;
}

.btn-home{
    background:#d87093;
    color:white;
    text-decoration:none;
    padding:14px 30px;
    border-radius:14px;
    font-weight:700;
}

.btn-home:hover{
    background:#c76084;
    color:white;
}

</style>

</head>

<body>

<div class="success-box">

<h1>

Order Successful 🎉

</h1>

<p>

Thank you for shopping with KasiXchange Hub.

</p>

<div class="total">

Total Paid: R<?php echo $total_price; ?>

</div>

<a href="dashboard.php"
class="btn-home">

Return To Dashboard

</a>

</div>

</body>

</html>
```
