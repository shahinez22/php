<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "auth_demo";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>
