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
    <title>Exam Mitra</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="u_dashboard.css">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="topbar">
        <div class="logo-text">
            <img src="photos/Em logo.png" class="logo">
        <p>How can I help You ?</p>
        </div>
    <h1 class="title">Exam mitra</h1>

    <a class="logout" href="logout.php">Logout</a>

</div>

<div class="main">
  
    <div class="menu">

        <a href="pyq.php" class="menu-item">
            <div class="arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <span>previous year question</span>
        </a>

        <a href="books.php" class="menu-item">
            <div class="arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <span>books section</span>
        </a>

        <a href="notes.php" class="menu-item">
            <div class="arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <span>class notes</span>
        </a>

        <a href="scholarship.php" class="menu-item">
            <div class="arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <span>scholarship</span>
        </a>

        <a href="sgpatopercentage.php" class="menu-item">
            <div class="arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <span>sgpa to percentage calculator</span>
        </a>
        <a href="syllabus.php" class="menu-item">
            <div class="arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <span>Syllabus Section</span>
        </a>
         
    </div>
    
<div class="robot">
        <img src="photos/bot-gif.gif">
    </div>
     

    

</div>


</body>
</html>