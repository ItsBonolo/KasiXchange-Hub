<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Review Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="#">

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

<!-- HERO -->

<div class="hero">

<h1>
Review Administration
</h1>

<p>
Manage ratings, reports, reviews and seller trust.
</p>

</div>

<!-- MAIN CONTENT -->

<div class="container mb-5">

<div class="table-box">

<h2 class="section-title">

Seller Review Management

</h2>

<div class="alert alert-info p-4"
style="border-radius:20px;">

<h4 class="mb-3">

Review Admin Features

</h4>

<p>
✔ Moderate product reviews
</p>

<p>
✔ Remove fake reviews
</p>

<p>
✔ Monitor seller ratings
</p>

<p>
✔ Handle customer reports
</p>

<p>
✔ Improve platform trust
</p>

</div>

<div class="mt-4">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Seller</th>
<th>Rating</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<tr>

<td>1</td>
<td>Tshego Molete</td>
<td>⭐ 5.0</td>
<td>

<span class="badge bg-success">

Trusted

</span>

</td>

</tr>

<tr>

<td>2</td>
<td>Demo Seller</td>
<td>⭐ 4.7</td>
<td>

<span class="badge bg-warning text-dark">

Under Review

</span>

</td>

</tr>

</tbody>

</table>

</div>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

KasiXchange © 2026 | Community Marketplace Platform

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>