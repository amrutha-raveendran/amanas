<?php
echo "upload_tmp_dir: " . ini_get('upload_tmp_dir') . "<br>";
echo "sys_get_temp_dir: " . sys_get_temp_dir() . "<br>";
print_r($_FILES);
?>
