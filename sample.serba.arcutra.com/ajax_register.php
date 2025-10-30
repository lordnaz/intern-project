<?php
require_once("_process.php");



	$email=$_POST["email"];
	$password=$_POST["password"];
	$fullname=$_POST["fullname"];
	$roles=$_POST["roles"];
	$position=$_POST["position"];



$register = $process->registerProfile($email, $password, $fullname, $roles, $position);

if ($register) {
	echo "1";
}else{
	echo "2";
}



?>