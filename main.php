<?php 

$new_password = "admin123";


$hash_md5 = md5($new_password);


$hash_password_default = password_hash($new_password, PASSWORD_DEFAULT);


$hash_password_argon = password_hash($new_password, PASSWORD_ARGON2I);

$hash_sha256 = hash("sha256", $new_password);


echo "INI DEFAULT PASSWORD : " . $new_password . "</br>"; 
echo "INI ENKRIPSI PASSWORD MD5 : " . $hash_md5 . "</br>"; 
echo "INI ENKRIPSI DEFAULT PASSWORD : " . $hash_password_default . "</br>"; 
echo "INI ENKRIPSI PASSWORD ARGON : " . $hash_password_argon . "</br>"; 
echo "INI ENKRIPSI PASSWORD SHA256 : " . $hash_sha256 . "</br>"; 

?>