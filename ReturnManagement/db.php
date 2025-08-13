<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "return_management";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>