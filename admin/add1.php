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
        
        $source_properties = getimagesize($fileName);
        $image_type = $source_properties[2];
        if ($image_type == IMAGETYPE_JPEG) {
            $image_resource_id = imagecreatefromjpeg($file);
            $target_layer = fn_resize($image_resource_id, $source_properties[0], $source_properties[1]);
            imagejpeg($target_layer, $_FILES['file']['name'] . "_thump.jpg");
        } elseif ($image_type == IMAGETYPE_GIF) {
            $image_resource_id = imagecreatefromgif($file);
            $target_layer = fn_resize($image_resource_id, $source_properties[0], $source_properties[1]);
            imagegif($target_layer, $_FILES['file']['name'] . "_thump.gif");
        } elseif ($image_type == IMAGETYPE_PNG) {
            $image_resource_id = imagecreatefrompng($file);
            $target_layer = fn_resize($image_resource_id, $source_properties[0], $source_properties[1]);
            imagepng($target_layer, $_FILES['file']['name'] . "_thump.png");
        }

        // Allow certain file formats
        $allowTypes = array('jpg','png','jpeg','gif','pdf');
        if(in_array($fileType, $allowTypes)){
        // Upload file to server
            if(move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)){
            // Insert image file name into database
                $insert = "INSERT into gallery (title, image,status) VALUES ('".$title."','".$fileName."','1')";
                var_dump($insert);  die();
                // $result = mysqli_query($conn,$insert);
            }else{
            $statusMsg = "Sorry, there was an error uploading your file.";
        }
        }else{
            $statusMsg = 'Sorry, only JPG, JPEG, PNG, GIF, & PDF files are allowed to upload.';
        }
        }else{
            $statusMsg = 'Please select a file to upload.';
        }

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
function fn_resize($image_resource_id, $width, $height)
{
    $target_width = 200;
    $target_height = 200;
    $target_layer = imagecreatetruecolor($target_width, $target_height);
    imagecopyresampled($target_layer, $image_resource_id, 0, 0, 0, 0, $target_width, $target_height, $width, $height);
    return $target_layer;
}
?>