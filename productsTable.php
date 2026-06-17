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
    <style>
      .btn_edit, .btn_delete{
        background-color: #3C4B9F;
        color:white;
        width: auto;
        height:130px;
        padding:10px;
        text-decoration: none;
        border-radius: 10px;
      }
    </style>
</head>
<body>
    <section class="table_container">
           <table>
            <button class="create_btn">Create</button>
            <thead>
                <tr>
                   <th>Product Name</th>
                   <th>Price</th>
                  <th>Description</th>
                    <th>Images</th>
                  <th>Edit</th>
                  <th>Delete</th>
                </tr>
            </thead>
            
       <?php
            $selection_categories = "SELECT * FROM  products WHERE status = 1";
            $selection_query = mysqli_query($conn, $selection_categories);
            while($row = mysqli_fetch_assoc($selection_query)){?>
              <tr>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><img src="Image/<?php echo ($row['image']); ?>" height="100" alt="Image"></td>
                    <td><a class="btn_edit" href="productsEditDelete.php?Edit=<?php echo $row['product_id']; ?> ">Edit</a></td>
                    <td><a class="btn_delete" href="productsEditDelete.php?Delete=<?php echo $row['product_id']; ?>">Delete</a></td>
        <?php   } ?> 
             </tr>
             
           </table>
           
    </section>

</body>
</html>
<script>
  $(document).ready(function(){
    $(".create_btn").click(function(){
      window.location.href = "products.php";
    })
  })
</script>