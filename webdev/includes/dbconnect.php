<?php
    $con = mysqli_connect("localhost" , "root" , "" , "city");
    if(mysqli_connect_errno()){
        echo "connection fail".mysqli_connect_error();
    }



?>