<!DOCTYPE html>
<html>
<head>
    <title>Multi Image Upload</title>
</head>
<body>

<h2>Upload Multiple Images</h2>

<form action="s.php" method="POST" enctype="multipart/form-data">
    <!-- Select Box -->
    <label>Wish Type:</label>
    <select name="wish_group" required onchange="checkOption(this.value)">
        <option value="">-- Select --</option>
        <option value="Sinhala_Tamil_New_Year">Sinhala_Tamil_New_Year</option>
        <option value="New_year">New_year</option>
        <option value="Vesak">Vesak</option>
        <option value="Poson">Poson</option>
        <option value="Thai_Pongal">Thai Pongal</option>
        <option value="Christmas">Christmas</option>
        <option value="Valentine">Valentine</option>
        <option value="Mother">Mother's Day</option>
        <option value="Father">Father's Day</option>
    </select>
<br><br>
    <!-- Select Box -->
    <label>Select Category:</label>
    <select name="channel" required>
        <option value="" >-- Select --</option>
        <option value="All" id="opt_All" style="display: none;">All</option>
         <option value="hirutv" id="opt_hirutv" style="display: none;">Hiru TV</option>
        <option value="hirufm" id="opt_hirufm" style="display: none;">Hiru FM</option>
        <option value="shaa" id="opt_shaa" style="display: none;">Shaa FM</option>
        <option value="soorian" id="opt_sooriyan" style="display: none;">Soorian FM</option>
        <option value="sun" id="opt_sun" style="display: none;">Sun FM</option>
        <option value="gold" id="opt_gold" style="display: none;">Gold FM</option>
        <option value="son" id="opt_son" style="display: none;">For Son</option>
        <option value="daughter" id="opt_daughter" style="display: none;">For Daughter</option>
    </select>

    <br><br>

    <!-- Multiple File Upload -->
    <input type="file" name="images[]" multiple required>

    <br><br>

    <button type="submit" name="submit">Upload</button>

</form>
<script>
function checkOption(value) {
    if (value === "") {
        document.getElementById("opt_All").style.display = "none";
        document.getElementById("opt_hirutv").style.display = "none";
        document.getElementById("opt_hirufm").style.display = "none";
        document.getElementById("opt_shaa").style.display = "none";
        document.getElementById("opt_sooriyan").style.display = "none";
        document.getElementById("opt_sun").style.display = "none";
        document.getElementById("opt_gold").style.display = "none";
        document.getElementById("opt_son").style.display = "none";
        document.getElementById("opt_daughter").style.display = "none";
    }
    if (value === "Sinhala_Tamil_New_Year" || value === "Christmas") {
        document.getElementById("opt_All").style.display = "none";
        document.getElementById("opt_hirutv").style.display = "block";
        document.getElementById("opt_hirufm").style.display = "block";
        document.getElementById("opt_shaa").style.display = "block";
        document.getElementById("opt_sooriyan").style.display = "block";
        document.getElementById("opt_sun").style.display = "block";
        document.getElementById("opt_gold").style.display = "block";
        document.getElementById("opt_son").style.display = "none";
        document.getElementById("opt_daughter").style.display = "none";
    }
      if (value === "Vesak" || value === "Poson" || value == "Father") {
        document.getElementById("opt_All").style.display = "block";
        document.getElementById("opt_hirufm").style.display = "none";
        document.getElementById("opt_shaa").style.display = "none";
        document.getElementById("opt_sooriyan").style.display = "none";
        document.getElementById("opt_sun").style.display = "none";
        document.getElementById("opt_gold").style.display = "none";
        document.getElementById("opt_son").style.display = "none";
        document.getElementById("opt_daughter").style.display = "none";
    }
    
    if (value === "Mother") {
        document.getElementById("opt_All").style.display = "none";
        document.getElementById("opt_hirutv").style.display = "none";
        document.getElementById("opt_hirufm").style.display = "none";
        document.getElementById("opt_shaa").style.display = "none";
        document.getElementById("opt_sooriyan").style.display = "none";
        document.getElementById("opt_sun").style.display = "none";
        document.getElementById("opt_gold").style.display = "none";
        document.getElementById("opt_son").style.display = "block";
        document.getElementById("opt_daughter").style.display = "block";
    }

    if (value === "New_year") {
        document.getElementById("opt_hirutv").style.display = "block";
        document.getElementById("opt_All").style.display = "none";
        document.getElementById("opt_hirufm").style.display = "none";
        document.getElementById("opt_shaa").style.display = "none";
        document.getElementById("opt_sooriyan").style.display = "block";
        document.getElementById("opt_sun").style.display = "none";
        document.getElementById("opt_gold").style.display = "block";
        document.getElementById("opt_son").style.display = "none";
        document.getElementById("opt_daughter").style.display = "none";
    }
   if (value === "Thai_Pongal") {
        document.getElementById("opt_hirutv").style.display = "none";
        document.getElementById("opt_All").style.display = "none";
        document.getElementById("opt_hirufm").style.display = "none";
        document.getElementById("opt_shaa").style.display = "none";
        document.getElementById("opt_sooriyan").style.display = "block";
        document.getElementById("opt_sun").style.display = "none";
        document.getElementById("opt_gold").style.display = "none";
        document.getElementById("opt_son").style.display = "none";
        document.getElementById("opt_daughter").style.display = "none";
    }
       if (value === "Valentine") {
        document.getElementById("opt_hirutv").style.display = "block";
        document.getElementById("opt_All").style.display = "none";
        document.getElementById("opt_hirufm").style.display = "block";
        document.getElementById("opt_shaa").style.display = "none";
        document.getElementById("opt_sooriyan").style.display = "none";
        document.getElementById("opt_sun").style.display = "none";
        document.getElementById("opt_gold").style.display = "none";
        document.getElementById("opt_son").style.display = "none";
        document.getElementById("opt_daughter").style.display = "none";
    }

}
</script>
</body>
</html>