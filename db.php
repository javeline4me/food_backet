<?php
$conn = new mysqli('localhost', 'root', '', 'farm_link');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }
?>