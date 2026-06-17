<?php
session_start();
require_once 'database.php';
require_once 'header.html';

if(isset($_GET['Delete'])){
  $cart_id = $_GET['Delete'];
  // $id = intval($_POST['cart_id']);
  $cart_deletion = "Delete FROM cart where cart_id = '$cart_id'";
  mysqli_query($conn,$cart_deletion);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 <!-- MDB CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.0.0/mdb.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-------------------------- script -------------------------------->
  <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.0.0/mdb.min.js"></script> -->
  <!-------------------------- Ajax -------------------------------->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    #form1{
      width: 50px;
    }
  </style>
</body>


</head>
<body>
    <section class="h-100">
      <form action="$_SEREVER($_POST['PHP_SELF'])" method="POST"></form>
  <div class="container h-100 py-5">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-10">

        <div class="d-flex justify-content-between align-items-center mb-4">
              <h3 class="fw-normal mb-0"></h3>
          <h3 class="fw-normal mb-0">Shopping Cart</h3>
          <div>
            <p class="mb-0"><span class="text-muted">Sort by:</span> <a href="#!" class="text-body">price <i
                  class="fas fa-angle-down mt-1"></i></a></p>     
          </div>
        </div>

        <div class="card rounded-3 mb-4">
          <div class="card-body p-4">
            <div class="row d-flex justify-content-between align-items-center">

            <?php
                if(isset($_SESSION['user_id'])) {
                  $user_id = $_SESSION['user_id'];
              
                     $cart_display = "SELECT p.product_id,p.image,p.product_name, c.*  FROM cart c 
                            INNER JOIN products p on c.product_id = p.product_id ";
                      $cart_query = mysqli_query($conn, $cart_display); 
                      while($fetch_cart_dd = mysqli_fetch_assoc($cart_query)){
                          //  echo "<prev>"; print_r($fetch_cart_dd['cart_id']); echo "</prev>;"
                        ?>
                    
              <div class="col-md-2 col-lg-2 col-xl-2">
                   <img src="Image/<?php echo ($fetch_cart_dd['image']); ?>" height="100" alt="Image">      
              </div>

              <div class="col-md-3 col-lg-3 col-xl-3">
                   <p class="lead fw-normal mb-2"><?php echo $fetch_cart_dd['product_name']; ?></p>
              </div>

          <div class="col-md-3 col-lg-3 col-xl-2 d-flex">
                <button data-mdb-button-init data-mdb-ripple-init class="btn  btn-link px-2 qt_btn"  data-id="<?php echo ($fetch_cart_dd['cart_id']); ?>" data-quantity ='-1'
                  onclick="this.parentNode.querySelector('input[type=number]').stepDown()" >
                  <i class="fas fa-minus"></i>
                </button>

                <input id="form1" min="0" name="quantity" value="<?php echo $fetch_cart_dd['quantity']; ?>" type="number"
                  class="form-control form-control-lg" />

                <button data-mdb-button-init data-mdb-ripple-init class="btn btn-link px-2 qt_btn" id="qt_btn" data-id = "<?php echo ($fetch_cart_dd['cart_id']); ?>" data-quantity ='1'
                  onclick="this.parentNode.querySelector('input[type=number]').stepUp()">
                  <i class="fas fa-plus"></i>
                </button>
            </div>
            

              <div class="col-md-3 col-lg-2 col-xl-2 offset-lg-1">
               ₹<span id="price_<?php echo $fetch_cart_dd['cart_id']; ?>">
              <?php echo $fetch_cart_dd['price']; ?> </span>
              </div>

              <div class="col-md-1 col-lg-1 col-xl-1 text-end">
                <a class="text-danger" href="cartTable.php?Delete=<?php echo $fetch_cart_dd['cart_id'];?>"> <i class="fas fa-trash fa-lg"></i></a>
              </div>
               <?php }  
                     } ?>
            </div>
          </div> 
        </div>
    
        
        <div class="card mb-4">
          <div class="card-body p-4 d-flex flex-row">
            <div data-mdb-input-init class="form-outline flex-fill">
              <input type="text" id="form1" class="form-control form-control-lg" />
              <label class="form-label" for="form1">Discound code</label>
            </div>
            <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-warning btn-lg ms-3">Apply</button>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <button  type="button" data-mdb-button-init data-mdb-ripple-init class="btn btn-warning btn-block btn-lg">Proceed to Pay</button>
          </div>
        </div>
      
      </div>
    </div>
  </div>
  
</section>
<script>
              $(document).ready(function(){
                $(".qt_btn").click(function(){
                  var cart_id = $(this).attr('data-id');
                  var quantity = $(this).attr('data-quantity');
                  alert(cart_id);
                  $.ajax({
                    url :'cartTable_ajax.php',
                    data :{'cart_id':cart_id,'qty':quantity},
                    type:"POST",
                      dataType: 'json', 
                    success: function(result){
                        $("#price_"+cart_id).html(result.price);
                     
                    }
                  })
                })
              })
              
            </script>
</body>
</html>