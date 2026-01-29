<?php
// db.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "sabandon_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$sql = "SELECT ID, Name, Email, Password, Contact, Gender FROM usertbl";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL Error: " . mysqli_error($conn));
}
