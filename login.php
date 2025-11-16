<html>
    <head>
        <title>login</title>

        <link rel="stylesheet" type="text/css" href="css/css1.css">
    </head>
    <body>
        <form method="post" action="login.php" class="form">
            <h1>Login</h1>
            <div class="textBoxdiv">
                <input type="text" placeholder="username" name="username" autocomplete="off" class="form-control">
            </div>
            <div class="textBoxdiv">
                <input type="password" placeholder="password" name="password" autocomplete="off">
            </div>
            <input type="submit" value="login" class="loginBtn" name="login_Btn">
            <div class="signup">
                Don't have an account ?
            </br>
            <a href="signup.php">Sing Up</a>
            </div>
        </form>
    </body>
</html>
<?php
    $conn = mysqli_connect("localhost","root","");
    if(isset($_POST['login_Btn'])){
        $username=$_POST['username'];
        $password=$_POST['password'];
        $sql= "SELECT * FROM websitelogin.logindetail WHERE username = '$username'";
        $result = mysqli_query($conn,$sql);
        while($row = mysqli_fetch_assoc($result)){
            $resultpassworld = $row['password'];
            if($password == $resultpassworld){
                header('Location:index1.html');
            }else{
                echo "<script>
                    alert('Login unsuccesful');
                </script>";
            }
        }
    }
?>