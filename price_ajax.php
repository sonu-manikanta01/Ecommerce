<?php
include 'database.php';

if(isset($_POST['value'])){
$range = $_POST['value'];

if($range == 1){
     $L2H = "SELECT * FROM products
                order by price DESC";
   $query=  mysqli_query($conn,$L2H);
   $fetch = mysqli_fetch_assoc($query);
               //    echo "<prev>"; print_r( $fetch); echo "</prev>";

}else{
     $H2L = "SELECT * FROM products
                order by price ASC";
     $query_des=  mysqli_query($conn,$H2L);
   $fetch_des = mysqli_fetch_assoc($query_des);
               //    echo "<prev>"; print_r( $fetch_des); echo "</prev>";
}
     // echo "<prev>"; print_r($range); echo "</prev>";


}
?>