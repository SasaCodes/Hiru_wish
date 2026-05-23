<?php

$con = mysqli_connect('localhost','root','','hiru_wishes');

$sql = "SELECT * FROM images";
$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) > 0){

    while($row = mysqli_fetch_assoc($result)) {
       
        echo "<div class='img-box'>";
        echo "<img src='".$row['file_path']."' width='150' onclick='openModal(this.src)'>";
        echo "</div>";
        echo "</div>";
          
    }

}

else {
    echo "No images found 😕";
}

mysqli_close($con);

?>