<?php 
$host = 'localhost';
// $username = 'amanasae_amanasae';
// $password = 'amanas@123';
$username = 'root';
$password = '';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password,$database);
if ($conn -> connect_errno) {
  echo "Failed to connect to MySQL: " . $conn -> connect_error;
  exit();
}
?>