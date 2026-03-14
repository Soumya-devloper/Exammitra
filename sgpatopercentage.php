<?php
session_start();

if(!isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}
?>
<?php
$result = "";
$error = "";

if(isset($_POST['calculate'])){

    $type = $_POST['type'];
    $value = $_POST['value'];

    if(is_numeric($value) && $value >= 0 && $value <= 10){

        // Bhadrak Autonomous College Formula
        $percentage = ($value - 0.5) * 10;
        $percentage = number_format($percentage, 2);

        $result = "$percentage %";

    } else {
        $error = "Please enter valid SGPA/CGPA between 0 and 10.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <title>Bhadrak Autonomous College - SGPA/CGPA Calculator</title>
    <link rel="stylesheet" href="sgpatopercentage.css">
</head>
<body>

<div class="card">

    <div class="logo">
        <img src="photos/collegelogo.jpg" alt="College Logo">
    </div>

    <h1>Bhadrak Autonomous College</h1>
    <h2>SGPA / CGPA to Percentage</h2>
    <p class="formula">Formula: (Value - 0.50) × 10</p>

    <form method="post">
        
        <select name="type" required>
            <option value="">Select Type</option>
            <option value="SGPA">SGPA</option>
            <option value="CGPA">CGPA</option>
        </select>

        <input type="number" step="0.01" name="value" placeholder="Enter SGPA or CGPA" required>

        <button type="submit" name="calculate">Calculate Percentage</button>

    </form>

    <?php if($result != "") { ?>
        <div class="result">
            <h3>Converted Percentage</h3>
            <p><?php echo $result; ?></p>
        </div>
    <?php } ?>

    <?php if($error != "") { ?>
        <div class="error">
            <?php echo $error; ?>
        </div>
    <?php } ?>

</div>

</body>
</html>