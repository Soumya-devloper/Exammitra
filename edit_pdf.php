<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM pdf_files WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_pdf'])){

$title = $_POST['title'];
$category = $_POST['category'];

mysqli_query($conn,"UPDATE pdf_files 
SET title='$title', category='$category'
WHERE id='$id'");

header("Location: manage_pdfs.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
<title>Edit PDF</title>
</head>

<body>

<h2>Edit PDF</h2>

<form method="POST">

<label>Title</label>
<input type="text" name="title" value="<?php echo $row['title']; ?>">

<br><br>

<label>Category</label>

<select name="category">

<option <?php if($row['category']=="Notes") echo "selected"; ?>>Notes</option>

<option <?php if($row['category']=="Previous Year Paper") echo "selected"; ?>>Previous Year Paper</option>

<option <?php if($row['category']=="Books") echo "selected"; ?>>Books</option>

</select>

<br><br>

<button type="submit" name="update_pdf">Update</button>

</form>

</body>
</html>