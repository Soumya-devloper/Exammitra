<?php
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

$msg = "";

/* ADD */
if(isset($_POST['add'])){
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $apply_link = $_POST['apply_link'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$image);

    mysqli_query($conn, "INSERT INTO scholarship
        (title, category, description, apply_link, image)
        VALUES ('$title','$category','$description','$apply_link','$image')");

    $msg = "Scholarship Added!";
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM scholarship WHERE id='$id'");
    header("Location: up_scholarship.php");
}

/* FETCH EDIT */
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM scholarship WHERE id='$id'");
    $edit = mysqli_fetch_assoc($result);
}

/* UPDATE */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $apply_link = $_POST['apply_link'];

    if($_FILES['image']['name'] != ""){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$image);

        mysqli_query($conn, "UPDATE scholarship SET
            title='$title',
            category='$category',
            description='$description',
            apply_link='$apply_link',
            image='$image'
            WHERE id='$id'");
    } else {
        mysqli_query($conn, "UPDATE scholarship SET
            title='$title',
            category='$category',
            description='$description',
            apply_link='$apply_link'
            WHERE id='$id'");
    }

    header("Location: up_scholarship.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Scholarships</title>
<link rel="icon" type="image/png" href="photos/Favicon1.png">
<link rel="stylesheet" href="up_scholarship.css">
</head>
<body>

<div class="container">

<h2><?php echo $edit ? "Edit Scholarship" : "Add Scholarship"; ?></h2>
<p style="color:green;"><?php echo $msg; ?></p>

<form method="POST" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?php echo $edit['id'] ?? ''; ?>">

<input type="text" name="title" placeholder="Title"
value="<?php echo $edit['title'] ?? ''; ?>" required>

<select name="category" required>
<option value="">Select Category</option>
<option value="Government"
<?php if(($edit['category'] ?? '')=="Government") echo "selected"; ?>>Government</option>

<option value="Private"
<?php if(($edit['category'] ?? '')=="Private") echo "selected"; ?>>Private</option>
</select>

<textarea name="description" required><?php echo $edit['description'] ?? ''; ?></textarea>

<input type="text" name="apply_link" placeholder="Apply Link"
value="<?php echo $edit['apply_link'] ?? ''; ?>" required>

<input type="file" name="image">

<button type="submit" name="<?php echo $edit ? 'update' : 'add'; ?>">
<?php echo $edit ? 'Update' : 'Add'; ?>
</button>
</form>

<h2>All Scholarships</h2>

<table>
<tr>
<th>ID</th>
<th>Image</th>
<th>Title</th>
<th>Category</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM scholarship ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><img src="../uploads/<?php echo $row['image']; ?>"></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['category']; ?></td>
<td>
<a class="edit" href="?edit=<?php echo $row['id']; ?>">Edit</a>
<a class="delete" href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this scholarship?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>

</div>
</body>
</html>