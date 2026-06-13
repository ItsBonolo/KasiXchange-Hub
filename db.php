<?php

$host = "sql101.infinityfree.com";

$username = "if0_42166271";

$password = "Da2miNrWD6wLC";

$database = "if0_42166271_kasixchange";

$conn = mysqli_connect(
$host,
$username,
$password,
$database
);

if(!$conn){

die("Database Connection Failed");

}

?>

