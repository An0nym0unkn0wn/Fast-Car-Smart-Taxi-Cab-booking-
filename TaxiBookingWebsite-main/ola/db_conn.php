<?php
    $sname = "localhost";
    $uname = "root";
    $password = "";

    $db_name = "ola.sql";

    $conn = mysqli_connect($sname, $uname, $password, $db_name);

    if(!$conn){
        echo "connection failed!";
    }

?>