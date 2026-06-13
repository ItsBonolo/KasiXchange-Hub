<?php

session_start();

include 'db.php';

if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];

    $email = $_POST['email'];

    $password = $_POST['password'];

    $confirm_password = $_POST['confirm_password'];

    $role = "user";

    if($password != $confirm_password){

        $error = "Passwords do not match";

    }else{

        $check_email = "SELECT * FROM users
                        WHERE email='$email'";

        $check_result = mysqli_query($conn, $check_email);

        if(mysqli_num_rows($check_result) > 0){

            $error = "Email already exists";

        }else{

            $insert = "INSERT INTO users(fullname,email,password,role)
                       VALUES('$fullname','$email','$password','$role')";

            mysqli_query($conn, $insert);

            $success = "Registration Successful! You can now login.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Register | KasiXchange</title>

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
href="index.php">

KasiXchange

</a>

<div>

<a href="login.php"
class="btn btn-nav">

Login

</a>

</div>

</div>

</nav>

<!-- HERO -->

<div class="hero">

<h1>
Join KasiXchange
</h1>

<p>
Create your account and start buying or selling today.
</p>

</div>

<!-- REGISTER SECTION -->

<div class="container mb-5">

<div class="row justify-content-center">

<div class="col-lg-6 col-md-8">

<div class="form-box">

<h2 class="section-title text-center">
Create Account
</h2>

<?php

if(isset($error)){

?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php
}

?>

<?php

if(isset($success)){

?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php
}

?>

<form method="POST">

<div class="mb-4">

<label class="mb-2 fw-bold">
Full Name
</label>

<input type="text"
name="fullname"
class="form-control"
placeholder="Enter your full name"
required>

</div>

<div class="mb-4">

<label class="mb-2 fw-bold">
Email Address
</label>

<input type="email"
name="email"
class="form-control"
placeholder="Enter your email"
required>

</div>

<div class="mb-4">

<label class="mb-2 fw-bold">
Password
</label>

<input type="password"
name="password"
class="form-control"
placeholder="Create password"
required>

</div>

<div class="mb-4">

<label class="mb-2 fw-bold">
Confirm Password
</label>

<input type="password"
name="confirm_password"
class="form-control"
placeholder="Confirm password"
required>

</div>

<button type="submit"
name="register"
class="btn btn-main w-100">

Create Account

</button>

</form>

<div class="text-center mt-4">

<p>

Already have an account?

<a href="login.php"
style="color:#d87093;
font-weight:700;
text-decoration:none;">

Login Here

</a>

</p>

</div>

<!-- BENEFITS BOX -->

<div class="mt-5 p-4"
style="background:#fff0f5;
border-radius:20px;">

<h5 style="color:#d87093;
font-weight:700;">

Why Join KasiXchange?

</h5>

<hr>

<p>
✔ Buy and sell locally
</p>

<p>
✔ Upload products instantly
</p>

<p>
✔ Secure role-based platform
</p>

<p>
✔ Community-driven marketplace
</p>

<p>
✔ Modern responsive experience
</p>

</div>

</div>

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