<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

// Redirect if admin not logged in
if(!isset($_SESSION['admin_name'])){
    header("Location: index.php");
    exit();
}

$msg = "";

if(isset($_POST['upload_pdf'])){
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $file = $_FILES['pdf_file'];

    $fileName = $file['name'];
    $fileTmp = $file['tmp_name'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['pdf'];

    if(in_array($fileExt, $allowed)){
        $newFileName = uniqid('pdf_', true) . "." . $fileExt;
        $uploadPath = "uploads/" . $newFileName;

        if(move_uploaded_file($fileTmp, $uploadPath)){
            $sql = "INSERT INTO pdf_files (title, category, file_path) VALUES ('$title', '$category', '$uploadPath')";
            if(mysqli_query($conn, $sql)){
                $msg = "PDF uploaded successfully!";
            } else {
                $msg = "Database error!";
            }
        } else {
            $msg = "Failed to upload file!";
        }
    } else {
        $msg = "Only PDF files are allowed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload PDF</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <link rel="stylesheet" href="upload_pdf.css">
</head>
<body>
    <div class="container">
        <h2>Upload PDF <= 40mb</h2>

        <?php if($msg): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label for="title">PDF Title</label>
            <input type="text" name="title" id="title" required>

            <label for="category">Category</label>
            <select name="category" id="category" required>
                <option value="">Select Category</option>
                <option value="Notes">Notes</option>
                <option value="Previous Year Paper">Previous Year Paper</option>
                <option value="Books">Books</option>
            </select>

            <label for="pdf_file">Select PDF</label>
            <input type="file" name="pdf_file" id="pdf_file" accept="application/pdf" required>

            <button type="submit" name="upload_pdf">Upload PDF</button>
        </form>
        <br>
       <a href="ad_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>