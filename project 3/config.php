<?php

$host = "sql1.njit.edu";
$username = "mmc72";
$password = "pBz~mDo-0?-^8OCOr9wo";
$database = "mmc72";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = new mysqli(
    $host,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    http_response_code(500);
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

?>