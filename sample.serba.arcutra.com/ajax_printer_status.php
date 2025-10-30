<?php

require_once("_process.php");



$printer_incharge = $_POST["printer_incharge"];
$id = $_POST["id"];

    
//    echo"sini";
$register = $process->printIncharge($id, $printer_incharge);
echo "1|" . $id . "|" . $printer_incharge;



if ($register) {
    echo "1";
} else {
    echo "2";
}


?>