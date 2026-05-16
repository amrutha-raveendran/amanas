<?php
session_start();
$host = 'localhost';
// $username = 'amanasae_amanasae';
// $password = 'amanas@123';
$username = 'root';
$password = '';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {

    echo "Connection failed!";

}
   
$type = $_POST['type'] ?? '';
$statusMsg='';
if($type =='add')
{

    if(!empty($_FILES["file"]) && isset($_FILES['file']['error']) && $_FILES['file']['error'] === UPLOAD_ERR_OK){
        $title = $_POST['title'];
         $uploadDir = __DIR__ . '/admin/uploads/';
          if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            die("Failed to create upload directory.");
        }
    }

    if (!is_writable($uploadDir)) {
        die("Upload directory is not writable.");
    }

    $originalName = basename($_FILES['file']['name']);
    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
    $uploadFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
          $insert = "INSERT into gallery (title, image,status) VALUES ('".$title."','".$filename."','1')";
          $result = mysqli_query($conn,$insert);
          if ($result) {
            $_SESSION['suc_msg'] = $statusMsg;
            header("Location: admin/gallery.php");
            exit();

      } else {
          header("Location: admin/gallery_add.php?error=Database insert failed");
          exit();
      }
        // echo "File uploaded successfully to admin/uploads folder!";
        
    } else {
        header("Location: admin/gallery_add.php?error=Failed to move uploaded file");
        exit();
      
    }
    } else {
        header("Location: admin/gallery_add.php?error=File upload failed");
        exit();
    }
  
}
else if($type=='edit'){
  
     $id = $_POST['id'];
    $title = $_POST['title'];
    $img = $_POST['img'];
    
     if(!empty($_FILES["file"]) && isset($_FILES['file']['error']) && $_FILES['file']['error'] === UPLOAD_ERR_OK){
          
        $title = $_POST['title'];
         $uploadDir = __DIR__ . '/admin/uploads/';
          if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            die("Failed to create upload directory.");
        }
    }
        if (!is_writable($uploadDir)) {
        die("Upload directory is not writable.");
    }

    $originalName = basename($_FILES['file']['name']);
    $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
    $uploadFile = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
         $image = $filename; 
    }
     }
      else{
        $image = $img;
    }
        $sql ="UPDATE gallery SET title = '".$title."', image= '".$image."' WHERE id = '".$id."'";
    $update = mysqli_query($conn,$sql);
    if ($update) {

        // output data of each row
        $_SESSION['suc_msg'] = $statusMsg;
        header("Location: admin/gallery.php");
      
      } else {
          header("Location: gallery_edit.php?id='".$id."'");
      
          exit();
      
      }
}

// $title = $_POST['title'];
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
//     $uploadDir = __DIR__ . '/admin/uploads/';

//     if (!is_dir($uploadDir)) {
//         if (!mkdir($uploadDir, 0755, true)) {
//             die("Failed to create upload directory.");
//         }
//     }

//     if (!is_writable($uploadDir)) {
//         die("Upload directory is not writable.");
//     }

//     $uploadFile = $uploadDir . basename($_FILES['file']['name']);
//     $filename   = basename($_FILES['file']['name']);

//     if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) {
//           $insert = "INSERT into gallery (title, image,status) VALUES ('".$title."','".$filename."','1')";
//                 $result = mysqli_query($conn,$insert);
//         echo "File uploaded successfully to admin/uploads folder!";
        
//     } else {
//         echo "Failed to move uploaded file.";
//         print_r(error_get_last());
//     }
// } 



?>
