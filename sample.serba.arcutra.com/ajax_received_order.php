<?php

require_once("_process.php");



$print_type = $_POST["print_type"];
$id = $_POST["id"];
$fullname = $_SESSION["fullname"];
$print_status=$print_type;

$register = $process->printStatus($id, $print_status,$fullname);
echo "1|" . $id . "|" . $print_status; 

if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>