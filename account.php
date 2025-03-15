<?php


session_start();

include('server/connection.php');

if(!isset($_SESSION['logged_in'])){
header('location: login.php');
exit ; 
}

if(isset($_GET['logout'])){
  if(isset($_SESSION['logged_in'])){
    unset($_SESSION['logged_in']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
    header('location: login.php');
    exit;

  }

}

if(isset($_POST['change_password'])){

  $password = $_POST['password'];
  $confirm_password = $_POST['confirmpassword']; // Fixed variable name
  $user_email = $_SESSION['user_email'];

  // Validate password
  if ($password !== $confirm_password) {
      header('Location: account.php?error=Passwords do not match');
      exit();
  } else if(strlen($password) < 6) {
      header('Location: account.php?error=Password must be at least 6 characters');
      exit();
  } else {
      // Hash the password before storing
      $hashed_password = password_hash($password, PASSWORD_BCRYPT);

      $stmt = $conn->prepare("UPDATE users SET user_password = ? WHERE user_email = ?");
      $stmt->bind_param('ss', $hashed_password, $user_email);

      if($stmt->execute()){
          header('location: account.php?message=Password has been updated successfully');
          exit();
      } else {
          header('location: account.php?error=Could not update password');
          exit();
      }
  }
}



//get orders

if(isset($_SESSION['logged_in'])){

  $user_id = $_SESSION['user_id'];

  $stmt =  $conn -> prepare("SELECT * FROM orders WHERE user_id=?");

  $stmt->bind_param('i',$user_id);

  $stmt->execute();

   $orders = $stmt -> get_result(); //[]



}




?>





<?php 

include('layouts/header.php');

?>

<!--Account-->

    <section class="my-5 py-5">

       <div class="container row mx-auto">
        <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
        <p class="text-center" style="color: green;"> <?php if(isset($_GET['register_success'])) {echo $_GET['register_success'];} ?></p>
        <p class="text-center" style="color: green;"> <?php if(isset($_GET['login_success'])) {echo $_GET['login_success'];} ?></p>
            <h3 class="font-weight-bold">Account info</h3>
            <hr class="mx-auto">
            <div class="account-info">
                <p>Name:<span>  <?php if(isset($_SESSION['user_name'])){echo $_SESSION['user_name'];} ?></span></p>
                <p>Email:<span>  <?php if(isset($_SESSION['user_email'])){echo $_SESSION['user_email'];} ?></span></p>
                <p><a href="#orders" id="orders-btn">Your orders</a></p>
                <p><a href="account.php?logout=1" id="logout-btn">Logout</a></p>
            </div>
        </div>

        <div class="col-lg-6 col-md-12 col-sm-12">
            <form id="account-form" method="POST" action="account.php">
              <p class="text-center" style="color: red;"> <?php if(isset($_GET['error'])) {echo $_GET['error'];} ?></p>
              <p class="text-center" style="color: green;"> <?php if(isset($_GET['message'])) {echo $_GET['message'];} ?></p>
                <h3>Change Password</h3>
                <hr class="mx-auto">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" id="account-password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" class="form-control" name="confirmpassword" id="account-password-confirm" placeholder="password" required>
                </div>
                <div class="form-group">
                    <input type="submit" value="Change Password" name="change_password" class="btn" id="change-pass-btn">
                </div>
            </form>
        </div>
       
        </div>
    </section>





    <!--Orders-->

    <section id="orders" class="orders container my-5 py-3">
        <div class="container mt-2">
            <h2 class="font-weight-bolde text-center">Your Orders</h2>
            <hr class="mx-auto">
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>order id</th>
                <th>order cost</th>
                <th>order status</th>
                <th>Date</th>
                <th>order details</th>
            </tr>

              <?php while($row = $orders->fetch_assoc()){ ?>

                  <tr>

                        <td>
                           <!--  <div >
                                 <img src="assets/images/featured1.jpeg"> 
                                <div>
                                    <p class="mt-3"> <?php echo $row['order_id'];?> </p>
                                </div>
                            </div> -->
                            <span><?php echo $row['order_id']; ?></span>
                        </td>

                        <td>
                          <span><?php echo $row['order_cost']; ?></span>
                        </td>
                        <td>
                          <span><?php echo $row['order_status']; ?></span>
                        </td>
                        <td>
                          <span><?php echo $row['order_date']; ?></span>
                        </td>
                        <td>
                          <form method="POST" action="order_details.php">
                            <input type="hidden" value="<?php echo $row['order_status']; ?>" name="order_status">
                            <input type="hidden" value="<?php echo $row['order_id']; ?>" name="order_id">
                            <input class="btn order-details-btn" name="order_details_btn" type="submit" value="details">
                          </form>
                        </td>
                      
                        

                    </tr> 

                  <?php } ?>
            
           </table>     

    </section>







    <?php 

include('layouts/footer.php');

?>