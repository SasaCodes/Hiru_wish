<?php

$q = mysqli_real_escape_string(mysqli_connect('localhost','root','','hiru_wishes'), $_GET['q']);

$con = mysqli_connect('localhost','root','','hiru_wishes');
if (!$con) {
  die('Connection failed: ' . mysqli_connect_error());
}

$sql = "SELECT * FROM images WHERE wish_group = '$q'";
$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)) 
        {
      
        echo "<div class='img-box'>";
        echo "<img src='".$row['file_path']."' width='150' onclick='openModal(this.src)'>";
        echo "</div>";
        }
}
else {
    echo "No images found 😕";
}
mysqli_close($con);

?>