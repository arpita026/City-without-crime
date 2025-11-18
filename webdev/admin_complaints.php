<?php

    $conn = mysqli_connect("localhost","root","","city") or die ("Connection error");
    $viewall = "select * from user_complaints ";
    $rs = mysqli_query($conn,$viewall);
    echo "<table class ='table table-dark'>";
    echo "<tr>
            <th>Complaint Id</th>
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
    if(isset($_POST["update"])){
        $conn = mysqli_connect("localhost","root","","city") or die ("Connection error");
        $status = $_POST["status"];
        $pid = $_POST["pstid"];
        $updateqry = "update user_complaints set status = '$status' where id = '$pid' ";
        mysqli_query($conn,$updateqry);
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
            <br>
            <input type="text" name="pstid" placeholder="Enter Complaint Id">
            <input type="text" name="status" placeholder="Enter Status">
            <button name="update" class="btn btn-outline-warning">Update Status</button>
        </form>
    </div>
</body>
</html>