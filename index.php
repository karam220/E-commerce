<?php 

include('layouts/header.php');

?>

      <!--Home-->
      <section id="home">
        <div class="container">
          <h5>NEW ARRIVALS </h5>
          <h1> <span>BEST Prices</span>  This Season</h1>
          <p>Eshop offers the best products for the most affordable Prices </p>
          <a href="shop.php"><button>Shop now</button></a>
        </div>
      </section>

      <!--Brand-->
      <section id="brand" class="container">
        <div class="row">
          <img class="img-fluid col-lg-3 col-md-6 col-sm-12 " src="assets/images/brand1.jpeg">
          <img class="img-fluid col-lg-3 col-md-6 col-sm-12 " src="assets/images/brand2.jpeg">
          <img class="img-fluid col-lg-3 col-md-6 col-sm-12 " src="assets/images/brand3.jpeg">
          <img class="img-fluid col-lg-3 col-md-6 col-sm-12 " src="assets/images/brand4.jpeg">
        </div>
      </section> 
    
      <!--New-->  
      <section id="new" class="w-100">
      <div class="row p-0 m-0">
        <!--one-->
        <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
          <img class="img-fluid" src="assets/images/1.jpeg">
          <div class="details">
            <h2>Extremly Awesome Shoes</h2>
            <a href="shop.php"><button class="text-uppercase">Shop now</button></a>
          </div>
        </div>
        <!--two-->
        <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
          <img class="img-fluid" src="assets/images/2.jpeg">
          <div class="details">
            <h2> Awesome jacket</h2>
            <a href="shop.php"><button class="text-uppercase">Shop now</button></a>
          </div>
        </div>
        <!--three-->
        <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
          <img class="img-fluid" src="assets/images/3.jpeg">
          <div class="details">
            <h2>50% OFF watches</h2>
            <a href="shop.php"><button class="text-uppercase">Shop now</button></a>
          </div>
        </div>
      </div>
      </section>



      <!--Featured-->
      <section id="featured" class="my-5 pb-5">
        <div class="container text-center mt-5 py-5">
          <h3>Our Featured</h3>
          <hr>
          <p>Here you can check our featured products</p>
        </div>
        <div class="row mx-auto container-fluid">

            <?php include('server/get_featured_products.php'); ?>
            <?php while($row = $featured_products->fetch_assoc()) { ?>

          <div class="product text-center col-lg-3 col-md-4 col-sm-12">
          <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><img class="two img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>"></a>
             <div class="star">
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
             </div>
             <h5 class="p-name"><?php echo $row['product_name']; ?>  </h5>
             <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
             <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><button class="buy-btn">Buy now</button></a>
          </div>
          
           <?php }  ?>
       
      </div>
      </section>

      <!--banner-->
      <section id="banner" class="my-5 py-5">
        <div class="container">
          <h4>MID SEASON'S SALE</h4>
          <h1>Winter Collection <br>UP to 30% OFF</h1>
          <button class="text-uppercase">Shop now</button>
        </div>
      </section>


      <!--clothes-->
      <section id="featured" class="my-5 ">
        <div class="container text-center mt-5 py-5">
          <h3>Coats & Jackets</h3>
          <hr>
          <p>Here you can check our amazing Coats</p>
        </div>
        <div class="row mx-auto container-fluid">

              <?php include('server/get_coats.php'); ?>
              <?php while($row=$coats_products->fetch_assoc()){ ?>

          <div class="product text-center col-lg-3 col-md-4 col-sm-12">
          <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><img class="two img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>"></a>     
          
             <div class="star">
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
             </div>
             <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
             <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
             <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><button class="buy-btn">Buy now</button></a>     
          </div>
          
         <?php }?>
       
      </div>
      </section>

      <!--Shoes-->
      <section id="featured" class="my-5 ">
      <div class="container text-center mt-5 py-5">
          <h3>Footwear & Shoes</h3>
          <hr>
          <p>Add Some Preformance !</p>
        </div>
        <div class="row mx-auto container-fluid">

        <?php include('server/get_shoes.php'); ?>
        <?php while($row = $shoes_products->fetch_assoc()) { ?>

          <div class="product text-center col-lg-3 col-md-4 col-sm-12">
          <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><img class="two img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>"></a>   
             <div class="star">
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
             </div>
             <h5 class="p-name"><?php echo $row['product_name']; ?> </h5>
             <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
             <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><button class="buy-btn">Buy now</button></a>     
          </div>
         
          <?php }?>

      
      </div>
      <!--Wahtches-->
      <section id="featured" class="my-5 ">
        <div class="container text-center mt-5 py-5">
          <h3>watches</h3>
          <hr>
          <p>Check Our Unique Watches Collection !</p>
        </div>
        <div class="row mx-auto container-fluid">

        <?php include('server/get_watches.php'); ?>
        <?php while($row = $watches_products->fetch_assoc()) { ?>

          <div class="product text-center col-lg-3 col-md-4 col-sm-12">
          <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><img class="two img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>"></a>  
             <div class="star">
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
              <i class="fas fa-star" ></i>
             </div>
             <h5 class="p-name"><?php echo $row['product_name']; ?> </h5>
             <h4 class="p-price">$<?php echo $row['product_price']; ?></h4>
             <a href=<?php echo "single_prod.php?product_id=" . $row['product_id'];?>><button class="buy-btn">Buy now</button></a>     
          </div>
        
          <?php }?>

       
      </div>


  <?php 

include('layouts/footer.php');

?>