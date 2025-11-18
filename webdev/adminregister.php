<?php
if(isset($_POST["submit"])){
    $conn = mysqli_connect("localhost","root","","city") or die ("Connection error");
    $name = $_POST["adminame"];
    $designation = $_POST["admindesig"];
    $password = $_POST["apass"];
    $insertqry = "insert into adminreg(aname,adesignation,apassword) values ('$name','$designation','$password')";
    mysqli_query($conn,$insertqry);
    header("location:adminlogin.php");
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="registration.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>User Registration</title>
</head>
<body>
    <div class="wrapper">
        <form action="" method="post">
            <h1>Register User</h1>
            <div class="input-box">
                <input name="adminame" type="text" placeholder="Admin Username" required>
                <i class='bx bxs-user-circle' ></i>
            </div>
            <div class="input-box">
                <input name="admindesig" type="text" placeholder="Designation" required>
                <i class='bx bxs-user-circle' ></i>
            </div>
            <div class="input-box">
                <input name="apass" type="password" placeholder="Password" required>
                <i class='bx bxs-lock-alt' ></i>
            </div>
            <button name="submit" class="btn" type="submit">
                Register
            </button>
        </form>
    </div>
</body>
</html>
