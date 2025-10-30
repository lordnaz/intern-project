<?php

require_once("_process.php");

$id = $_POST["identifier"];

$accept = $process->approveMeeting($id);

echo "1|".$accept;
?>