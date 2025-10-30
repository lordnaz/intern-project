<?php

require_once("_process.php");

$id = $_SESSION["loginID"];
$fullname = $_SESSION["fullname"];
$description = $_POST["description"];
$department = $_POST["department"];
$startdate = $_POST["startdate"];
$enddate = $_POST["enddate"];

$startdate = date("Y-m-d H:i:s", strtotime($startdate));
$enddate = date("Y-m-d H:i:s", strtotime($enddate));

$meetingList = $process->requestMeeting($id, $fullname, $description, $department, $startdate, $enddate);

if ($meetingList) {
    echo "1|";
}
else{
    echo "2|";
}

// echo "1|".$id."|".$fullname."|".$description."|".$department."|".$startdate."|".$enddate;

?>