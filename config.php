<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "clinic_db";
$port = 3307;

$conn = mysqli_connect($host, $username, $password, $database, $port);

if (!$conn) {

    die(json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]));
}

?>