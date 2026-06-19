<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$result = $conn->query(
"SELECT * FROM orders WHERE user_id='$user_id'"
);

while($row = $result->fetch_assoc()){
    echo $row['food_name']." - ₹".$row['price']."<br>";
}
?>