<?php
$conn = new mysqli("localhost", "root", "", "php_mysql_backend");

if ($conn->connect_error) {
    die("Greška: " . $conn->connect_error);
}
?>