<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");

}

$id = $_GET['id'];

$delete = "DELETE FROM products WHERE id='$id'";

mysqli_query($conn, $delete);

header("Location: my-products.php");

?>