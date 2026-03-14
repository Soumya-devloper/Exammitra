<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin panel</title>
    <link rel="stylesheet" href="login.css">
    <link rel="icon" type="image/png" href="photos/Favicon1.png">

</head>
<body>
    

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
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin_user WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($password, $row['password'])){
        $_SESSION['admin_name'] = $row['name'];
        header("Location: ad_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Wrong Email or Password');</script>";
    }
}
?>

<div class="login-bot">
        <div class="login-bot-img">

        </div>

    </div>
    <div class="login-text-form">
        <div class="text">
            <h1>
                LOGIN TO
                <BR>ADMIN PANEL
            </h1>
            <P>Your Smart Study Buddy</P>

        </div>
        <div class="form">
           <div class="form-login">
            <form action="" method="post">

                <input type="email" name="email" placeholder="Email" required>
                <br>
                <input type="password" name="password" placeholder="password" required>
                <input id="login-submit" type="submit" name = "login" value="Login">
                <br>
                 <center><a href="login.php">User Login</a><br></center>
            </form>
           </div>
       </div>
</div>
</body>
</html>