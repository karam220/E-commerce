<?php 

session_start();

function calculateTotalCart(){
    $total_price = 0;
    $total_quantity = 0;
    if(isset($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key => $value){
            $price = $value['product_price'];
            $quantity = $value['product_quantity'];

            $total_price += ($price * $quantity);
            $total_quantity = $quantity + $total_quantity;
        }
    }
    $_SESSION['total'] = $total_price;
    $_SESSION['quantity'] = $total_quantity;
}

if(isset($_POST['add_to_cart'])){
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = []; // Initialize cart if not set
    }

    $product_id = $_POST['product_id'];

    if(!isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id] = [
            'product_id' => $_POST['product_id'],
            'product_name' => $_POST['product_name'],
            'product_price' => $_POST['product_price'],
            'product_image' => $_POST['product_image'],
            'product_quantity' => $_POST['product_quantity'],
        ];
    } else {
        echo '<script>alert("Product has already been added to the cart")</script>';
    }

    calculateTotalCart();
}

else if(isset($_POST['remove_product'])){
    $product_id = $_POST['product_id'];
    
    if(isset($_SESSION['cart'][$product_id])){
        unset($_SESSION['cart'][$product_id]);
    }

    calculateTotalCart();
}

else if(isset($_POST['edit_quantity'])){
    $product_id = $_POST['product_id'];
    $product_quantity = $_POST['product_quantity'];

    if(isset($_SESSION['cart'][$product_id])){
        $_SESSION['cart'][$product_id]['product_quantity'] = $product_quantity;
    }

    calculateTotalCart();
}

?>



<?php 

include('layouts/header.php');

?>


<!--cart-->

    <section class="cart container my-5 py-5">
        <div class="container mt-5">
            <h2 class="font-weight-bolde">Your Cart</h2>
            <hr>
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

              <?php foreach($_SESSION['cart'] as $key => $value){ ?>

            <tr>
                <td>
                    <div class="product-info">
                        <img src="assets/images/<?php echo $value['product_image']; ?>">
                        <div>
                            <p><?php echo $value['product_name']; ?></p>
                            <small><span>$</span><?php echo $value['product_price']; ?></small>
                            <br>
                            <form method="POST" action="cart.php">
                              <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>">
                              <input type="submit" name="remove_product" class="remove-btn" value="remove">
                            </form>
                        </div>
                    </div>
                </td>
                <td>
                    <form method="POST" action="cart.php">
                      <input type="hidden" name="product_id" value="<?php echo $value['product_id'];?>">
                      <input type="number" name="product_quantity" value="<?php echo $value['product_quantity']; ?>">
                      <input type="submit" class="edit-btn" value="edit" name="edit_quantity">
                    </form>
                </td>
                <td>
                    <span>$</span>
                    <span class="product-price"><?php echo $value['product_quantity'] * $value['product_price']; ?></span>
                </td>
            </tr>


            <?php } ?>


        </table>

        <div class="cart-total">
        <table>

            <!-- <tr>
                <td>Subtotal</td>
                <td>$120</td>
            </tr> -->
            <tr>
                <td>Total</td>
                <td>$ <?php echo $_SESSION['total']; ?></td>
            </tr>

        </table>
        </div>


        <div class="checkout-container">
          <form action="checkout.php" method="POST">
            <input type="submit" class="btn-checkout btn" name="checkout" value="Checkout">
          </form>
        </div>




    </section>












<?php 

include('layouts/footer.php');

?>