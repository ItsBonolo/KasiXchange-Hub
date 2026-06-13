<?php

session_start();

include 'db.php';

if($_SESSION['role'] != 'super_admin'){

    echo "Access Denied";

    exit();

}

$id = $_GET['id'];

if(isset($_POST['update_role'])){

    $role = $_POST['role'];

    $update = "UPDATE users
               SET role='$role'
               WHERE id='$id'";

    mysqli_query($conn,$update);

    header("Location: manage-users.php");

}

$get = "SELECT * FROM users WHERE id='$id'";

$result = mysqli_query($conn,$get);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<title>

Change Role

</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{
    background:#fff7f8;
    font-family:Poppins;
}

.box{
    width:500px;
    background:white;
    padding:50px;
    margin:100px auto;
    border-radius:30px;
    box-shadow:0px 4px 20px rgba(0,0,0,0.05);
}

.btn-save{
    background:#d87093;
    color:white;
    border:none;
    width:100%;
    padding:14px;
    border-radius:14px;
    font-weight:700;
}

</style>

</head>

<body>

<div class="box">

<h2 class="mb-4">

Change User Role

</h2>

<form method="POST">

<label class="mb-2">

Select Role

</label>

<select name="role"
class="form-control mb-4">

<option value="user">

User

</option>

<option value="product_admin">

Product Admin

</option>

<option value="user_admin">

User Admin

</option>

<option value="review_admin">

Review Admin

</option>

<option value="super_admin">

Super Admin

</option>

</select>

<button type="submit"
name="update_role"
class="btn btn-save">

Save Changes

</button>

</form>

</div>

</body>

</html>