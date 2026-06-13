<?php

session_start();

include 'db.php';

$product_count = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM products")
);

$user_count = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM users")
);

$order_count = mysqli_num_rows(
mysqli_query($conn, "SELECT * FROM orders")
);

$revenue_query = mysqli_query(
$conn,
"SELECT SUM(total_price) AS revenue FROM orders"
);

$revenue_data = mysqli_fetch_assoc($revenue_query);

$revenue = $revenue_data['revenue'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Analytics Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="#">

KasiXchange Analytics

</a>

</div>

</nav>

<div class="hero">

<h1>
Business Analytics
</h1>

<p>
Track marketplace growth and performance.
</p>

</div>

<div class="container mb-5">

<div class="row">

<div class="col-md-3">

<div class="metric-card">

<h2>

<?php echo $product_count; ?>

</h2>

<p>
Total Products
</p>

</div>

</div>

<div class="col-md-3">

<div class="metric-card">

<h2>

<?php echo $user_count; ?>

</h2>

<p>
Registered Users
</p>

</div>

</div>

<div class="col-md-3">

<div class="metric-card">

<h2>

<?php echo $order_count; ?>

</h2>

<p>
Total Orders
</p>

</div>

</div>

<div class="col-md-3">

<div class="metric-card">

<h2>

R<?php echo $revenue; ?>

</h2>

<p>
Total Revenue
</p>

</div>

</div>

</div>

<div class="analytics-box">

<h2 class="section-title">

Platform Insights

</h2>

<table class="table table-hover">

<thead>

<tr>

<th>Metric</th>
<th>Status</th>
<th>Trend</th>

</tr>

</thead>

<tbody>

<tr>

<td>Monthly Sales</td>

<td>Growing</td>

<td style="color:green;">
↑ 18%
</td>

</tr>

<tr>

<td>User Registrations</td>

<td>Stable</td>

<td style="color:green;">
↑ 11%
</td>

</tr>

<tr>

<td>Customer Engagement</td>

<td>High</td>

<td style="color:green;">
↑ 22%
</td>

</tr>

<tr>

<td>Product Listings</td>

<td>Increasing</td>

<td style="color:green;">
↑ 9%
</td>

</tr>

</tbody>

</table>

</div>

<div class="analytics-box">

<h2 class="section-title">

Admin Performance Overview

</h2>

<div class="row">

<div class="col-md-4">

<div class="metric-card">

<h2>
98%
</h2>

<p>
Order Success Rate
</p>

</div>

</div>

<div class="col-md-4">

<div class="metric-card">

<h2>
4.8★
</h2>

<p>
Average Seller Rating
</p>

</div>

</div>

<div class="col-md-4">

<div class="metric-card">

<h2>
24/7
</h2>

<p>
Platform Availability
</p>

</div>

</div>

</div>

</div>

</div>

<div class="footer">

KasiXchange © 2026 | Analytics Dashboard

</div>

</body>

</html>