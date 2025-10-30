<?php

require_once("_process.php");
//$client_approval = $_POST["client_approval"];
////$id = $_POST["id"];
//$id2 = $_POST["a"];
$fingerprintIdni = $_POST["description"];

$id = $_POST["id"];

// encrypted logo base64
//$img_ecpt = base64_encode($tmp_attch);
//$register = $process->rejectedClient($id, $client_approval, $desc);
echo "1|" . $id . "|".$fingerprintIdni ;


if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>