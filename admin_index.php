<!DOCTYPE html>
<html lang="en">
<?php
session_start(); 
include "check_login.php";
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Shop</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="Icons"> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>
   
   <style>
    *{
        margin: 8px;
        font-size: 20px;
         font-family: 'Times New Roman', Times, serif;
    }
    .dropdown-item:hover{
      background-color: #3C4B9F;
      color: white;
    }
   .page-bg {
    min-height: calc(100vh - 70px);
    background-image: url("https://i0.wp.com/segwitz.com/wp-content/uploads/2021/09/why-ecommerce-need-mobile-apps.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    }
    .user{
        width: auto;
        background-color:#3C4B9F;
        color: white;
        height: 45px;
        border-radius: 10px;
        text-decoration: none;
        text-align: center;
        margin-top: 10px;
        padding: 10px;
    }
    

   </style>
</head>

<body>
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
                       
                         <li class="nav-item">
                               <a class="nav-link active" aria-current="page" href="categoriesTable.php">categories</a>
                        </li>
                         
                        <li class="nav-item">
                               <a class="nav-link active" aria-current="page" href="productsTable.php">Products</a>
                        </li>        
                    </ul>
                 </div>
    
         <a class="user" href="logout.php" >
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="30" fill="currentColor" class="bi bi-box-arrow-left" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M6 12.5a.5.5 0 0 0 .5.5h8a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-8a.5.5 0 0 0-.5.5v2a.5.5 0 0 1-1 0v-2A1.5 1.5 0 0 1 6.5 2h8A1.5 1.5 0 0 1 16 3.5v9a1.5 1.5 0 0 1-1.5 1.5h-8A1.5 1.5 0 0 1 5 12.5v-2a.5.5 0 0 1 1 0z"/>
            <path fill-rule="evenodd" d="M.146 8.354a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L1.707 7.5H10.5a.5.5 0 0 1 0 1H1.707l2.147 2.146a.5.5 0 0 1-.708.708z"/></svg>Logout</a>
           
        </nav>
    </header>
   
     <section class="page-bg">
        <!-- page content here -->
    </section>

    <!-- FOOTER -->
<footer class="footer">
    <p>© 2025 SmartShop. All Rights Reserved.</p>
</footer>

</body>

</html>