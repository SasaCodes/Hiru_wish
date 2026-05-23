<?php

$conn = mysqli_connect("localhost", "root", "", "hiru_wishes");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

?>