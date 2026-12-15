<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

$matric = trim($_POST["matric"] ?? "");

if ($matric === "" || strlen($matric) > 10) {
    http_response_code(400);
    exit("Invalid matric number.");
}

$stmt = $conn->prepare("DELETE FROM students WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;