<?php
require_once("_process.php");

if(isset($_POST["email"]) && isset($_POST["password"])) {
        $email=$_POST["email"];
        $password=$_POST["password"];
}

$status = $process->checkUserRecord($email);

//check whether the user ID is exist
if($status!=0){    								

        $user = array();
        $user = $process->getUserInfo($email,$password);
        
        if($user!=0){
        	//	grab all user data and hold its session
        	$_SESSION["loginID"]	= $user["id"];
        	$_SESSION["username"]	= $user["username"];
        	$_SESSION["password"]	= $user["password"];
        	$_SESSION["roles"] 	= $user["roles"];
        	$_SESSION["employee_id"] = $user["employee_id"];
        	$_SESSION["fullname"] = $user["fullname"];
        	$_SESSION["position"] = $user["position"];
        	$_SESSION["internal_brc_id"] = $user["internal_brc_id"];
        	$_SESSION["client_cmp_id"] = $user["client_cmp_id"];
        	$_SESSION["client_brc_id"] = $user["client_brc_id"];
        	$_SESSION["phoneno"] = $user["phoneno"];
        	$_SESSION["email"]	= $user["email"];
        	$_SESSION["email_validation"]	= $user["email_validation"];
        	$_SESSION["first_timer"]	= $user["first_timer"];
        	$_SESSION["status"] = $user["status"];
        	$_SESSION["created_by"] = $user["created_by"];
        	$_SESSION["created_at"]	= $user["created_at"];
        	$_SESSION["login"]	= 1;

        	echo "1|".$_SESSION["login"];     						// 1 for such user exist
        }
        else{
        	echo "1|2";								// 2 for wrong password
        }
}
else{
        // 3 for non exist user
        echo "1|3";
}

?>