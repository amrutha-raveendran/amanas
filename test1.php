<?php
$directory = 'admin/uploads'; // Specify the path to your folder
$imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']; // Allowed image extensions
// Get all files from the directory
$files = scandir($directory);
// Filter only image files
$imageFiles = array_filter($files, function($file) use ($directory, $imageExtensions) {
    $filePath = $directory . DIRECTORY_SEPARATOR . $file;
    $extension = pathinfo($file, PATHINFO_EXTENSION);
    return is_file($filePath) && in_array(strtolower($extension), $imageExtensions);
});
// Reset array keys
$imageFiles = array_values($imageFiles);

// Print the array of image file names
// print_r($imageFiles);

$host = 'localhost';
$username = 'amanasae_amanasae';
$password = 'amanas@123';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password,$database);

foreach($imageFiles as $image)
{
    // print_r($image);
     $insert = "INSERT into gallery (title, image,status) VALUES ('Aluminium Gate','".$image."','1')";
    //  $result = mysqli_query($conn,$insert);
    //  print_r($result);
}
?>