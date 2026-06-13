<?php

session_start();

include 'db.php';

if($_SESSION['role'] != 'super_admin'){

    echo "Access Denied";

    exit();

}

$id = $_GET['id'];

$delete = "DELETE FROM users WHERE id='$id'";

mysqli_query($conn,$delete);

header("Location: manage-users.php");

?>