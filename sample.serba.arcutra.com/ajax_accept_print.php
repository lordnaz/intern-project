<?php

require_once("_process.php");



$fullname = $_SESSION["fullname"];
$print_status = $_POST["print_status"];
$id = $_POST["id"];


if ($print_status=='Artwork Sent'){
$register = $process->printStatus($id, $print_status,$fullname);
echo "1|" . $id . "|" . $print_status."|".$fullname; 
    
}else{ 
    
    $delType=$_POST["delType"];
//   echo"sini";
$register = $process->acceptExternalPrint($id, $print_status,$fullname,$delType);
echo "1|" . $id . "|" . $print_status ."|".$fullname."|".$delType;
}
if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>