<?php

session_start();

if(!empty($_SESSION['cart'])){







}else{

header('location: index.php');

}

?>







<?php 

include('layouts/header.php');

?>





<!--Checkout-->

<section class="my-5 py-5">

    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Check out</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="checkout-form" action="server/place_order.php" method="POST">
            <p class="text-center" style="color: red">
            <?php if(isset($_GET['message'])){echo $_GET['message']; } ?>
            <?php if(isset($_GET['message'])){?>

                    <a href="login.php" class="btn btn-primary">Login</a>
                <?php }?>
            </p>
            <div class="form-group checkout-small-element">
                <label >Name</label>
                <input type="text" class="form-control" id="checkout-name" name="name" placeholder="name" required>
            </div>
            <div class="form-group checkout-small-element">
                <label >Email</label>
                <input type="text" class="form-control" id="checkout-email" name="Email" placeholder="Email" required>
            </div>
            <div class="form-group checkout-small-element">
                <label >Phone</label>
                <input type="tel" class="form-control" id="checkout-phone" name="phone" placeholder="phone" required>
            </div>
            <div class="form-group checkout-small-element">
                <label >City</label>
                <input type="text" class="form-control" id="checkout-city" name="city" placeholder="city" required>
            </div>
            <div class="form-group checkout-large-element">
                <label >Address</label>
                <input type="text" class="form-control" id="checkout-address" name="address" placeholder="address" required>
            </div>
            <div class="form-group checkout-btn-container">
                <p>Total Amount: <?php echo$_SESSION['total']; ?></p>
                <input type="submit" class="btn" id="checkout-btn" value="place order" name="place_order">
            </div>
    
        </form>
    </div>


</section>







<?php 

include('layouts/footer.php');

?>