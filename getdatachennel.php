<?php

$con = mysqli_connect('localhost','root','','hiru_wishes');

$channel = $_GET['q'];
$wish_group = $_GET['wish_group'];

$stmt = $con->prepare("SELECT * FROM images WHERE channel = ? AND  wish_group = ?");
$stmt->bind_param("ss", $channel,$wish_group);

$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc())
    {
     echo "<div class='img-box'>";
        echo "<img src='".$row['file_path']."' width='150' onclick='openModal(this.src)'>";
        echo "</div>";
        echo "</div>";
        }
 
    
$stmt->close();
$con->close();

?>