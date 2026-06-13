<?php

session_start();

include 'db.php';

$user_id = $_SESSION['user_id'];

$product_id = $_GET['id'];

$query = "INSERT INTO wishlist(user_id, product_id)

VALUES('$user_id','$product_id')";

mysqli_query($conn, $query);

header("Location: wishlist.php");

?>