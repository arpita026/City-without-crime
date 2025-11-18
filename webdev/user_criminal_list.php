<?php

$conn = mysqli_connect("localhost","root","","city") or die ("Connection error");
    $viewall = "select * from criminal ";
    $rs = mysqli_query($conn,$viewall);
    echo "<table class ='table table-dark'>";
    echo "<tr>
            <th>Criminal ID</th>
            <th>Name</th>
            <th>Gender</th>
            <th>Height</th>
            <th>Weight</th>
            <th>Police Station ID</th>
            <th>Crime Level</th>
            <th>Status</th>
            <th>Picture</th>
            <th>Registration Date<th>
        </tr>";
    while($row = mysqli_fetch_array($rs)){
        echo "<tr>
                <td>$row[0]</td>
                <td>$row[1]</td>
                <td>$row[2]</td>
                <td>$row[3]</td>
                <td>$row[4]</td>
                <td>$row[5]</td>
                <td>$row[6]</td>
                <td>$row[7]</td>
                <td>$row[8]</td>
                <td>$row[9]</td>
            </tr>";
    }
    echo "</table>";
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
    <title>Admin Dashboard</title>
    <style>
        .custom-card-img {
            height: 33vh;
            object-fit: cover;
        }

        body {
            background: url('images/5072616.jpg') no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>

<body>
    <form action="" method="post">
    <button name="logout" class="btn btn-outline-danger">
            Logout
        </button>
    </form>

</body>

</html>
