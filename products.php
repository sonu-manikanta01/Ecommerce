<?php
  require_once 'database.php';
  require_once 'admin_index.php';

  $product_name ='';
  $price ='';
  $description ='';
  $image ='';
  $categories_id ='';


  if(isset($_POST['save_btn'])){
//      echo"<pre>";
//   print_r($_FILES);
//   echo"</pre>";
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $images = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    $folder = "Image/". $images;
    $categories_id = $_POST['categories_id'];
// echo"<pre>";
//   print_r($tempname);
//   echo"</pre>";

//   echo"<pre>";
//   print_r($folder);
//   echo"</pre>";

  
if (move_uploaded_file($tempname, $folder)) {
    if (!empty($product_name) && !empty($price) && !empty($description) && !empty($images) && !empty($categories_id)) {
        
        $products_insertion = "INSERT INTO products (product_name, price, description, image, categories_id)
                               VALUES ('$product_name', '$price', '$description', '$images', '$categories_id')";
        
        if (mysqli_query($conn, $products_insertion)) {
            echo "Data Inserted Successfully";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Fill All";
    }
} else {
    echo "Failed to upload image.";
}

}  

  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="./styles/products.css">
</head>
<body>
    <section class="form_container">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form_data">
                <label for="">Product Name</label>
                <input type="text" name="product_name" id="" placeholder="Enter the Product name" value ="<?php echo $product_name ?>">
            </div>
             <div class="form_data">
                <label for="">Price</label>
                <input type="text" name="price" id="" placeholder="Enter the Product Price" value ="<?php echo $price ?>">
            </div>
             <div class="form_data">
                <label for="">Product Description</label>
                <input type="text" name="description" id="" placeholder="Enter the Description" value ="<?php echo $description ?>"> 
            </div>
             <div class="form_data">
                <label for="">Upload Images</label>
                <input type="file" name="image" id="">
            </div>
             <div class="form_data">
                <label for="">categories</label>
                <select name="categories_id" id="categories_id">
                    <option value ="">Select</option>
                      <?php
                            $selection = "SELECT * FROM categories WHERE  status = 1";
                            $selection_query = mysqli_query($conn, $selection);
                            while($data = mysqli_fetch_assoc($selection_query)){ 
                                //   echo "<prev>";print_r($selection_query); echo "</prev>"; 
                                   ?>
                             <option value="<?php echo $data['categories_id']; ?>"><?php echo $data['categories_name']; ?></option>

                        <?php  } ?>
                </select>
            </div>
            <button name="save_btn" class="save_btn">Save</button>
        </form>
    </section>
</body>
</html>