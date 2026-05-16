<?php 
$host = 'localhost';
$username = 'amanasae_amanasae';
$password = 'amanas@123';
$database = 'amanasae_website';
$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {

    echo "Connection failed!";

}


$type = $_POST['type'];
$statusMsg='';
if($type =='add')
{
    if(!empty($_FILES["file"]["name"])){
        $title = $_POST['title'];
        $targetDir = "uploads/";

        $fileName = basename($_FILES["file"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);
    
        // Allow certain file formats
        $allowTypes = array('jpg','png','jpeg','gif','pdf');
        if(in_array($fileType, $allowTypes)){
        // Upload file to server
            if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)){
            // Insert image file name into database
            // die('insert');
                $insert = "INSERT into gallery (title, image,status) VALUES ('".$title."','".$fileName."','1')";
                $result = mysqli_query($conn,$insert);
            }else{
            $statusMsg = "Sorry, there was an error uploading your file.";
        }
        }else{
            $statusMsg = 'Sorry, only JPG, JPEG, PNG, GIF, & PDF files are allowed to upload.';
        }
        }else{
            $statusMsg = 'Please select a file to upload.';
        }
// die();
      if ($insert) {
            $_SESSION['suc_msg'] = $statusMsg;
            header("Location: gallery.php");

      } else {
          header("Location: gallery_add.php?error='".$statusMsg."'");
          exit();
      }
}
else if($type=='edit'){

    $id = $_POST['id'];
    $title = $_POST['title'];
    $img = $_POST['img'];
    $targetDir = "uploads/";

    $fileName = basename($_FILES["file"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = pathinfo($targetFilePath,PATHINFO_EXTENSION);

    if(!empty($_FILES["file"]["name"])){
  
        // Allow certain file formats
        $allowTypes = array('jpg','png','jpeg','gif','pdf');
        if(in_array($fileType, $allowTypes)){
         
            // Upload file to server
            if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)){
                $image = $fileName;  
            }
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
        header("Location: gallery.php");
      
      } else {
          header("Location: gallery_edit.php?id='".$id."'");
      
          exit();
      
      }

}
else 
{
    $id = $_POST['id'];
   $sql1 ="DELETE FROM gallery WHERE id='".$id."'";
   $delet = mysqli_query($conn,$sql1);
   if($delet)
   {
     return true;
   }
   else{
    return false;
   }
}
?>