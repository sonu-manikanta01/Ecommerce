<?php
include 'database.php';

if(isset($_POST['search_id'])) {
    $search_id = $_POST['search_id'];
    //  echo "<prev>"; print_r($search_id);  echo "</prev>"; 

    $search_query = "SELECT * FROM products WHERE product_name LIKE '{$search_id}%' ";
    $search_result = mysqli_query($conn, $search_query);
    // $search_fetch = mysqli_fetch_assoc($search_result);

    //   echo "<prev>"; print_r($search_fetch);  echo "</prev>"; 
       $search_data = '';
       while( $search_fetch = mysqli_fetch_assoc($search_result)){ 
            //  echo "<prev>"; print_r($search_fetch);  echo "</prev>"; 
        $search_data .= '<div class="category_card">' .
        '<div class="cart_image">' .
            '<img src="Image/' . $search_fetch["image"] . '" height="100" alt="Image"> ' .
        '</div>' .
            '<h3>' . $search_fetch["product_name"] . '</h3>' .
            '<p>' . $search_fetch["description"] . '</p>' .
            '<h3><span>Price :</span>' . $search_fetch["price"] . '</h3>' .
            '</div>';
             }
     echo json_encode($search_data);
        } 
