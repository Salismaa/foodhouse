<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$conn = mysqli_connect("localhost","root","","foodhouse");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>