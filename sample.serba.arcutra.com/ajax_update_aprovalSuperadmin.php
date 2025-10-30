<?php

require_once("_process.php");
$bos_approval = $_POST["bos_approval"];
$fullname = $_SESSION["fullname"];
$id = $_POST["id"];
if ($bos_approval == 'Approved'){
    
//    echo"sini";
   $register = $process->approvedAdmin($id, $bos_approval,$fullname);
echo "1|" . $id . "|" . $bos_approval."|".$fullname;
}else{

$id = $_POST["id"];
$bos_approval = $_POST["bos_approval"];
$fullname = $_SESSION["fullname"];
$desc = $_POST["desc"];

$register = $process->rejectedAdmin($id, $bos_approval, $desc,$fullname);
echo "1|" . $id . "|" . $bos_approval . "|" . $desc."|".$fullname;

}


if ($register) {
    echo "1";
} else {
    echo "2";
}


?>