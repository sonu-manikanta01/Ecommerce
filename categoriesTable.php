<?php 
    require_once 'database.php';
    require_once 'header.html';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./styles/categoriesTable.css">
    <link rel="stylesheet" href="./styles/categories.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
</head>
<body>
    <section class="table_container">
           <table>
            <button class="create_btn" >Create</button>
            <thead>
                <tr>
                   <th>Category Name</th>
                  <th>Description</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
            </thead>
            
       <?php
            $selection_categories = "SELECT * FROM  categories WHERE status = 1";
            $selection_query = mysqli_query($conn, $selection_categories);
            while($row = mysqli_fetch_assoc($selection_query)){?>
              <tr>
                    <td><?php echo $row['categories_name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><a href="categoriesEditDelete.php?Edit=<?php echo $row['categories_id']; ?>" class="edit_btn">Edit</a></td>
                    <td><a href="categoriesEditDelete.php?Delete=<?php echo $row['categories_id']; ?>"  onclick="return confirm('Are you sure?')" class="delete_btn">Delete</a></td>
        <?php   } ?>
             </tr>
             
           </table>
           
    </section>
<script>
    $(document).ready(function(){
        $(".create_btn").click(function(){
            window.location.href = "categories.php";
        });
    });
    </script>
</body>
</html>