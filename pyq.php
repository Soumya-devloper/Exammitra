<?php
$conn = mysqli_connect("localhost","root","","exammitra_db");

$sql = "SELECT * FROM pdf_files WHERE category='Previous Year Paper' ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>PYQS</title>
<link rel="stylesheet" href="documents.css">
<link rel="icon" type="image/png" href="photos/Favicon1.png">
</head>

<body>
    <script>//to disable right click

document.addEventListener("contextmenu", function(e){
e.preventDefault();
});

document.onkeydown = function(e) {

if(e.keyCode == 123) {
return false;
}

if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
return false;
}

if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
return false;
}

if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
return false;
}

}

</script>


<div class="container">

<h2>PYQS SECTION</h2>

<div class="pdf-grid">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="pdf-card">

<h3><?php echo $row['title']; ?></h3>

<div class="buttons">
<a href="<?php echo $row['file_path']; ?>" target="">View</a>

</div>

</div>

<?php } ?>

</div>
</div>

</body>
</html>