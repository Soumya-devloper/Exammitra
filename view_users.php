<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "exammitra_db");

if(!isset($_SESSION['admin_name'])){
    header("Location: index.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM user_db ORDER BY dt DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">

    <style>
        body {
            font-family: Arial;
            background-color: #f4f4f4;
            text-align: center;
        }

        h2 {
            margin-top: 20px;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 80%;
            background-color: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        a {
            text-decoration: none;
            padding: 8px 15px;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
        }

        a:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
<h2>Welcome <?php echo htmlspecialchars($_SESSION['admin_name']); ?></h2>

<h3>Registered Users</h3>

<p>Total Users: <?php echo mysqli_num_rows($users); ?></p>

<table>
<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($users)) { ?>
<tr>
    <td><?php echo htmlspecialchars($row['roll_no']); ?></td> 
    <td><?php echo htmlspecialchars($row['name']); ?></td>
    <td><?php echo htmlspecialchars($row['email']); ?></td>
    <td><?php echo htmlspecialchars($row['dt']); ?></td>
</tr>
<?php } ?>
<?php // htmlspecialchars are used to convert special html characters into safe text ?>
</table>

<br>
<a href="ad_dashboard.php">Back</a>

</body>
</html>