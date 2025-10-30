<?php

require_once("_process.php");


$id = $_POST["id"];
$fullname = $_POST["name"];
$phoneno = $_POST["phoneno"];
$phoneno_comp = $_POST["phoneno_comp"];
$email = $_POST["email"];
$department = $_POST["department"];
$hod = $_POST["hod"];
$address = $_POST["address"];
$postcode = $_POST["postcode"];
$pwd = $_POST["password"];


$register = $process->UpdateProfilByID($id, $fullname, $phoneno, $email, $department, $hod, $phoneno_comp, $address, $postcode,$pwd);

echo "1|" . $fullname . "|" . $phoneno . "|" . $email . "|" . $department . "|" . $hod . "|" . $phoneno_comp . "|" . $address . "|" . $postcode."|".$pwd ;
?>



