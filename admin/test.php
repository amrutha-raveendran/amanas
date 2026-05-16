<?php 
session_start(); 
$_SESSION['id'] = $row['id'];

// dashboard
session_start();

if (isset($_SESSION['id']) && isset($_SESSION['id'])) {
}else{

     header("Location: login.php");

     exit();

}
?>