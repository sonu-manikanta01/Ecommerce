<?php
  require_once 'database.php';
  require_once 'admin_index.php';

  $product_name ='';
  $price ='';
  $description ='';
  $image ='';
  $categories_id ='';


  if(isset($_POST['edit'])){
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $images = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
     $folder = "Images/". $images;
    $categories_id = $_POST['categories_id'];
  }

  if(empty($product_name) || empty($price ) ||  empty( $description) || empty($images) || empty( $categories_id)){
       $outcome = "Please fill all the fields";
   }
   else {
    $Product_updation = "UPDATE products SET product_name='$product_name', price='$price', description='$description', image='$images', categories_id='$categories_id'";
     
     if(mysqli_query($conn,$Product_updation)){
        echo "Data Inserted Successfully";
         echo "<prev>";print_r($Product_updation); echo "</prev>"; 
        // header("Location :index.html");
       }
       else {
          echo "Error:Insertion Failed " . mysqli_error($conn);
        }
  }
  
if (isset($_GET['Delete'])) {
    $delete_id = intval($_GET['Delete']);

    // Check if record exists and is active
    $deletion_data = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$delete_id' AND status = 1");

    if (mysqli_num_rows($deletion_data) == 0) {
        echo "Error: Record not found or already deleted!";
    } else {
        // Soft delete (set status=0)
        $del_confirm = "UPDATE products 
                        SET status = 0, updated_at = CURRENT_TIMESTAMP 
                        WHERE product_id= '$delete_id'";

        if (mysqli_query($conn, $del_confirm)) {
            header("Location: productsTable.php");
            exit;
        } else {
            echo "Error deleting: " . mysqli_error($conn);
        }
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
            <button name="edit" class="save_btn">Save</button>
        </form>
    </section>
</body>
</html>