<?php 
echo 'User INI path: ' . ini_get('user_ini.filename') . "<br>";
echo 'Temp dir: ' . ini_get('upload_tmp_dir') . "<br>";
phpinfo();
?>