<?php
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
    <div>
        <div class="card text-bg-dark m-4">
            <img src="images\WhatsApp Image 2024-07-08 at 22.31.02_b4f5722d.jpg" class="card-img custom-card-img"
                alt="...">
            <div class="card-img-overlay">
                <h5 class="card-title">Update Criminal List</h5>
                <p class="card-text">Update the criminal list.</p>
                <a class="btn btn-outline-primary mt-5" href="admin_criminal_master.php">Update List</a>
                <a class="btn btn-outline-primary mt-5" href="displaycriminal.php">View and delete</a>
            </div>
        </div>
        <div class="card text-bg-dark m-4">
            <img src="images\WhatsApp Image 2024-07-08 at 22.29.33_6d2d4ec2.jpg" class="card-img custom-card-img"
                alt="...">
            <div class="card-img-overlay">
                <h5 class="card-title">Update emergency Information</h5>
                <p class="card-text">Update the emergency Information</p>
                <a class="btn btn-outline-success mt-5" href="emergency_info.php">Update List</a>
            </div>
        </div>
        <div class="card text-bg-dark m-4">
            <img src="images\WhatsApp Image 2024-07-08 at 22.31.59_0e00800c.jpg" class="card-img custom-card-img"
                alt="...">
            <div class="card-img-overlay">
                <h5 class="card-title">View Complaints</h5>
                <p class="card-text">View the complaints of citiens</p>
                <a class="btn btn-outline-warning mt-5" href="admin_complaints.php">View Complaints</a>
            </div>
        </div>
    </div>





</body>

</html>