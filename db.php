<?php

$conn = new mysqli("localhost", "root", "", "email_checker");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>
