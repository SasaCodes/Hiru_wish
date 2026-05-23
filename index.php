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

<body onload="DisplayWishes('str')">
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
        <div class="col-md-2"  >
            <ul class="list-group" style="border-radius: 25px;" >
            <input type="hidden" name="wish_group" id="wish_group" > 
            <li class="list-group-item list-group-item-action bg-warning"  onclick="DisplayWishes('str')">Our Categories</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('New_Year')">New Year</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Sinhala_Tamil_New_Year')">Sinhala & Tamil New Year</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Vesak')">Vesak</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Poson')">Poson</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Mother')" id="Mothers_Day">Mother's Day</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Father')">Father's Day</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Christmas')">Christmas</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Thai_Pongal')">Thai_Pongal</li>
            <li class="list-group-item list-group-item-action" onclick="Wish_group('Valentine')">Valentine</li>
        </ul>
    </div>

        <!-- Main Content -->
        <div class="col-md-10">

            <!-- Filters -->
            <div class="text-center mt-2 ">
                <button onclick="getDataAllBtn()" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 ">All</button>
                <button onclick="SelectDisplay('hirufm')"  id="btn_hirufm" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 " >Hiru FM</button>
                <button onclick="SelectDisplay('shaa')"    id="btn_shaa"  style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 " >Shaa FM</button>
                <button onclick="SelectDisplay('sun')"     id="btn_sun" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 " >Sun FM</button>
                <button onclick="SelectDisplay('Soorian')" id="btn_sooriyan" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 ">Soorian FM</button>
                <!-- <button onclick="SelectDisplay('shaa')"    id="btn_shaa" >shaa</button> -->
                <button onclick="SelectDisplay('gold')"    id="btn_gold" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 ">Gold FM</button>
                <button onclick="SelectDisplay('HiruTV')"    id="btn_HiruTV" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 ">Hiru TV</button>
                <button onclick="SelectDisplay('son')"    id="btn_Son" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 ">From Son</button>
                <button onclick="SelectDisplay('daughter')"    id="btn_Daughter" style="background-color: #ffef96;" class="btn btn-outline-warning text-dark mt-2 "> From Daughter</button>


            </div>

            <hr>
            <div class="text-center"></div>
            <div id="txtHint"><b>Person info will be listed here.</b></div>
        </div>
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

var wish_group =" ";
let z="sss";
let category=" ";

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

//onload 
function DisplayWishes(str){
    category="index";
    if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  } 
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
    }
  }
  xmlhttp.open("GET","Display_Wishes.php?q="+str,true);
  xmlhttp.send();

  document.getElementById("btn_hirufm").style.display = "none";
  document.getElementById("btn_shaa").style.display = "none";
  document.getElementById("btn_sun").style.display = "none";
  document.getElementById("btn_sooriyan").style.display = "none";
  document.getElementById("btn_shaa").style.display = "none";
  document.getElementById("btn_gold").style.display = "none";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";

}

function Wish_group(str){

    wish_group=str;
    category=wish_group;

    if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  } 
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
      //alert(this.responseText);
    }
  }
  xmlhttp.open("GET","upload.php?q="+str,true);
  xmlhttp.send();

 if(wish_group=="Sinhala_Tamil_New_Year" || wish_group=="Christmas"){
    document.getElementById("btn_hirufm").style.display = "inline";
    document.getElementById("btn_shaa").style.display = "inline";
    document.getElementById("btn_sun").style.display = "inline";
    document.getElementById("btn_sooriyan").style.display = "inline";
    document.getElementById("btn_shaa").style.display = "inline";
    document.getElementById("btn_gold").style.display = "inline";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";
 }

  if(wish_group=="Vesak" || wish_group=="Poson" || wish_group=="Mother" || wish_group=="Father"  ){
    document.getElementById("btn_hirufm").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_sun").style.display = "none";
    document.getElementById("btn_sooriyan").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_gold").style.display = "none";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";
 }

  if(wish_group=="Thai_Pongal"){
    document.getElementById("btn_hirufm").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_sun").style.display = "none";
    document.getElementById("btn_sooriyan").style.display = "inline";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_gold").style.display = "none";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";
 }
  if(wish_group=="Valentine"){
    document.getElementById("btn_hirufm").style.display = "inline";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_sun").style.display = "none";
    document.getElementById("btn_sooriyan").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_gold").style.display = "none";
    document.getElementById("btn_HiruTV").style.display = "inline";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";
 }
   if(wish_group=="New_Year"){
    document.getElementById("btn_hirufm").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_sun").style.display = "none";
    document.getElementById("btn_sooriyan").style.display = "inline";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_gold").style.display = "inline";
    document.getElementById("btn_HiruTV").style.display = "inline";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";
 }
   if(wish_group=="Mother"){
    document.getElementById("btn_hirufm").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_sun").style.display = "none";
    document.getElementById("btn_sooriyan").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_gold").style.display = "none";
    document.getElementById("btn_HiruTV").style.display = "none";
    document.getElementById("btn_Son").style.display = "inline";
    document.getElementById("btn_Daughter").style.display = "inline";
 }
  if(wish_group=="Father"){
    document.getElementById("btn_hirufm").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_sun").style.display = "none";
    document.getElementById("btn_sooriyan").style.display = "none";
    document.getElementById("btn_shaa").style.display = "none";
    document.getElementById("btn_gold").style.display = "none";
    document.getElementById("btn_HiruTV").style.display = "none";
    document.getElementById("btn_Son").style.display = "none";
    document.getElementById("btn_Daughter").style.display = "none";
 }

}

function SelectDisplay(str){
   var str2=wish_group;
    
   // alert("str2 "+str2);
    if (str=="") {
    document.getElementById("txtHint").innerHTML="";
    return;
  } 
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
     // alert(this.responseText);
    }
  }
  
  xmlhttp.open("GET", "getdatachennel.php?q=" + str + "&wish_group=" + str2, true);
  xmlhttp.send();
}
function getDataAllBtn(){
  var xmlhttp=new XMLHttpRequest();
  xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
      document.getElementById("txtHint").innerHTML=this.responseText;
      //alert(this.responseText);
    }
  }
  xmlhttp.open("GET","GetDataAllBtn.php?q="+category,true);
  xmlhttp.send();

}





</script>

</body>
</html>

