<?php

require_once("_process.php");

$login_id = $_SESSION["loginID"];
$id = $_POST["id"];
$printStat = $_POST["printStat"];
$fullname = $_SESSION["fullname"];
$employee_id = $_SESSION["employee_id"];



 if ($filename = $_FILES['attch']['name'] != NULL) {
        $filename = uniqid() . "_" . time(); // 5dab1961e93a7-1571494241
        $extension = pathinfo($_FILES["attch"]["name"], PATHINFO_EXTENSION); // jpg
        $fileAttach = $filename . "." . $extension; // 5dab1961e93a7_1571494241.jpg
// $filename = $_FILES['attch']['name'];
        if($printStat=='Wait Payment'){
        $location = "upload/invoice/" . $login_id;
        }else{
          $location = "upload/receipt/" . $login_id;  
        }
        if (!is_dir($location)) {
            mkdir($location, 0755);
        }
        $location .= "/" . $fileAttach;
        move_uploaded_file($_FILES["attch"]["tmp_name"], $location);
        $img_ecpt = $location;
    } else {
        $img_ecpt = '';

    }





$register = $process->uploadInvoice($id, $img_ecpt,$printStat,$fullname);
echo "1|" . $id . "|" .  $img_ecpt."|".$printStat."|".$fullname;

if ($register) {
    echo "1";
} else {
    echo "2";
}


?>