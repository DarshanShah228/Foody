<?php

$conn = mysqli_connect("localhost","root","","websitelogin");


if(! $conn){
    die(mysqli_error($conn));
}

?>