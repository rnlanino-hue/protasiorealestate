<?php
$conn = mysqli_connect("localhost","root","","protasio_real_estate");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}
?>