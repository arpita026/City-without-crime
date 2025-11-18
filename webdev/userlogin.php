<?php
    session_start();
    require_once("./includes/dbconnect.php");
    if(isset($_POST["login"])){
        $uname = $_POST["username"];
        $upass = $_POST["userpass"];
        $authquery = "select username from user where username ='$uname' and user_pass = '$upass'";
        $rs=mysqli_query($con,$authquery);
        if(mysqli_num_rows($rs)==1){
            $row = mysqli_fetch_assoc($rs);
            $_SESSION["username"] = $row["username"];
            header("Location: user_dashboard.php");
        }
        else{
            echo "invalid username or password";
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
        <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
            <h1>Login</h1>
            <div class="input-box">
                <input name="username" type="text" placeholder="Username" required>
                <i class='bx bxs-user-circle'></i>
            </div>
            <div class="input-box">
                <input name="userpass" type="password" placeholder="Password" required>
                <i class='bx bxs-lock-alt'></i>
            </div>
            <div class="remember-forgot">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="#">Forgot Password</a>
            </div>
            <button class="btn" type="submit" name="login">Login</button>
            <div class="register-link">
                <p>Don't have an account?<a href="registration.php">Register</a></p>
            </div>
        </form>
    </div>
</body>
</html>
