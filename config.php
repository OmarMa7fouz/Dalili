<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "programming www";

    $conn = mysqli_connect($host, $user, $pass, $db);
    if (!$conn) {
        die("ERROR" . mysqli_connect_error());
    }
