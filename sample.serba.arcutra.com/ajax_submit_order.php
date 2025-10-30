<?php

require_once("_process.php");
$client_approval = $_POST["client_approval"];
$id = $_POST["id"];

if ($client_approval == 'approved') {
    $print_status = $_POST["print_status"];
//    echo"sini";
    $register = $process->approvedClient($id, $client_approval, $print_status);
    echo "1|" . $id . "|" . $client_approval . "|" . $print_status;
} else {

    $id = $_POST["id"];
    $client_approval = $_POST["client_approval"];
    $desc = $_POST["desc"];
// encrypted logo base64
//$img_ecpt = base64_encode($tmp_attch);
    $register = $process->rejectedClient($id, $client_approval, $desc);
    echo "1|" . $id . "|" . $client_approval . "|" . $desc;
}


if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>