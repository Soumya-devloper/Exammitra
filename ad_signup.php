<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link rel="icon" type="image/png" href="photos/Favicon1.png">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Signup</title>
<link rel="stylesheet" href="login.css">
</head>

<body>

<?php
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

if(isset($_POST['signup'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Encrypt password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT * FROM admin_user WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already registered');</script>";
    }
    else{

        $insert = mysqli_query($conn, 
        "INSERT INTO admin_user(name,email,password) 
        VALUES('$name','$email','$hashed_password')");

        if($insert){
            echo "<script>alert('Admin Registered Successfully');</script>";
            echo "<script>window.location='admin.php';</script>";
        }
        else{
            echo "<script>alert('Error while registering');</script>";
        }
    }
}
?>
<br>
<div class="login-text-form">

<div class="text">
<h1>Register new Admin</h1>
<br>
<p>Create Admin Account</p>
</div>

<div class="form">
<div class="form-login">

<form method="post">

<input type="text" name="name" placeholder="Full Name" required>
<br>

<input type="email" name="email" placeholder="Email" required>
<br>

<input type="password" name="password" placeholder="Password" required>
<br>

<input id="login-submit" type="submit" name="signup" value="Register">

<br>

<center>
<a href="ad_dashboard.php">Back to dashboard</a>
</center>

</form>

</div>
</div>

</div>

</body>
</html>
