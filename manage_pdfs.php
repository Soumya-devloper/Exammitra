<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

if(!isset($_SESSION['admin_name'])){
    header("Location: index.php");
    exit();
}

/* DELETE PDF */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    $result = mysqli_query($conn,"SELECT * FROM pdf_files WHERE id='$id'");
    $row = mysqli_fetch_assoc($result);

    unlink($row['file_path']); // delete file from folder

    mysqli_query($conn,"DELETE FROM pdf_files WHERE id='$id'");

    header("Location: manage_pdfs.php");
}

/* FETCH ALL PDF */
$result = mysqli_query($conn,"SELECT * FROM pdf_files ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage PDFs</title>
<link rel="icon" type="image/png" href="photos/Favicon1.png">
<link rel="stylesheet" href="manage_pdfs.css">
</head>

<body>

<div class="container">
<h2>Manage Uploaded PDFs</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Title</th>
<th>Category</th>
<th>View</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>
<a href="<?php echo $row['file_path']; ?>" target="_blank">View</a>
</td>

<td>
<a href="edit_pdf.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="manage_pdfs.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this PDF?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

<br>
<a href="ad_dashboard.php">Back to Dashboard</a>

</div>

</body>
</html>