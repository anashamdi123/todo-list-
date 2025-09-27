<?php
session_start(); // start session to use $_SESSION
require_once 'db/connect.php';

if (!isset($_GET["id"])) {
    header("Location: index.php"); // corrected header syntax
    exit();
}

$id = $_GET["id"];

// Use backticks for table names with hyphens
$stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->bind_param("i", $id); // "i" for integer
$stmt->execute();
$stmt->close();

header("Location: index.php"); // redirect  
exit();

