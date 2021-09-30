<?php
$conn = new mysqli('localhost', 'root', 'root','clinic management');

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>