<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <link rel="stylesheet" href="signup.css">
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    

</head>
<body>
    <div class="signup-bot">
        <div class="signup-bot-img">

        </div>

    </div>
    <div class="signup-text-form">
        <div class="text">
            <h1>
                CREATE YOUR 
                <BR>EXAM MITRA ACCOUNT
            </h1>
            <P>Your Smart Study Buddy</P>

        </div>
        <div class="form">
           <div class="form-signup">
            <form action="" method="post">
                <input type="text" name="roll_no" placeholder="Enter your Roll No." required>
                <br>
                <input type="text" name="u_name" placeholder="Enter your Name" required>
                <br>
                 <input type="email" name="u_email" placeholder="Email" required>
                <br>
                <input type="password" name="u_password" placeholder="password" required>
                <input type="password" name="c_password" placeholder="Confirm password" required>
                <input id="signup-submit" type="submit" value="Sign up" name = "signup">
                <br>
                <br>
                <p style ="color:greenyellow" >Already have an account?<a href="login.php"><P>Login</P></a></p><br>
            
            </form>
           </div>

        </div>

    </div>
    <?php
    $conn = mysqli_connect("localhost","root", "","exammitra_db");/*establishing connection with my data base*/
    if(!$conn)
        {
            exit("Database connection Failed");

        }

if (isset($_POST['signup'])) {
    $rollno = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $name = mysqli_real_escape_string($conn, $_POST['u_name']);//it protects from sql injection
    $email = mysqli_real_escape_string($conn, $_POST['u_email']);
    $password = $_POST['u_password'];
    $cpassword = $_POST['c_password'];

    // Check passwords match
    if ($password !== $cpassword) {
        echo "<script>alert('Passwords do not match');</script>";
        exit();
    }
    //check rollno already exist
    $checkrollno = "SELECT * FROM user_db WHERE roll_no='$rollno'";
    $result = mysqli_query($conn, $checkrollno);

    if (mysqli_num_rows($result) > 0) 
        {
        echo "<script>alert('Roll no. already registered');</script>";
        exit();
    }

    // Check email already exists
    $checkEmail = "SELECT * FROM user_db WHERE email='$email'";
    $result = mysqli_query($conn, $checkEmail);

    if (mysqli_num_rows($result) > 0) 
        {
        echo "<script>alert('Email already registered');</script>";
        exit();
    }

    // Hash password (SECURITY)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    //  Insert user
    $sql = "INSERT INTO user_db (roll_no,name, email, password) 
            VALUES ('$rollno','$name', '$email', '$hashedPassword')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Signup successful');
            
              </script>";
              echo "<script>window.location.href='login.php';</script>"; 
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
 ?>
</body>
</html>