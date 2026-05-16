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

if (!$conn) {

    echo "Connection failed!";

}
session_start();
$username = $_POST['username'];
$password = $_POST['password'];
$sql = "SELECT *  FROM login WHERE username='".$username."' AND password='".$password."'";
$ress = mysqli_query($conn,$sql);


if($ress->num_rows >0) {
    $_SESSION['admin_logged']='true';
  
  header("Location: dashboard.php");
  exit;

} else {
    $_SESSION['admin_logged'] ='false';
    header("Location: login.php?error=Incorect User name or password");

    exit();

}
?>