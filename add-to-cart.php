```php id="f5n8pm"
<?php

session_start();

include 'db.php';

if(!isset($_SESSION['user_id'])){

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$product_id = $_GET['id'];

/* CHECK IF PRODUCT ALREADY EXISTS */

$check = "SELECT * FROM cart
WHERE user_id='$user_id'
AND product_id='$product_id'";

$result = mysqli_query($conn, $check);

if(mysqli_num_rows($result) > 0){

    $update = "UPDATE cart
    SET quantity = quantity + 1
    WHERE user_id='$user_id'
    AND product_id='$product_id'";

    mysqli_query($conn, $update);

}else{

    $insert = "INSERT INTO cart(

    user_id,
    product_id,
    quantity

    )

    VALUES(

    '$user_id',
    '$product_id',
    '1'

    )";

    mysqli_query($conn, $insert);

}

header("Location: cart.php");

?>
```
