<?php
session_start();
require_once 'database.php';
include 'check_login.php';

if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $user_id = $_SESSION['user_id'];
     
    
    $check = "SELECT * FROM cart WHERE product_id = $product_id AND user_id = $user_id";
    $check_query = mysqli_query($conn, $check);
    $fetch_cart_details = mysqli_fetch_assoc($check_query);
     $cart_price = $fetch_cart_details['price'];

    // echo "<prev>";print_r($cart_price); echo "</prev>";
    

    if (mysqli_num_rows($check_query) > 0) {
     
       // If already exists increase the quantity of the products
        $update = "UPDATE cart 
                   SET quantity = quantity + 1 , price = price * (quantity + 1)
                   WHERE product_id = $product_id ";
        mysqli_query($conn, $update);

    } else {

        $select_price = "SELECT * FROM products WHERE product_id='$product_id'";
        $price_query = mysqli_query($conn,$select_price);
        $fetch_prod = mysqli_fetch_assoc($price_query);

        $product_price = $fetch_prod['price'];
        
        $date = date("Y/m/d");

        // Insert new product into cart
        $insert = "INSERT INTO cart (product_id,user_id, quantity,price, `date`) 
                   VALUES ($product_id, $user_id, 1, $product_price, $date)";
        mysqli_query($conn, $insert);

    }

}

if(isset($_POST['id'])){
    $quantity_id = intval($_POST['id']); 
    $user_id = $_SESSION['user_id']; 
    // echo $_POST['id'];
   
      
    $check = "SELECT * FROM cart WHERE product_id = $product_id AND user_id = $user_id";
    $check_query = mysqli_query($conn, $check);
    $fetch_cart_details = mysqli_fetch_assoc($check_query);
     $cart_price = $fetch_cart_details['price'];

    // echo "<prev>";print_r($cart_price); echo "</prev>";
    
        $update = "UPDATE cart 
                   SET quantity = quantity + 1 , price = price * (quantity - 1)
                   WHERE product_id = $product_id ";
        mysqli_query($conn, $update);
}

?>
