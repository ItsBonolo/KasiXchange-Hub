<?php

session_start();

include 'db.php';

if($_SESSION['role'] != 'product_admin'){

    echo "Access Denied";

    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>

Product Admin

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#fff7f8;
    font-family:Poppins;
    padding:60px;
}

.card{
    border:none;
    border-radius:25px;
    padding:40px;
    box-shadow:0px 4px 20px rgba(0,0,0,0.05);
}

</style>

</head>

<body>

<div class="card">

<h1>

Product Admin Dashboard

</h1>

<p>

Manage all products and listings.

</p>

<a href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</body>

</html>