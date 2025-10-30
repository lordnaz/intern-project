<?php

require_once("_process.php");



$print_status = $_POST["print_status"];
$id = $_POST["id"];
$fullname = $_SESSION["fullname"];

//echo "sini1";
$register = $process->clientReceived($id, $print_status,$fullname);
echo "1|" . $id . "|" . $print_status."|".$fullname; 


if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>