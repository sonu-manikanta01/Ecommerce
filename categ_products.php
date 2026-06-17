
<?php
require_once 'database.php';

  if(isset($_POST['categories_id']) || isset($_POST['sort'])) {
  $id = intval($_POST['categories_id']);
//   echo "<prev>"; print_r($id); echo "</prev>";
  $sort = $_POST['sort'] ?? "ASC";
  $selection_products = "SELECT * FROM products ";
  if(!empty($_POST['categories_id'])){
    $selection_products .= "WHERE categories_id=$id ";
  }
  $selection_products .= "ORDER BY price $sort";

  $products_query = mysqli_query($conn,$selection_products);
  $data = '';
  while($prod_data = mysqli_fetch_assoc($products_query)){   
    $data.= '<div class="category_card">' .
             '<div class="cart_image">' .
               '<img src="Image/' . $prod_data["image"] . '" height="100" alt="Image">' .
             '</div>'.
            '<h3>' . $prod_data["product_name"] . '</h3>' .
            '<p>' . $prod_data["description"] . '</p>' .
            '<h3><span>Price :</span> ' . $prod_data["price"] . '</h3>' .
           
            '<button class="card_buttons" data-id="' . $prod_data["product_id"] . '">Add TO Cart</button>' .
        '</div>';

  }
echo json_encode($data);

}
