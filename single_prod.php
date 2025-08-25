<?php

include('server/connection.php');

if(isset($_GET['product_id'])){


    $product_id = $_GET['product_id'];

      $stmt =  $conn-> prepare("SELECT * FROM products WHERE product_id= ?");
      $stmt->bind_param("i" ,$product_id);

      $stmt->execute();

      $product = $stmt->get_result(); //[]

}
else{
  header('location : index.php');
}

?>



<?php include('layouts/header.php'); ?>


      <!--single product-->
<section class="container single-product my-5 pt-5">
    <div class="row mt-5">

      <?php while($row = $product->fetch_assoc()){ ?>

        <div class="col-lg-5 col-md-6 col-md-12">
            <img class="img-fluid w-75 pb-1" src="assets/images/<?php echo $row['product_image'] ;?> " id="mainimg">
            <div class="small-img-group">
                <div class="small-img-col">
                    <img src="assets/images/<?php echo $row['product_image'] ;?>" width="100%" class="small-img" >
                </div>
                <div class="small-img-col">
                    <img src="assets/images/<?php echo $row['product_image2'] ;?>" width="100%" class="small-img">
                </div>
                <div class="small-img-col">
                    <img src="assets/images/<?php echo $row['product_image3'] ;?>" width="100%" class="small-img">
                </div>
                <div class="small-img-col">
                    <img src="assets/images/<?php echo $row['product_image4'] ;?>" width="100%" class="small-img ">
                </div>
            </div>
        </div>
          
        <div class="col-lg-6 col-md-12 col-md-12">
            <h6 style="color: red;">Category: <?php echo $row['product_category'] ;?></h6>
            <h3 class="py-4"><?php echo $row['product_name'] ;?></h3>
            <h2>$<?php echo $row['product_price'] ;?></h2>

            <form method="POST" action="cart.php">
              <input type="hidden" name="product_id" value="<?php echo $row['product_id'] ;?> ">
              <input type="hidden" name="product_image" value="<?php echo $row['product_image'] ;?> ">
              <input type="hidden" name="product_name" value="<?php echo $row['product_name'] ;?> ">
              <input type="hidden" name="product_price" value="<?php echo $row['product_price'] ;?> ">



                <input type="number"  name="product_quantity" value="1">
                <button class="buy-btn" type="submit" name="add_to_cart">Add To Cart</button>  
            </form>
             
            <h4 class="mt-5 mb-5">Product Details</h4> 
            <span>
              <?php echo $row['product_description'] ;?>
            </span>      
        </div>

        

        <?php } ?>

    </div>
</section>


  <!--related products-->
  <section id="related-products" class="my-5 pb-5">
    <div class="container text-center mt-5 py-5">
      <h3>Related Products</h3>
      <hr>
    </div>
    <div class="row mx-auto container-fluid">
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
         <img class="two img-fluid mb-3" src="assets/images/featured1.jpeg">
         <div class="star">
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
         </div>
         <h5 class="p-name">adidas superstar </h5>
         <h4 class="p-price">$199.9</h4>
         <button class="buy-btn">Buy now</button>
      </div>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="two img-fluid mb-3" src="assets/images/featured2.jpeg">
          <div class="star">
            <i class="fas fa-star" ></i>
            <i class="fas fa-star" ></i>
            <i class="fas fa-star" ></i>
            <i class="fas fa-star" ></i>
            <i class="fas fa-star" ></i>
        </div>
        <h5 class="p-name">puma bag</h5>
        <h4 class="p-price">$89.9</h4>
        <button class="buy-btn">Buy now</button>
     </div>
     <div class="product text-center col-lg-3 col-md-4 col-sm-12">
      <img class="two img-fluid mb-3" src="assets/images/featured3.jpeg">
      <div class="star">
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
      </div>
      <h5 class="p-name">adidas back-pack</h5>
      <h4 class="p-price">$159.9</h4>
      <button class="buy-btn">Buy now</button>
    </div>
   <div class="product text-center col-lg-3 col-md-4 col-sm-12">
    <img class="two img-fluid mb-3" src="assets/images/featured4.jpeg">
    <div class="star">
        <i class="fas fa-star" ></i>
        <i class="fas fa-star" ></i>
        <i class="fas fa-star" ></i>
        <i class="fas fa-star" ></i>
        <i class="fas fa-star" ></i>
    </div>
    <h5 class="p-name">Nike AF1 Shoes</h5>
    <h4 class="p-price">$250</h4>
    <button class="buy-btn">Buy now</button>
  </div>
  </div>
  </section>












    <script>

     var mainimg = document.getElementById("mainimg");
     var smallimg = document.getElementsByClassName("small-img");

     for(let i=0 ; i<4 ;i++){
              smallimg[i].onclick = function(){
              mainimg.src = smallimg[i].src;
            }
     }
    </script>



<?php include('layouts/footer.php'); ?>