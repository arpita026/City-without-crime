<?php

if(isset($_POST["submit"])){
    $conn = mysqli_connect("localhost", "root", "", "city") or die("Connection failed: " . mysqli_connect_error());

    $insertqry = "INSERT INTO criminal (cname, cgender, cheight, cweight, pstdid, crimelvl, status, cpicture) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $insertqry);

    // Bind parameters
    mysqli_stmt_bind_param($stmt, "ssssssss", $name, $gender, $height, $weight, $pstdid, $clvl, $status, $cimg);

    // Set parameters and execute statement
    $name = $_POST["cname"];
    $gender = $_POST["cgender"];
    $height = $_POST["cheight"];
    $weight = $_POST["cweight"];
    $pstdid = $_POST["stationid"];
    $clvl = $_POST["crimelvl"];
    $status = $_POST["cstatus"];
    $cimg = $_POST["criminalimg"];

    mysqli_stmt_execute($stmt); 



    mysqli_stmt_close($stmt);
    mysqli_close($conn);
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
    <title>Criminal Registration</title>
</head>
<body>
    <div class="wrapper">
        <form action="" method="post">
            <h1>Register Criminal</h1>
            <div class="input-box">
                <input name="cname" type="text" placeholder="Criminal Name">
            </div>
            <div class="input-box">
                <input name="cgender" type="text" placeholder="Criminal Gender">
            </div>
            <div class="input-box">
                <input name="cheight" type="text" placeholder="Criminal Height">
            </div>
            <div class="input-box">
                <input name="cweight" type="text" placeholder="Criminal Weight">
            </div>
            <div class="input-box">
                <input name="stationid" type="Numeric" maxlength="10" placeholder="Police Station Id">
            </div>
            <div class="input-box">
                <input name="crimelvl" type="text" placeholder="Crime Level">
            </div>
            <div class="input-box">
                <input name="cstatus" type="text" placeholder="Criminal Status">
            </div>
            <div class="input-box">
                <textarea name="criminalimg" placeholder="Define the Criminal" id=""></textarea>
            </div>
            
            <button name="submit" class="btn" type="submit">
                Register
            </button>
            <button name="logout" class="btn btn-outline-danger">
            Logout
        </button>
        </form>
    </div>
</body>
</html>









