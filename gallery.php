<?php
include "database.php";

// Get selected channel
$channel = isset($_GET['channel']) ? $_GET['channel'] : '';

// Query
if($channel != ''){
    $sql = "SELECT * FROM images WHERE channel='$channel' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM images ORDER BY id DESC";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
</head>
<body>

<h2>Image Gallery</h2>

<!-- Filter Buttons -->
<a href="gallery.php">All</a> |
<a href="gallery.php?channel=hirufm">Hiru FM</a> |
<a href="gallery.php?channel=shaa">Shaa FM</a> |
<a href="gallery.php?channel=soorian">Soorian FM</a> |
<a href="gallery.php?channel=sungold">Sun Gold FM</a>

<hr>

<!-- Images -->
<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <div style="display:inline-block; margin:10px; text-align:center;">
        <p><?php echo $row['channel']; ?></p>
        <img src="uploads/<?php echo $row['channel']; ?>/<?php echo $row['file_name']; ?>" width="150">
    </div>

<?php } ?>

</body>
</html>