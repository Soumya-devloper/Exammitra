<?php
session_start();

if(!isset($_SESSION['admin_name'])){
    header("Location: admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">

    <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(to right, #1d2671, #c33764);
        }

        .header{
            background:white;
            padding:15px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header h2{
            color:#333;
        }

        .logout{
            background:red;
            color:white;
            padding:8px 15px;
            text-decoration:none;
            border-radius:5px;
        }

        .container{
            margin-top:80px;
            display:flex;
            justify-content:center;
            gap:40px;
            flex-wrap:wrap;
        }

        .card{
            background:white;
            width:250px;
            padding:30px;
            text-align:center;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
            transition:0.3s;
        }

        .card:hover{
            transform:scale(1.05);
        }

        .card a{
            text-decoration:none;
            color:white;
            background:#1d2671;
            padding:10px 20px;
            border-radius:5px;
            display:inline-block;
            margin-top:15px;
        }

        h1{
            text-align:center;
            color:white;
            margin-top:40px;
        }
    </style>
</head>

<body>

<div class="header">
    <h2>Welcome <?php echo $_SESSION['admin_name']; ?> 🎉</h2>
    <a class="logout" href="a_logout.php">Logout</a>
</div>

<h1>Choose Any Option Below</h1>

<div class="container">

    <div class="card">
        <h3>View Registered Users</h3>
        <p>See all registered students.</p>
        <a href="view_users.php">View Users</a>
    </div>

    <div class="card">
        <h3>Delete Registered User</h3>
        <p>Remove user from database.</p>
        <a href="delete_user.php">Delete User</a>
    </div>

    <div class="card">
        <h3>Change User Password</h3>
        <p>Update user password securely.</p>
        <a href="change_password.php">Change Password</a>
    </div>

    <div class="card">
        <h3>Upload PDF</h3>
        <p>Upload study materials.</p>
        <a href="upload_pdf.php">Upload PDF</a>
    </div>
    <div class="card">
        <h3>Scholarship update</h3>
        <p>Upload and update scholarship section</p>
        <a href="up_scholarship.php">Update the section</a>
    </div>
    <div class="card">
        <h3>Manage Upload pdf section </h3>
        <p>Edit and delete upload pdf section</p>
        <a href="manage_pdfs.php">Update the section</a>
    </div>
    <div class="card">
        <h3>Create a new admin </h3>
        <p>only add responsible admins</p>
        <a href="ad_signup.php">Create new admin</a>
    </div>
    <div class="card">
        <h3>Manage Admin </h3>
        <p>Edit and delete Admins</p>
        <a href="ma_admin.php">Manage Admin</a>
    </div>
    <div class="card">
        <h3>manage Syllabus</h3>
        <p>Edit,upload and delete Syllabus</p>
        <a href="manage_syllabus.php">Manage Syllabus</a>
    </div>


</div>

</body>
</html>