<?php
session_start();
include('server/connection.php');

// Check if the register form is submitted
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirmPassword'];

    // Validate password
    if ($password !== $confirm_password) {
        header('Location: register.php?error=Passwords do not match');
        exit();
    }
    if (strlen($password) < 6) {
        header('Location: register.php?error=Password must be at least 6 characters');
        exit();
    }

    // Check if email already exists
    $stmt1 = $conn->prepare("SELECT COUNT(*) FROM users WHERE user_email = ?");
    if (!$stmt1) {
        die("Query preparation failed: " . $conn->error);
    }

    $stmt1->bind_param('s', $email);
    $stmt1->execute();
    $stmt1->store_result();
    $stmt1->bind_result($num_rows);
    $stmt1->fetch();


    if ($num_rows > 0) {
        header('Location: register.php?error=User with this email already exists');
        exit();
    }

    // Secure password hashing
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database
    $stmt2 = $conn->prepare("INSERT INTO users (user_name, user_email, user_password) VALUES (?, ?, ?)");
    if (!$stmt2) {
        die("Query preparation failed: " . $conn->error);
    }

    $stmt2->bind_param('sss', $name, $email, $hashed_password);
    if ($stmt2->execute()) {
        $user_id = $stmt->insert_id;
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $name;
        $_SESSION['logged_in'] = true;
        header('Location: account.php?register_seccess=You registered successfully');
        exit();
    } else {
        header('Location: register.php?error=Could not create an account at the moment');
        exit();
    }

    $stmt2->close();
}
?>




<?php include('layouts/header.php'); ?>



<!--register-->

    <section class="my-5 py-5">

        <div class="container text-center mt-3 pt-5">
            <h2 class="form-weight-bold">Register</h2>
            <hr class="mx-auto">
        </div>
        <div class="mx-auto container">
            <form id="register-form" method="POST" action="register.php">
                <p style="color: red;"><?php if(isset($_GET['error'])){ echo $_GET['error']; }?> </p>
                <div class="form-group">
                    <label >Name</label>
                    <input type="text" class="form-control" id="register-name" name="name" placeholder="Name" required>
                </div>
                <div class="form-group">
                    <label >Email</label>
                    <input type="text" class="form-control" id="register-email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <label >Password</label>
                    <input type="password" class="form-control" id="register-password" name="password" placeholder="Password" required>
                </div>
                <div class="form-group">
                    <label >Confirm Password</label>
                    <input type="password" class="form-control" id="register-confirm-password" name="confirmPassword" placeholder="ConfirmPassword" required>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn" id="register-btn" name="register" value="Register">
                </div>
                <div class="form-group">
                    <a id="login-url" href="login.php" class="btn">Do You Have An Account? Login</a>
                </div>
            </form>
        </div>


    </section>








<!--Fotter-->
  <footer class="mt-5 py-5">
    <div class="row container mx-auto pt-5">
      <div class="footer-one col-lg-3 col-md-6 col-sm-12">
        <img class="logo" src="assets/images/logo.jpeg">
        <p class="pt-3">We Provide The Best Products For The Most Affordable Prices</p>
      </div>
      <div class="footer-one col-lg-3 col-md-6 col-sm-12">
        <h5 class="pd-2">Featured </h5>
        <ul class="text-uppercase">
          <li><a href="#">men</a></li>
          <li><a href="#">women</a></li>
          <li><a href="#">boys</a></li>
          <li><a href="#">girls</a></li>
          <li><a href="#">new arrivles</a></li>
          <li><a href="#">clothes</a></li>
        </ul>
        </div>
        <div class="footer-one col-lg-3 col-md-6 col-sm-12">
          <h5 class="pd-2" >Contact us!</h5>
          <div>
            <h6 class="text-uppercase">Adress</h6>
            <p>1234 Street Name , City</p>
          </div>
          <div>
            <h6 class="text-uppercase">Phone</h6>
            <p>01234578964</p>
          </div>
          <div>
            <h6 class="text-uppercase">E-mail</h6>
            <p>info@gmail.com</p>
          </div>
        </div>
        <div class="footer-one col-lg-3 col-md-6 col-sm-12">
          <h5 class="pb-2">Instgram</h5>
          <div class="row">
            <img src="assets/images/footer1.jpeg " class="img-fluid w-25 h-100 m-2">
            <img src="assets/images/footer2.jpeg " class="img-fluid w-25 h-100 m-2">
            <img src="assets/images/footer3.jpeg " class="img-fluid w-25 h-100 m-2">
            <img src="assets/images/footer4.jpeg " class="img-fluid w-25 h-100 m-2">
            <img src="assets/images/footer5.jpeg " class="img-fluid w-25 h-100 m-2">
          </div>
        </div>
    </div>
    <div class="copyright mt-5">
      <div class=" row container mx-auto"> 
        <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
          <img src="assets/images/payment.jpeg">
        </div>
        <div class="col-lg-3 col-md-5 col-sm-12 mb-4 text-nowrap mb-2">
          <p> ECommerce @2025 All Right Reserved </p>
        </div>
        <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </footer>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>