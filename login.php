<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <link rel="stylesheet" href="login.css">
    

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

    
    <div class="login-bot">
        <div class="login-bot-img">

        </div>

    </div>
    <div class="login-text-form">
        <div class="text">
            <h1>
                LOGIN TO
                <BR>EXAM MITRA
            </h1>
            <P>Your Smart Study Buddy</P>

        </div>
        <div class="form">
           <div class="form-login">
            <form action="" method="post">

                <input type="email" name="u_email" placeholder="Email" required>
                <br>
                <input type="password" name="u_password" placeholder="password" required>
                <input id="login-submit" type="submit" name = "login" value="Login">
                <br>
                <br>
                <p style="color:red">Don't have an account? <a href="signup.php">sign Up</a></p><br>
                <p><a style="color:greenyellow;" href="resetpassword.php">Forgot Password</a></p>
                <br>
                <center><a href="admin.php">Admin Login</a></center>
            </form>
           </div>

        </div>

    </div>
    <?php
session_start();

// If already logged in, redirect to dashboard
if(isset($_SESSION['user_email'])) {
    header("Location: u_dashboard.php");
    exit();
}

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Process Login
if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['u_email']);
    $password = $_POST['u_password'];

    $query = "SELECT * FROM user_db WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_name']  = $row['name'];

            header("Location: u_dashboard.php");
            exit();

        } else {
            echo "<script>alert('Incorrect Password');</script>";
        }

    } else {
        echo "<script>alert('No account found with this email');</script>";
    }
}
?>
    
</body>
</html>