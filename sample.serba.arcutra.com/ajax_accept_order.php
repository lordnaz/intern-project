<?php

require_once("_process.php");

$id = $_POST["id"];
$order = $_POST["order"];


$register = $process->acceptedOrder($id, $order);
echo "1|" . $id . "|" . $order;



if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>