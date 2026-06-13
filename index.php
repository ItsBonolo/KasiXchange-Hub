<?php

include 'db.php';

$search = "";

$sql = "SELECT * FROM products WHERE 1";

if(isset($_GET['search']) && $_GET['search'] != ''){

    $search = $_GET['search'];

    $sql .= " AND (
    title LIKE '%$search%'
    OR description LIKE '%$search%'
    )";

}

if(isset($_GET['category']) && $_GET['category'] != ''){

    $category = $_GET['category'];

    $sql .= " AND category='$category'";

}

if(isset($_GET['sort'])){

    if($_GET['sort'] == 'low'){

        $sql .= " ORDER BY price ASC";

    }

    elseif($_GET['sort'] == 'high'){

        $sql .= " ORDER BY price DESC";

    }

    else{

        $sql .= " ORDER BY id DESC";

    }

}else{

    $sql .= " ORDER BY id DESC";

}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
KasiXchange Hub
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
href="index.php">

KasiXchange

</a>

<div class="d-flex">

<a href="login.php"
class="btn-nav-outline me-3">

Login

</a>

<a href="register.php"
class="btn-nav">

Register

</a>

</div>

</div>

</nav>

<!-- HERO -->

<div class="hero">

<h1>

KasiXchange Hub

</h1>

<p>

Buy and sell safely in your community.

</p>

</div>

<!-- SEARCH -->

<div class="search-box">

<form method="GET">

<div class="row">

<div class="col-md-3 mb-2">

<select name="category"
class="form-control">

<option value="">
All Categories
</option>

<option value="Fashion">
Fashion
</option>

<option value="Electronics">
Electronics
</option>

<option value="Beauty">
Beauty
</option>

<option value="Home">
Home
</option>

</select>

</div>

<div class="col-md-3 mb-2">

<select name="sort"
class="form-control">

<option value="">
Sort Products
</option>

<option value="low">
Price Low To High
</option>

<option value="high">
Price High To Low
</option>

</select>

</div>

<div class="col-md-3 mb-2">

<select name="category"
class="form-control">

<option value="">
All Categories
</option>

<option value="Fashion">
Fashion
</option>

<option value="Electronics">
Electronics
</option>

<option value="Beauty">
Beauty
</option>

<option value="Home">
Home
</option>

</select>

</div>

<div class="col-md-3 mb-2">

<select name="sort"
class="form-control">

<option value="">
Sort Products
</option>

<option value="low">
Price Low To High
</option>

<option value="high">
Price High To Low
</option>

</select>

</div>

<div class="col-lg-10 mb-3 mb-lg-0">

<input type="text"
name="search"
class="form-control"
placeholder="Search for products..."
value="<?php echo $search; ?>">

</div>

<div class="col-lg-2">

<button type="submit"
class="btn-search">

Search

</button>

</div>

</div>

</form>

</div>

<!-- PRODUCTS -->

<div class="products-section">

<h2 class="section-title">

Latest Listings

</h2>

<div class="row">

<?php

while($row = mysqli_fetch_assoc($result)){

?>

<div class="col-md-6 col-xl-4 mb-4">

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="card-body">

<div class="card-title">

<?php echo $row['title']; ?>

</div>

<div class="price">

R<?php echo $row['price']; ?>

</div>

<div class="description">

<?php echo $row['description']; ?>

</div>

<div class="info">

Category:
<?php echo $row['category']; ?>

</div>

<div class="info">

Seller:
<a href="seller-profile.php?seller=<?php echo $row['seller_name']; ?>">

<?php echo $row['seller_name']; ?>

</a>

</div>

<div class="rating">

⭐ <?php echo $row['rating']; ?> Trusted Seller

</div>

<a href="product-details.php?id=<?php echo $row['id']; ?>">

<button class="btn-view">

View Item

</button>

<a href="add-to-wishlist.php?id=<?php echo $row['id']; ?>"
class="btn btn-main w-100 mt-2">

♡ Save Item

</a>

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

KasiXchange Hub © 2026

</div>

</body>

</html>