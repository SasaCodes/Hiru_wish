<?php 
include "database.php";

// Get selected channel safely
//$channel = isset($_GET['channel']) ? $_GET['channel'] : '';

// Secure query

    $stmt = $conn->prepare("SELECT * FROM images  ORDER BY id DESC");
    //$stmt->bind_param("s", $channel);
    $stmt->execute();
    $result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Image Gallery</title>

<style>
body{
    font-family: Arial;
}

/* Image Grid */
.img-box{
    display:inline-block;
    margin:10px;
}

.img-box img{
    width:100%;
    max-width:220px;
    height:180px;
    object-fit:cover;
    cursor:pointer;
    border-radius:10px;
    transition:0.3s;
}

.img-box img:hover{
    transform:scale(1.05);
}

/* Modal */
#imgModal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.9);
    text-align:center;
    z-index:999;
    animation: fadeIn 0.3s;
}

#modalImg{
    max-width:90%;
    max-height:80vh;
    margin-top:50px;
    border-radius:10px;
}

.close{
    position:absolute;
    top:20px;
    right:30px;
    font-size:35px;
    color:white;
    cursor:pointer;
}

.download-btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background:#00c853;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

/* Animation */
@keyframes fadeIn{
    from{opacity:0;}
    to{opacity:1;}
}
</style>

</head>

<body>

<div class="container-fluid">

    <!-- Top Banner -->
    <div class="row">
        <img src="Asset/Images/top_banner.jpg" class="img-fluid">
    </div>

    <div class="row">
        <img src="Asset/Images/banner_event.jpg" class="img-fluid">
    </div>

    <div class="row mt-2">

        <!-- Sidebar -->
        <div class="col-md-2">
            <ul class="list-group">
            <a href="#" class="list-group-item list-group-item-action bg-warning">Our Categories</a>
            <a href="#" class="list-group-item list-group-item-action">New Year</a>
            <a href="#" class="list-group-item list-group-item-action">Sinhala & Tamil New Year</a>
            <a href="#" class="list-group-item list-group-item-action">Vesak</a>
            <a href="#" class="list-group-item list-group-item-action">Poson</a>
            <a href="#" class="list-group-item list-group-item-action">Mother's Day</a>
            <a href="#" class="list-group-item list-group-item-action">Father's Day</a>
            <a href="#" class="list-group-item list-group-item-action">Christmas</a>
            <a href="#" class="list-group-item list-group-item-action">Thai Pongal</a>
            <a href="#" class="list-group-item list-group-item-action">Valentine</a>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">

            <!-- Filters -->
            <div class="text-center mt-2">
                <a class="btn btn-dark btn-sm" href="index.php">All</a>
                <a class="btn btn-danger btn-sm" href="index.php?channel=hirufm">Hiru FM</a>
                <a class="btn btn-primary btn-sm" href="index.php?channel=shaa">Shaa FM</a>
                <a class="btn btn-warning btn-sm" href="index.php?channel=soorian">Soorian FM</a>
                <a class="btn btn-success btn-sm" href="index.php?channel=sungold">Sun Gold FM</a>
            </div>

            <hr>

            <!-- Images -->
            <div class="text-center">

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <div class="img-box">
                        <img src="uploads/<?php echo $row['file_name']; ?>" 
                            onclick="openModal(this.src)">
                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>

<!-- MODAL -->
<div id="imgModal">
    <span class="close" onclick="closeModal()">&times;</span>
    <img id="modalImg">
    <br>
    <a id="downloadBtn" class="download-btn" download>Download</a>
</div>

<!-- SCRIPT -->
<script>
function openModal(src){
    document.getElementById("imgModal").style.display = "block";
    document.getElementById("modalImg").src = src;
    document.getElementById("downloadBtn").href = src;
}

function closeModal(){
    document.getElementById("imgModal").style.display = "none";
}

// Close when clicking outside
window.onclick = function(event) {
    let modal = document.getElementById("imgModal");
    if (event.target == modal) {
        modal.style.display = "none";
    }
}
</script>

</body>
</html>