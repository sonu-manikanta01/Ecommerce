<?php

$conn = new mysqli("localhost", "root", "", "ecommerce");

if ($conn->connect_error) {
    die('connection failed: ' .$conn->connect_error);
}
// else{
//     echo "Connected Successfully";
// }