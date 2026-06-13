<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Order Successful

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<style>

body{
    background:#fff7f8;
    font-family:'Poppins',sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.success-box{
    width:700px;
    background:white;
    padding:70px;
    border-radius:35px;
    text-align:center;
    box-shadow:0px 4px 20px rgba(0,0,0,0.05);
}

.success-icon{
    font-size:100px;
    margin-bottom:25px;
}

.success-title{
    font-size:52px;
    font-weight:800;
    color:#5c3a47;
}

.success-text{
    color:#7c6270;
    margin-top:15px;
    margin-bottom:35px;
    font-size:18px;
}

.btn-home{
    background:#d87093;
    color:white;
    padding:16px 35px;
    border-radius:16px;
    text-decoration:none;
    font-weight:700;
    font-size:18px;
}

.btn-home:hover{
    background:#c76084;
    color:white;
}

</style>

</head>

<body>

<div class="success-box">

<div class="success-icon">

✅

</div>

<h1 class="success-title">

Payment Successful

</h1>

<p class="success-text">

Your order has been placed successfully.
Thank you for shopping with KasiXchange.

</p>

<a href="dashboard.php"
class="btn-home">

Continue Shopping

</a>

</div>

</body>

</html>