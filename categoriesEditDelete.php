<?php 
    require_once 'database.php';
    require_once 'admin_index.html';
    
     if (isset($_GET['Edit'])) {
    $id = intval($_GET['Edit']);
    $result = mysqli_query($conn, "SELECT * FROM categories WHERE categories_id=$id");
    $row = mysqli_fetch_assoc($result);

    if(isset($_POST['edit_btn'])){    
     $_SESSION['categories_id'] = $_POST['categories_id'];   
    $_SESSION['categories_name'] = $_POST['categories_name'];
    $_SESSION['description'] = $_POST['description'];
    
    
     $categories_id = mysqli_real_escape_string($conn, $_SESSION['categories_id']);
    $categories_name = mysqli_real_escape_string($conn, $_SESSION['categories_name']);
    $description = mysqli_real_escape_string($conn, $_SESSION['description']);
    
 }
//    echo "<preV>";print_r($row); echo "</prev>"; 

    if(empty($_SESSION['categories_name']) || empty($_SESSION['description'])){
          $outcome = "Please fill all the fields";
    }else{
        $Update = "UPDATE categories SET categories_name='$categories_name', description='$description' WHERE categories_id = '$categories_id'";
        
        // echo "<preV>";print_r($update_query); echo "</prev>"; 
        if(mysqli_query($conn,$Update)){
             echo "Inserted Successfully";
               header("Location: categoriesTable.php");

        }else{
            echo "Error:Insertion Failed " . mysqli_error($conn);
        }
     }
}
if (isset($_GET['Delete'])) {
    $delete_id = intval($_GET['Delete']);

    // Check if record exists and is active
    $deletion_data = mysqli_query($conn, "SELECT * FROM categories WHERE categories_id = '$delete_id' AND status = 1");

    if (mysqli_num_rows($deletion_data) == 0) {
        echo "Error: Record not found or already deleted!";
    } else {
        // Soft delete (set status=0)
        $del_confirm = "UPDATE categories 
                        SET status = 0, updated_at = CURRENT_TIMESTAMP 
                        WHERE categories_id = '$delete_id'";

        if (mysqli_query($conn, $del_confirm)) {
            header("Location: categoriesTable.php");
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
    <title>Document</title>
    <link rel="stylesheet" href="./styles/categoriesTable.css">
    <link rel="stylesheet" href="./styles/categories.css">
    
</head>
<body>
       
   <section class="form_container">
        <form action="" method="POST">
            <div class="form_data">
                <input type="hidden" name="categories_id" id="categories_id" placeholder="Enter the Category id" value="<?php echo $row['categories_id']; ?>">
            </div>
            <div class="form_data">
                <label for="">Category Name</label>
                <input type="text" name="categories_name" id="categories_name" placeholder="Enter the Category name" value="<?php echo $row['categories_name']; ?>">
            </div>
            <div class="form_data">
                <label for="">Description</label>
                <input type="text" name="description" id="description" placeholder="Enter the Description" value="<?php echo $row['description']; ?>">
            </div>
            <button class="save_btn" name="edit_btn">Edit</button>
        </form>
    </section>
    </body>
</html>