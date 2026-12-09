<?php
// Copy this file to conf.php and fill in your real database credentials.
// conf.php is gitignored and must never be committed.
$servername = "localhost";
$username = "root";
$password = "YOUR_DB_PASSWORD";
$dbname = "mgb_dats";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

?>