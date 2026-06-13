<?php

session_start();

include 'db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];

    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];

        $_SESSION['user_name'] = $row['fullname'];

        $_SESSION['role'] = $row['role'];

        $_SESSION['login_success'] = true;

        if($row['role'] == 'super_admin'){

            header("Location: super-admin.php");

        }elseif($row['role'] == 'product_admin'){

            header("Location: admin-dashboard.php");

        }elseif($row['role'] == 'user_admin'){

            header("Location: manage-users.php");

        }elseif($row['role'] == 'review_admin'){

            header("Location: review-admin.php");

        }elseif($row['role'] == 'admin'){

            header("Location: admin-dashboard.php");

        }else{

            header("Location: dashboard.php");

        }

    }else{

        $error = "Invalid Login Details";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login | KasiXchange</title>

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

<a href="register.php"
class="btn btn-nav">

Create Account

</a>

</div>

</div>

</nav>

<!-- HERO -->

<div class="hero">

<h1>
Welcome Back
</h1>

<p>
Login to continue buying and selling in your community.
</p>

</div>

<!-- LOGIN SECTION -->

<div class="container mb-5">

<div class="row justify-content-center">

<div class="col-lg-5 col-md-8">

<div class="form-box">

<h2 class="section-title text-center">
Login To Your Account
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

<form method="POST">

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
placeholder="Enter your password"
required>

</div>

<button type="submit"
name="login"
class="btn btn-main w-100">

Login

</button>

</form>

<div class="text-center mt-4">

<p>

Don't have an account?

<a href="register.php"
style="color:#d87093;
font-weight:700;
text-decoration:none;">

Create One

</a>

</p>

</div>

<!-- TEST ACCOUNTS -->

<div class="mt-5 p-4"
style="background:#fff0f5;
border-radius:20px;">

<h5 style="color:#d87093;
font-weight:700;">

Demo Accounts

</h5>

<hr>

<p>

<strong>Super Admin:</strong><br>
superadmin@gmail.com<br>
admin123

</p>

<p>

<strong>Product Admin:</strong><br>
products@gmail.com<br>
admin123

</p>

<p>

<strong>User Account:</strong><br>
user@gmail.com<br>
1234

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