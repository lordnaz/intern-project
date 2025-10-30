<?php

require_once("_process.php");


$wb1 = $_POST["wb1"];
$update = $process->updateStock($wb1, 1);
$wb2 = $_POST["wb2"];
$update = $process->updateStock($wb2, 2);
$wb3 = $_POST["wb3"];
$update = $process->updateStock($wb3, 3);
$wb4 = $_POST["wb4"];
$update = $process->updateStock($wb4, 4);



$pb1 = $_POST["pb1"];
$update = $process->updateStock($pb1, 5);
$pb2 = $_POST["pb2"];
$update = $process->updateStock($pb2, 6);
$pb3 = $_POST["pb3"];
$update = $process->updateStock($pb3, 7);



$nb1 = $_POST["nb1"];
$update = $process->updateStock($nb1, 8);
$nb2 = $_POST["nb2"];
$update = $process->updateStock($nb2, 9);



$sm1 = $_POST["sm1"];
$update = $process->updateStock($sm1, 10);
$sm2 = $_POST["sm2"];
$update = $process->updateStock($sm2, 11);



$ac1 = $_POST["ac1"];
$update = $process->updateStock($ac1, 12);



$ap1 = $_POST["ap1"];
$update = $process->updateStock($ap1, 13);
$ap2 = $_POST["ap2"];
$update = $process->updateStock($ap2, 14);
$ap3 = $_POST["ap3"];
$update = $process->updateStock($ap3, 15);
$ap4 = $_POST["ap4"];
$update = $process->updateStock($ap4, 16);



$ev1 = $_POST["ev1"];
$update = $process->updateStock($ev1, 17);
$ev2 = $_POST["ev2"];
$update = $process->updateStock($ev2, 18);



$lh1 = $_POST["lh1"];
$update = $process->updateStock($lh1, 19);
$lh2 = $_POST["lh2"];
$update = $process->updateStock($lh2, 20);
$lh3 = $_POST["lh3"];
$update = $process->updateStock($lh3, 21);
$lh4 = $_POST["lh4"];
$update = $process->updateStock($lh4, 22);
$lh5 = $_POST["lh5"];
$update = $process->updateStock($lh5, 23);



$iv1 = $_POST["iv1"];
$update = $process->updateStock($iv1, 24);
$iv2 = $_POST["iv2"];
$update = $process->updateStock($iv2, 25);



$cp1 = $_POST["cp1"];
$update = $process->updateStock($cp1, 26);


echo "1";



?>