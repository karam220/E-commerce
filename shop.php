<?php




    include ('server/connection.php');

  $stmt =  $conn -> prepare("SELECT * FROM products");

  $stmt->execute();

   $products = $stmt -> get_result(); //[]











?>


<?php include('layouts/header.php'); ?>



  <!--Shop-->
  <section id="featured" class="my-5 py-5">
    <div class="container  mt-5 py-5">
      <h3>Our Products</h3>
      <hr>
      <p>Here you can check our products</p>
    </div>

    <div class="row mx-auto container-fluid">

    <?php while($row = $products->fetch_assoc())  {?>
      <div onclick="window.location.href='single_prod.html';" class="product text-center col-lg-3 col-md-4 col-sm-12">
      <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><img class="two img-fluid mb-3" src="assets/images/<?php echo $row["product_image"]; ?>"></a>
         <div class="star">
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
          <i class="fas fa-star" ></i>
         </div>
         <h5 class="p-name"><?php echo $row["product_name"]; ?> </h5>
         <h4 class="p-price">$<?php echo $row["product_price"]; ?></h4>
         <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><button class="buy-btn">Buy now</button></a>
         </div>

    <?php } ?>
    


  </div>
  </section>






<?php include('layouts/footer.php'); ?>