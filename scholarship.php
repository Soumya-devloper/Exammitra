<?php
session_start();

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
<title>Scholarship Portal</title>
<link rel="stylesheet" href="scholarship.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="main-container">

    <h1 class="title">🎓 Scholarship Portal</h1>

    <div class="category-buttons">
        <a href="?category=Government" class="btn">Government Scholarships</a>
        <a href="?category=Private" class="btn">Private Scholarships</a>
    </div>

    <div class="card-container">

    <?php
    $conn = mysqli_connect("localhost", "root", "", "exammitra_db");
    if(isset($_GET['category'])){
        $category = $_GET['category'];
        $result = mysqli_query($conn, "SELECT * FROM scholarship WHERE category='$category'");

        while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="card">
            <div class="img-box">
                <img src="uploads/<?php echo $row['image']; ?>">
            </div>

            <div class="content">
                <h3><?php echo $row['title']; ?></h3>
                <p><?php echo $row['description']; ?></p>
                <a href="<?php echo $row['apply_link']; ?>" target="_blank" class="apply-btn">
                    Apply Now →
                </a>
            </div>
        </div>
    <?php }} ?>

    </div>
</div>

</body>
</html>