<?php
session_start();
$conn = mysqli_connect("localhost","root","","exammitra_db");

if(!isset($_SESSION['user_email'])){
header("Location: login.php");
exit();
}

$result = mysqli_query($conn,"SELECT * FROM syllabus ORDER BY upload_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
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
<title>Syllabus</title>
<link rel="stylesheet" href="syllabus.css">
<link rel="icon" type="image/png" href="photos/Favicon1.png">
</head>

<body>

<div class="container">

<h2>Course Syllabus</h2>

<table>

<tr>
<th>Course</th>
<th>Title</th>
<th>View</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['title']; ?></td>
<td>
<a href="<?php echo $row['file_path']; ?>" target="" class="btn">View</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>
