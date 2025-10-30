<?php

require_once("_process.php");
$client_approval = $_POST["client_approval"];
$login_id = $_SESSION["loginID"];
$id = $_POST["id"];
$fullname = $_SESSION["fullname"];
$employee_id = $_SESSION["employee_id"];
if ($client_approval == 'Approved') {
    $print_type = $_POST["print_type"];
//    echo"sini";
    $register = $process->approvedClient($id, $client_approval, $print_type, $fullname);
    echo "1|" . $id . "|" . $client_approval . "|" . $print_type . "|" . $fullname;
} else {


    if ($filename = $_FILES['attch']['name'] != NULL) {
        $filename = uniqid() . "_" . time(); // 5dab1961e93a7-1571494241
        $extension = pathinfo($_FILES["attch"]["name"], PATHINFO_EXTENSION); // jpg
        $fileAttach = $filename . "." . $extension; // 5dab1961e93a7_1571494241.jpg
// $filename = $_FILES['attch']['name'];
        $location = "upload/attachment/" . $login_id;
        if (!is_dir($location)) {
            mkdir($location, 0755);
        }
        $location .= "/" . $fileAttach;
        move_uploaded_file($_FILES["attch"]["tmp_name"], $location);
        $img_ecpt = $location;
    } else {
        $img_ecpt = '';
    }

    $fullname = $_SESSION["fullname"];


    $id = $_POST["id"];
    $client_approval = $_POST["client_approval"];
    $desc = $_POST["desc"];

    $register = $process->rejectedClient($id, $client_approval, $desc, $img_ecpt, $fullname);
    echo "1|" . $id . "|" . $client_approval . "|" . $desc . "|" . $img_ecpt . "|" . $fullname;
}


if ($register) {
    echo "1";
} else {
    echo "2";
}
?>