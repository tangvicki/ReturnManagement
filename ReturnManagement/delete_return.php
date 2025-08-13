<?php
include "db.php";
session_start();

if ($_SESSION["role"] !== "admin") {
    header("Location: return_list.php");
    exit();
}

$id = $_GET["id"];
$stmt = $conn->prepare("DELETE FROM returns WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: return_list.php");
    exit();
} else {
    echo "Delete failed!";
}
?>
