<?php

require_once("_process.php");

$invName = $_POST["invName"];
$quantity = $_POST["quantity"];
$price = $_POST["price"];
$desc = $_POST["desc"];


$new = $process->newRestock($invName, $quantity, $price, $desc);

if ($new) {
    echo "1";
} else {
    echo "2";
}

?>