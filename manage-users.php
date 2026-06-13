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

$sql = "SELECT * FROM users ORDER BY id DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Manage Users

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

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">

<div class="container-fluid px-5">

<a class="navbar-brand"
href="super-admin.php">

KasiXchange

</a>

</div>

</nav>

<!-- CONTENT -->

<div class="container container-box">

<h1 class="page-title">

User Management

</h1>

<p class="page-subtitle">

Manage platform users and administrator roles.

</p>

<div class="table-box">

<table class="table table-hover">

<thead>

<tr>

<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php echo $row['id']; ?>

</td>

<td>

<?php echo $row['fullname']; ?>

</td>

<td>

<?php echo $row['email']; ?>

</td>

<td>

<?php

if($row['role'] == 'super_admin'){

    echo "<span class='role-badge super'>Super Admin</span>";

}elseif(
$row['role'] == 'product_admin'
||
$row['role'] == 'user_admin'
||
$row['role'] == 'review_admin'
){

    echo "<span class='role-badge admin'>Admin</span>";

}else{

    echo "<span class='role-badge user'>User</span>";

}

?>

</td>

<td>

<a href="change-role.php?id=<?php echo $row['id']; ?>"
class="btn btn-role btn-sm">

Change Role

</a>

<a href="delete-user.php?id=<?php echo $row['id']; ?>"
class="btn btn-delete btn-sm">

Delete

</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</body>

</html>