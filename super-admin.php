<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

    exit();

}

if($_SESSION['role'] != 'super_admin'){

    echo "Access Denied";

    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Super Admin Dashboard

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

<!-- SIDEBAR -->

<div class="sidebar">

<div class="logo">

KasiXchange

</div>

<a href="super-admin.php">

 Dashboard

</a>

<a href="manage-users.php">

 Manage Users

</a>

<a href="admin-dashboard.php">

 Manage Products

</a>

<a href="logout.php">

 Logout

</a>

</div>

<!-- MAIN -->

<div class="main">

<h1 class="page-title">

Super Admin Panel

</h1>

<p class="page-subtitle">

Manage the entire KasiXchange platform.

</p>

<div class="row">

<div class="col-md-6 mb-4">

<div class="card-box">

<h3 class="card-title">

User Management

</h3>

<p class="card-text">

Manage all platform users,
roles,
and permissions.

</p>

<a href="manage-users.php"
class="btn-card">

Open User Management

</a>

</div>

</div>

<div class="col-md-6 mb-4">

<div class="card-box">

<h3 class="card-title">

Product Management

</h3>

<p class="card-text">

Manage all marketplace listings
and products.

</p>

<a href="admin-dashboard.php"
class="btn-card">

Open Product Management

</a>

</div>

</div>

</div>

</div>

</body>

</html>