<?php

if(isset($_POST["submit"])){
    $conn = mysqli_connect("localhost","root","","city") or die ("Connection error");
    $complaint = $_POST["complaint"];
    $pid = $_POST["pstid"];
    $insertqry = "insert into user_complaints(descr , pid) values ('$complaint','$pid')";
    mysqli_query($conn,$insertqry);
}
if(isset($_POST["vall"])){
    $conn = mysqli_connect("localhost","root","","cwc") or die ("LLOOLLOL");
    $viewall = "select * from user_complaints ";
    $rs = mysqli_query($conn,$viewall);
    echo "<table class ='table table-dark'>";
    echo "<tr>
            <th>Sno</th>
            <th>Complaint</th>
            <th>Station Id</th>
            <th>Date</th>
            <th>Status</th>
        </tr>";
    while($row = mysqli_fetch_array($rs)){
        echo "<tr>
                <td>$row[0]</td>
                <td>$row[1]</td>
                <td>$row[2]</td>
                <td>$row[3]</td>
                <td>$row[4]</td>
            </tr>";
    }
    echo "</table>";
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body{
            height: 100%;
            margin: 0;
            align-items: center;
            justify-content: center;
            background: url('images/5072616.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        html {
            height: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .btn {
            margin: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <form action="" method="post">
        <button name="logout" class="btn btn-outline-danger">
            Logout
        </button>
            <br>
            <textarea placeholder="Enter the Complaint" rows="20" cols="100" name="complaint" id=""></textarea>
            <input type="text" name="pstid" placeholder="Enter Police Station Id">
            <br>
            <button name="submit" class="btn btn-outline-success">Submit</button>
            <button name="vall" class="btn btn-outline-success">View all The Complaints</button>
            <br>
        </form>
    </div>
</body>
</html>