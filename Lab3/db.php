<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "my_school";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

echo "Connected Successfully";

?>
