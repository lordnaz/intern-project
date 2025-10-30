<?php

require_once("_process.php");

$id = $_POST["id"];
$desc = $_POST["description"];
$printStat = $_POST["printStat"];
if ($desc != NULL) {
//echo "SINI desc";
    $register = $process->updateTrackingNo($id, $desc ,$printStat);
    echo "1|" . $id . "|" . $desc . "|" . $printStat;
} else {
    
    
    $delType = $_POST["delType"];
//echo "SINI biasa";
//    echo"sini";
    $register = $process->updatePrinting($id, $printStat, $delType);
    echo "1|" . $id . "|" . $printStat . "|" . $delType;
};

if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>