<?php

require_once("_process.php");

$login_id = $_SESSION["loginID"];
$id = $_POST["id"];
$fullname = $_POST["fullname"];
$status_design = $_POST["status_design"];
$bos_approval = $_POST["bos_approval"];
$client_approval = $_POST["client_approval"];
$employee_id = $_SESSION["employee_id"];


 if ($filename = $_FILES['attch']['name'] != NULL) {
        $filename = uniqid() . "_" . time(); // 5dab1961e93a7-1571494241
        $extension = pathinfo($_FILES["attch"]["name"], PATHINFO_EXTENSION); // jpg
        $fileAttach = $filename . "." . $extension; // 5dab1961e93a7_1571494241.jpg
// $filename = $_FILES['attch']['name'];
        $location = "upload/attachment/design/" . $login_id;
        if (!is_dir($location)) {
            mkdir($location, 0755);
        }
        $location .= "/" . $fileAttach;
        move_uploaded_file($_FILES["attch"]["tmp_name"], $location);
        $img_ecpt = $location;
    } else {
        $img_ecpt = '';

    }








$register = $process->newUpdateOrder($id, $fullname, $status_design, $img_ecpt, $bos_approval, $client_approval);
echo "1|" . $id . "|" . $fullname . "|" . $status_design . "|" . $bos_approval . "|" . $img_ecpt . "|" . $client_approval;

if ($register) {
    echo "1";
} else {
    echo "2";
}


?>