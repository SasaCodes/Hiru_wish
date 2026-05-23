<?php

$con = mysqli_connect('localhost','root','','hiru_wishes');

$category = $_GET['q'];

if($category=="index"){
    $stmt = $con->prepare("SELECT * FROM images");
    //$stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        echo "<div class='img-box'>";
            echo "<img src='".$row['file_path']."' width='150' onclick='openModal(this.src)'>";
            echo "</div>";
            echo "</div>";
}}
else{
    $stmt = $con->prepare("SELECT * FROM images WHERE wish_group = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()){
        echo "<div class='img-box'>";
            echo "<img src='".$row['file_path']."' width='150' onclick='openModal(this.src)'>";
            echo "</div>";
            echo "</div>";
}
}

$stmt->close();
$con->close();

?>