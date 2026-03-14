<?php
session_start();
$conn = mysqli_connect("localhost","root","","exammitra_db");

if(!isset($_SESSION['admin_name'])){
    header("Location:index.php");
    exit();
}

$msg = "";

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM syllabus WHERE id='$id'");
    $msg="Syllabus deleted successfully";
}

/* EDIT DATA FETCH */
$editData = null;

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = mysqli_query($conn,"SELECT * FROM syllabus WHERE id='$id'");
    $editData = mysqli_fetch_assoc($result);
}

/* UPDATE */
if(isset($_POST['update'])){

$id = $_POST['id'];
$course = $_POST['course'];
$title = $_POST['title'];

mysqli_query($conn,"UPDATE syllabus SET course='$course',title='$title' WHERE id='$id'");

$msg="Syllabus updated successfully";
}

/* UPLOAD */
if(isset($_POST['upload'])){

$course = $_POST['course'];
$title = $_POST['title'];

$file = $_FILES['file'];
$name = $file['name'];
$tmp = $file['tmp_name'];

$ext = strtolower(pathinfo($name,PATHINFO_EXTENSION));

if($ext=="pdf"){

$newname = uniqid().".pdf";
$path = "uploads/syllabus/".$newname;

if(move_uploaded_file($tmp,$path)){

mysqli_query($conn,"INSERT INTO syllabus(course,title,file_path)
VALUES('$course','$title','$path')");

$msg="Syllabus uploaded successfully";

}else{
$msg="Upload failed";
}

}else{
$msg="Only PDF allowed";
}

}

$result = mysqli_query($conn,"SELECT * FROM syllabus ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Syllabus</title>
<link rel="stylesheet" href="manage_syllabus.css">
<link rel="icon" type="image/png" href="photos/Favicon1.png">
</head>

<body>

<div class="container">

<h2>Manage Syllabus</h2>

<?php if($msg){ echo "<p class='msg'>$msg</p>"; } ?>

<!-- Upload / Edit Form -->

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

<label>Course</label>

<select name="course" required>

<option value="">Select Course</option>

<option value="BCA"
<?php if(($editData['course'] ?? '')=="BCA") echo "selected"; ?>>
BCA
</option>

<option value="MCA"
<?php if(($editData['course'] ?? '')=="MCA") echo "selected"; ?>>
MCA
</option>

<option value="MCA Entrance"
<?php if(($editData['course'] ?? '')=="MCA Entrance") echo "selected"; ?>>
MCA Entrance
</option>

</select>

<label>Title</label>

<input type="text" name="title"
value="<?php echo $editData['title'] ?? ''; ?>" required>

<?php if(!$editData){ ?>

<label>Upload PDF</label>
<input type="file" name="file" required>

<button type="submit" name="upload">Upload Syllabus</button>

<?php } else { ?>

<button type="submit" name="update">Update Syllabus</button>

<?php } ?>

</form>

<hr>

<!-- Syllabus Table -->

<table>

<tr>
<th>ID</th>
<th>Course</th>
<th>Title</th>
<th>View</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['title']; ?></td>

<td>
<a href="<?php echo $row['file_path']; ?>" target="" class="view">View</a>
</td>

<td>

<a href="?edit=<?php echo $row['id']; ?>" class="edit">Edit</a>

<a href="?delete=<?php echo $row['id']; ?>" 
class="delete"
onclick="return confirm('Delete this syllabus?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<br>
<a href="ad_dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>
