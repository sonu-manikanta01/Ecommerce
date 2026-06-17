<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SmartShop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./styles/home.css">

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
<?php
session_start();
 include "check_login.php";
 include 'database.php';
?>
<!-- HEADER -->
<header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid" style="background-color:white;  ">
                <img style=" height: 60px;" src="https://tse2.mm.bing.net/th/id/OIP.z18haUIfOYgl9OWNsSyClwHaBa?pid=Api&P=0&h=180" alt="">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="#">Home</a>
                        </li>       
                    </ul>
                 </div>
          <div> <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" id="search_data" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form></div>
                <div class="cart_icon" >
                    <a class="user_lr" href="cartTable.php">
                    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="40" color="#3C4B9F" fill="currentColor" class="bi bi-cart4" viewBox="0 0 16 16">
                    <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l.5 2H5V5zM6 5v2h2V5zm3 0v2h2V5zm3 0v2h1.36l.5-2zm1.11 3H12v2h.61zM11 8H9v2h2zM8 8H6v2h2zM5 8H3.89l.5 2H5zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0"/>
                </svg>
             </a>
                </div>
            
           
      <div class="logout">
           <a class="user_lr" href="logout.php" >
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="30" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z"/>
            <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z"/></svg>Logout</a>
         </div>  
        </nav>
    </header>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h1>Fresh Deals for You</h1>
        <p>Discover the best products at unbeatable prices</p>
        <a href="#" class="btn btn-primary">Shop Now</a>
    </div>
</section>



<!-- CATEGORIES -->
<section class="section">
    <h2>Shop by Category</h2>

    <div class="categories_grid">    
    <?php
  require_once 'database.php';
    $selection_categories = "SELECT * FROM categories WHERE status = 1";
    $selection_query = mysqli_query($conn, $selection_categories);
    while($row = mysqli_fetch_assoc($selection_query)) {
       ?>

    <div class="category_card">
        <h3><?php echo $row['categories_name']; ?></h3>
        <p><?php echo $row['description']; ?></p>

        <div class="cat_buttons">
            <button id ="cat_buttons" onclick="getproduct('<?php echo $row['categories_id'];?>', 'ASC')">view</button> 
        </div>
   </div>
   <?php }?>
    </div>
</section>
   <!-- SORT by -->
        <div class="cart" >     
            <select name="sort" id="sort_price" onchange="getproduct('', '$(this).val()')">
                <option>Sort by Price</option>
                <option  value="ASC">Low to High</option>
                <option  value="DESC">High to Low</option>
            </select>                 
        </div>

<!-- Result -->
         <!-- <div class="search_result">
         <h1>hello world</h1>
         </div> -->

<!-- PRODUCTS -->
<section id="section_products">
    <h2>Featured Products</h2>
    <div class="products">
    
<?php 
    require_once 'database.php';

  $selection_products = "SELECT * FROM products";
  $products_query = mysqli_query($conn,$selection_products);
  while($prod_data = mysqli_fetch_assoc($products_query)){ 
    // echo "<prev>"; print_r($prod_data); echo "</prev>";
     ?>
      <div class="category_card">
        <div class="cart_image">
            <img src="Image/<?php echo ($prod_data['image']); ?>" height="100" alt="Image">
        </div>
            <h3><?php echo $prod_data['product_name']; ?></h3>
            <p><?php echo $prod_data['description']; ?></p>
            <h3><span>Price :</span> <?php echo $prod_data['price']; ?></h3>
            
            <button class="card_buttons" data-id="<?php echo $prod_data['product_id']; ?>">Add TO Cart</button> 
            
     </div>
  <?php } 
//   }
   ?>
  
        </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>© 2025 SmartShop. All Rights Reserved.</p>
</footer>

</body>
</html>

<!-----------------------------------------------Ajax Code ------------------------------------->
<script>
    $(document).ready(function(){
        $(".card_buttons").click(function(){
            let product_id = $(this).attr('data-id');
               alert(product_id); 
                $.ajax({ 
                   url: "add_to_cart.php", 
                    type: "POST", 
                    data: {'product_id': product_id},
                    dataType: 'json',
                    success: function(result){ 
                    //   var data = JSON.parse(result);
                    //     $('#').html(result); 
                    }   
                });
        });
    });

    function getproduct(cat_id, sort_price) {
        $.ajax({ 
                url: "categ_products.php", 
                type: "POST", 
                data: {'categories_id': cat_id, 'sort': sort_price},
                dataType: 'json',
                success: function(result){ 
                    $('#section_products').html(result); 
                }   
            });
    }
</script>
<script>
    $(document).ready(function(){
        $("#cat_buttons").click(function(){
            let categories_id = $(this).attr('catg_id');
            $.ajax({ 
                url: "categ_products.php", 
                type: "POST", 
                data: {'categories_id': categories_id},
                dataType: 'json',
                success: function(result){ 
                    var data = JSON.parse(result);
                    $('#section_products').html(data); 
                    console.log(result);
                }   
            });
        });
    });
</script>

<script>
     $(document).ready(function(){
        $("#search_data").keyup(function(){
            let search_id = $(this).val();
            alert(search_id);

            if(search_id != ""){
                $.ajax({ 
                url: "search_filter.php", 
                type: "POST", 
                data: {'search_id': search_id},
                dataType: 'json',
                success: function(result){ 
                    //  console.log(result)
                    // var data = JSON.parse(result);
                    $('#section_products').html(result); 
                    // console.log(result)
                }   
               });
            }else{
                $("#section_products").css("display","none")
            }
           
        });
    });
</script>