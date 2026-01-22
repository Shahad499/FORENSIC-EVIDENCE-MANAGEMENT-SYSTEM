<?php
$DB_HOST = "127.0.0.1";
$DB_USER = "root";
$DB_PASS = "";   // XAMPP default = empty password
$DB_NAME = "forensic_evidence_db"; // or forensic_db depending on your import

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

