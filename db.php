<?php
$servername = "localhost";
$username = "root";   
$password = "No";
$dbname = "hospital_db";
&

$conn = new mysqli("127.0.0.1", "root", "YOUR_PASSWORD", "hospital_db", 4304);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
