<?php

require_once("_process.php");



$print_type = $_POST["print_type"];
$delv_type = $_POST["delv_type"];
$id = $_POST["id"];
$fullname = $_SESSION["fullname"];

if ($print_type == 'Artwork Sent'){
$print_status=$print_type;
//echo "sini1";
$register = $process->printStatus($id, $print_status,$fullname);
echo "1|" . $id . "|" . $print_status."|".$fullname; 
    
} elseif  ($print_type == 'Non-Printing'){

//echo "sini1";
$register = $process->printStatus($id, $print_type,$fullname);
echo "1|" . $id . "|" . $print_type;  
}else {
    
//   echo"sini";
$register = $process->printType($id, $print_type, $delv_type,$fullname);
echo "1|" . $id . "|" . $print_type."|".$delv_type . "|".$fullname;

}

if ($register) {
    echo "1";
} else {
    echo "2";
}

// echo "1|".$company."|".$ssm."|".$address."|".$country."|".$state."|".$postcode."|".$logoname."|".$logo."|".$img_ecpt."|".$websites."|".$email."|".$contact."|".$fax;
?>