<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$food_name = $_POST['food_name'];
$price = $_POST['price'];

$sql = "INSERT INTO orders(user_id,food_name,price)
VALUES('$user_id','$food_name','$price')";

if($conn->query($sql)){
    echo "Order Placed Successfully";
}
?>