<?php

if(isset($_POST["submit"])){
    $conn = mysqli_connect("localhost", "root", "", "city") or die("Connection failed: " . mysqli_connect_error());

    $insertqry = "INSERT INTO user (username, user_fullname, user_email, user_pass, user_address, user_phone) 
                  VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $insertqry);

    // Check if the prepared statement was created successfully
    if (!$stmt) {
        die("Statement preparation failed: " . mysqli_error($conn));
    }

    // Set parameters
    $username = $_POST["username"];
    $fullname = $_POST["Uname"];
    $email = $_POST["useremail"];
    $password = $_POST["usepass"];
    $address = $_POST["useraddress"];
    $phone = $_POST["userphone"];

    // Bind parameters
    mysqli_stmt_bind_param($stmt, "ssssss", $username, $fullname, $email, $password, $address, $phone);

    // Execute statement
    mysqli_stmt_execute($stmt);


    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header("location:userlogin.php");
}

if(isset($_POST["logout"])){
    session_destroy();
    header("location:index.php");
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
        <form action="" method="Post">
            <h1>Register User</h1>
            <div class="input-box">
                <input name="username" type="text" placeholder="Username" required>
                <i class='bx bxs-user-circle' ></i>
            </div>
            <div class="input-box">
                <input name="Uname" type="text" placeholder="Full Name" required>
                <i class='bx bxs-user-circle' ></i>
            </div>
            <div class="input-box">
                <input name="useremail" type="email" placeholder="Email" required>
                <i class='bx bxs-envelope'></i>
            </div>
            <div class="input-box">
                <input name="usepass" type="password" placeholder="Password" required>
                <i class='bx bxs-lock-alt' ></i>
            </div>
            <div class="input-box">
                <input name="useraddress" type="text" placeholder="Address" required>
                <i class='bx bxs-buildings'></i>
            </div>
            <div class="input-box">
                <input name="userphone" type="number" placeholder="Enter Phone Number" required>
                <i class='bx bxs-phone'></i>
            </div>
            <div class="terms-condt">
                <label for="">
                    <input type="checkbox">
                    I have read the terms and conditions
                </label>
                <a href="#">Terms and Conditions</a>
            </div>
            <button name="submit" class="btn" type="submit">
                Register
            </button>
        </form>
    </div>
</body>
</html>
