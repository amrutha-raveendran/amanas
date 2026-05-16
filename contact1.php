<?php 
session_start();
$host = 'localhost';
$username = 'amanasae_amanasae';
$password = 'amanas@123';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password, $database);

$name    = $_POST['name'];
$email   = $_POST['email'];
$contact = $_POST['phone'];
$message = $_POST['message'];
$insert = "INSERT into enquiry (name, email,phone,message) VALUES ('".$name."','".$email."','".$contact."','".$message."')";
$result = mysqli_query($conn,$insert);
$to      = 'amruthaur99@gmail.com';
$subject = 'Contact Information';
$message = '<html><body><div style="background: #bdbec7;width: 24%;margin: 2%;text-align: center;border: 1px solid black;">';
$message .= '<div style="background: white;border-bottom: 1px solid black;"><img src="images/amanas-logo.png" style="padding: 2%;" alt="Contact Information" /></div>';
$message .= '<table rules="all" style="border-color: #666;width: 100%;" cellpadding="10">';
$message .= "<tr style='background: #eee;'><td><strong>Name:</strong> </td><td>" . strip_tags($_POST['name']) . "</td></tr>";
$message .= "<tr style='background: #eee;'><td><strong>Email:</strong> </td><td>" . strip_tags($_POST['email']) . "</td></tr>";
$message .= "<tr style='background: #eee;'><td><strong>Contact Number:</strong> </td><td>" . strip_tags($_POST['phone']) . "</td></tr>";
$message .= "<tr style='background: #eee;'><td><strong>Message:</strong> </td><td>" . strip_tags($_POST['message']) . "</td></tr></table>";
$message .='</div></body></html>';

$headers = 'From: iinfo.amanasuae@gmail.com'       . "\r\n" .
             'Reply-To: iinfo.amanasuae@gmail.com' . "\r\n" .
             'X-Mailer: PHP/' . phpversion();
$msg =1;

$_SESSION['status'] = "Thank You For Contacting Us";
header("Location: contact.php");


// mail($to, $subject, $message, $headers);

?>
