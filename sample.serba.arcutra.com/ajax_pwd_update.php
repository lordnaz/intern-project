<?php

require_once("_process.php");



$email = $_POST["email"];
$password = $_POST["password"];



$register = $process->updatePassword($password,$email);

echo "1|" . $password. "|" . $email ;
?>



