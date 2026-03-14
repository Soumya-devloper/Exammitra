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

<?php
session_start();
$conn = mysqli_connect("localhost","root","","exammitra_db");

if(!isset($_SESSION['admin_name'])){
    header("Location: admin.php");
    exit();
}

/* DELETE ADMIN */
if(isset($_GET['delete'])){
    $email = $_GET['delete'];

    mysqli_query($conn,"DELETE FROM admin_user WHERE email='$email'");

    header("Location: ma_admin.php");
}


/* UPDATE ADMIN */
if(isset($_POST['update_admin'])){

    $old_email = $_POST['old_email'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn,"UPDATE admin_user 
    SET name='$name', email='$email'
    WHERE email='$old_email'");

    header("Location: ma_admin.php");
}

?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
<title>Manage Admin</title>

<style>

body{
font-family: Arial;
background:#f5f5f5;
padding:40px;
}

table{
width:80%;
margin:auto;
background:white;
border-collapse:collapse;
}

th,td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#333;
color:white;
}

input{
padding:5px;
}

a{
color:red;
text-decoration:none;
}
#back{
    color:green;
}
</style>

</head>

<body>

<h2 style="text-align:center;">Manage Admin</h2>

<table>

<tr>
<th>Email</th>
<th>Name</th>
<th>Update</th>
<th>Delete</th>
</tr>


<?php

$result = mysqli_query($conn,"SELECT * FROM admin_user");

while($row = mysqli_fetch_assoc($result)){

?>

<tr>

<form method="post">

<td>
<input type="email" name="email" value="<?php echo $row['email']; ?>">
</td>

<td>
<input type="text" name="name" value="<?php echo $row['name']; ?>">
</td>

<td>
<input type="hidden" name="old_email" value="<?php echo $row['email']; ?>">
<input type="submit" name="update_admin" value="Update">
</td>

<td>
<a href="ma_admin.php?delete=<?php echo $row['email']; ?>"
onclick="return confirm('Delete this admin?')">Delete</a>
</td>

</form>

</tr>

<?php
}
?>

</table>
<br>
<br>
<center>
<a id ="back"href="ad_dashboard.php">Back to dashboard</a>
</center>


</body>
</html>
