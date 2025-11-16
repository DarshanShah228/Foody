<?php
include 'connect.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $contact=$_POST['contact'];
    $email=$_POST['email'];
    $address=$_POST['address'];

    $sql="insert into `burger`(name,contact,email,address) values('$name','$contact','$email','$address')";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo "Data inserted successfully";
    }else{
        die(mysqli_error($conn));
    }
}


?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title></title>

    <!-- bootstrap link -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- fa-fa icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" type="text/css" href="css/css.css">
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-info">
        <!-- Brand/logo -->
        <a class="navbar-brand" href="index1.html">
        <p style="color: black; font-size: 25px;"><b>Foody</b></p>
        </a>
        <!-- Toggler/collapsibe Button -->
           <button class="navbar-toggler bg-dark" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
              <i class="fa fa-bars bg-light" aria-hidden="true"></i>
            </button>
        
        <!-- Links -->
        <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav ml-auto">
                  <li class="nav-item">
                    <a class="nav-link" href="index1.html">HOME</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="menu.html">MENU</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#">CONTACT</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="login.php">LOGIN</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="signup.php">SINGUP</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="logout.php">LOGOUT</a>
                  </li>
            </ul>
      </div>
      </nav>


    <section class="sd">
        <div class="container">
            
            <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

            <form action="#" class="order" method="post">
                <fieldset>
                    <legend>Selected Food</legend>

                    <div class="food-menu-img">
                        <img src="pic/menu-burger.jpg" alt="Italian Burger" class="img-responsive img-curve">
                    </div>
    
                    <div class="food-menu-desc">
                        <h3>Italian Burger</h3>
                        <i class="fa fa-inr food-price" aria-hidden="true">399</i>

                        <div class="order-label">Quantity</div>
                        <input type="number" name="qty" class="input-responsive" value="1" required>
                        
                    </div>

                </fieldset>
                
                <fieldset>
                    <legend>Delivery Details</legend>
                    <div class="order-label">Full Name</div>
                    <input type="text" name="name" placeholder="E.g. Vijay Thapa" class="input-responsive" required>

                    <div class="order-label">Phone Number</div>
                    <input type="tel" name="contact" placeholder="E.g. 9843xxxxxx" class="input-responsive" required>

                    <div class="order-label">Email</div>
                    <input type="email" name="email" placeholder="E.g. hi@vijaythapa.com" class="input-responsive" required>

                    <div class="order-label">Address</div>
                    <textarea name="address" rows="10" placeholder="E.g. Street, City, Country" class="input-responsive" required></textarea>

                    <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
                </fieldset>

            </form>

        </div>
    </section>

</body>
</html>