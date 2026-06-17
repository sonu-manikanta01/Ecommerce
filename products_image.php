<?php
require_once 'database.php';

  $product_id ='';
  $url ='';
  $size ='';


  if(isset($_POST['save_btn'])){
//      echo"<pre>";
//   print_r($_FILES);
//   echo"</pre>";
    $product_id = $_POST['product_id'];
    $url = $_POST['url'];
    $size = $_POST['size'];
    // $images = $_FILES['image']['name'];
    // $tempname = $_FILES['image']['tmp_name'];
    // $folder = "Image/". $images;

// echo"<pre>";
//   print_r($tempname);
//   echo"</pre>";

//   echo"<pre>";
//   print_r($folder);
//   echo"</pre>";

  
// if (move_uploaded_file($tempname, $folder)) {
    if (!empty($product_id) && !empty($url) && !empty($size)) {
        
        $products_insertion = "INSERT INTO product_images (product_id, url, size)  VALUES ('$product_id', '$url','$size')";
        
        if (mysqli_query($conn, $products_insertion)) {
            echo "Data Inserted Successfully";
            header("Location: products.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Fill All";
    }
} 
// else {
//     echo "Failed to upload image.";
// }

// }  
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Image</title>
     <link rel="stylesheet" href="./styles/prod_images.css">
</head>
<body>
    <section class="form_container">
        <form action="" method ="POST">
            <div class="form_data">
               <label for="">Product Name</label>
                <select name="product_id" id="">
                    <?php
                    $prod_data_selection =  "SELECT * FROM products WHERE status != 0";
                    $prod_query = mysqli_query($conn,$prod_data_selection);
                    while($prod_data=mysqli_fetch_assoc($prod_query)){ ?>
                            <option value="<?php echo $prod_data['product_id']; ?>"><?php echo $prod_data['product_name']; ?></option>
                    <?php  }
                    ?>
                </select>
            </div>
            <div class="form_data">
               <label>Image URL</label>
               <input type="url" name="url" placeholder="https://example.com/image.jpg" required>
            </div>

            <div class="form_data">
                <label>Size</label>
                <select name="size" required>
                    <option value="">Select Size</option>
                    <option value="S">Small</option>
                    <option value="M">Medium</option>
                    <option value="L">Large</option>
                    <option value="XL">Extra Large</option>
                </select>
            </div>
            <button class="save_btn" name="save_btn">Save</button>
        </form>

    </section>
</body>
</html>