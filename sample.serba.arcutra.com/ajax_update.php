<?php

require_once("_process.php");


$id = $_POST["id"];
$username = $_POST["username"];
$password = $_POST["password"];
$fullname = $_POST["fullname"];
$nric = $_POST["nric"];
$bank = $_POST["bank"];
$bank_acc = $_POST["bank_acc"];
$phonenum = $_POST["phonenum"];
$email = $_POST["email"];
$parent = $_POST["parent"];
$investment = $_POST["investment"];
$created_at = $_POST["created_at"];
$status = $_POST["status"];

$update_user_info = $process->UpdateUserInfoByID($id,$username,$password,$fullname,$nric,$bank,$bank_acc,$phonenum,$email,$parent,$investment,$created_at,$status);


echo $id."|".$username."|".$password."|".$fullname."|".$nric."|".$bank."|".$bank_acc."|".$phonenum."|".$email."|".$parent."|".$investment."|".$created_at."|".$status."|".$update_user_info;



?>