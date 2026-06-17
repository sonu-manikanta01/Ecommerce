<?php
session_start();
require_once 'database.php';
include 'check_login.php';

if(isset($_POST['cart_id'])){
 $id=$_POST['cart_id'];
 $quantity_value = $_POST['qty'];
               
//    echo "<prev>"; print_r($quantity_value); echo "</prev>";

//-------------------------------- Query ----------------------------------------------
    $cart_data = "SELECT p.product_id,p.product_name,p.price AS product_price , c.*  FROM cart c 
                            INNER JOIN products p ON c.product_id = p.product_id 
                             WHERE cart_id = $id ";
    $cart_query = mysqli_query($conn, $cart_data);
    $fetch_cart_details = mysqli_fetch_assoc($cart_query);

//--------------------------------------------------------------------------------
     $product_price = $fetch_cart_details['product_price'];
         $cart_price = $fetch_cart_details['price'];
     $cart_quantity = $fetch_cart_details['quantity'];

    $new_quantity = $cart_quantity + $quantity_value;
       
    if($quantity_value < 1) {
        $new_price =   $cart_price - $product_price ;
  
    }else{
        $new_price =   $cart_price + $product_price ;

    }

  
    //   echo "<prev>"; print_r($new_price); echo "</prev>";
    
    // Update cart table
    $update = "UPDATE cart 
               SET quantity = $new_quantity, price = $new_price 
               WHERE cart_id = $id ";
    $query = mysqli_query($conn, $update);

    echo json_encode([
        'quantity' => $new_quantity,
        'price'    => $new_price
    ]);
    }
  

