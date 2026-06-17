<?php
require_once 'database.php';
require_once 'admin_index.php';

if(isset($_POST['save_btn'])){
    $_SESSION['categories_name'] = $_POST['categories_name'];
    $_SESSION['description'] = $_POST['description'];
    $_SESSION['categories_id'] =$_POST['categories_id'];

    if(!empty($_SESSION['categories_name']) || !empty($_SESSION['description'])){
     
      $categories_name = mysqli_real_escape_string($conn, $_SESSION['categories_name']);
      $description = mysqli_real_escape_string($conn, $_SESSION['description']);
        
      
      $insertion = "INSERT INTO categories (categories_name, description) VALUES ('$categories_name', '$description')";
   
      if(mysqli_query($conn, $insertion)) {
        echo "Data Inserted successfully";
      } else {
        echo "Error: " . mysqli_error($conn);
      }
  
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category</title>
    <link rel="stylesheet" href="./styles/categories.css">
</head>
<body>
    <section class="form_container">
        <form action="" method="POST">
             <div class="form_data">
                <input type="hidden" name="categories_id" id="categories_id" placeholder="Enter the Category is">
            </div>
            <div class="form_data">
                <label for="">Category Name</label>
                <input type="text" name="categories_name" id="categories_name" placeholder="Enter the Category name">
            </div>
            <div class="form_data">
                <label for="">Description</label>
                <input type="text" name="description" id="description" placeholder="Enter the Description">
            </div>
            <button class="save_btn" name="save_btn">Save</button>
        </form>
    </section>

</body>
</html>