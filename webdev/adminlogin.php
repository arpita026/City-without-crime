<?php
    session_start();
    require_once("./includes/dbconnect.php");
    $msg="";
    if(isset($_POST["login"])){
        $aname = $_POST["adminu"];
        $apass = $_POST["adminp"];
        $authquery = "select aid,aname,adesignation from adminreg where aname ='$aname' and apassword = '$apass'";
        $rs=mysqli_query($con,$authquery);
        if(mysqli_num_rows($rs)==1){
            $row = mysqli_fetch_assoc($rs);
            $_SESSION["aid"] = $row["aid"];
            $_SESSION["aname"] = $row["aname"];
            $_SESSION["adesignation"] = $row["adesignation"];
            header("Location: admin_dashboard.php");
        }
        else{
            $msg="invalid username or password";
        }
    }


?>










<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="loginpage.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>User Login</title>
</head>
<body>
    <div class="wrapper">
        <form action="" method="post">
            <h1>Login</h1>
            <div class="input-box">
                <input name="adminu" type="text" placeholder="Username" required>
                <i class='bx bxs-user-circle' ></i>
            </div>
            <div class="input-box">
                <input name="adminp" type="password" placeholder="Password" required>
                <i class='bx bxs-lock-alt' ></i>
            </div>
            <div class="remember-forgot">
                <label for="">
                    <input type="checkbox">
                    Remember me
                </label>
                <a href="#">Forgot Password</a>
            </div>
            <button name="login" class="btn" type="submit">
                Login
            </button>
            <div class="register-link">
                <p>Don't have an account?<a href="adminregister.html">Register</a></p>
            </div>
        </form>
    </div>
</body>
</html>