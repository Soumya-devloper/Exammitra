<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

// Redirect if admin not logged in
if(!isset($_SESSION['admin_name'])){
    header("Location: index.php");
    exit();
}

$msg = ""; // Message to show

// Delete user on form submit
if(isset($_POST['delete_user'])){
    $roll_no = trim($_POST['roll_no']);

    // Check if user exists
    $check = mysqli_query($conn, "SELECT * FROM user_db WHERE roll_no='$roll_no'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "DELETE FROM user_db WHERE roll_no='$roll_no'");
        $msg = "🎉 User with Roll No $roll_no deleted successfully!";
    } else {
        $msg = "⚠ No user found with Roll No $roll_no!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <title>Delete User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        h2 {
            color: #333;
        }

        input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        input[type="submit"] {
            padding: 10px 20px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #c0392b;
        }

        .msg {
            margin: 15px 0;
            font-weight: bold;
            color: green;
        }

        a {
            text-decoration: none;
            color: white;
            background-color: #3498db;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        a:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Delete User</h2>

<?php if($msg != "") echo "<p class='msg'>$msg</p>"; ?>

<form method="POST">
    Roll Number: <br>
    <input type="varchar" name="roll_no" placeholder="Enter Roll No" required><br>
    <input type="submit" name="delete_user" value="Delete User">
</form>

<br>
<a href="ad_dashboard.php">Back to Dashboard</a>

</div>
</body>
</html>