<?php

require_once("_process.php");

$requester = $_POST["requester"];
$description = $_POST["description"];
$type = $_POST["type"];
$startdate = $_POST["startdate"];
$enddate = $_POST["enddate"];

$startdate = date("Y-m-d H:i:s", strtotime($startdate));
$enddate = date("Y-m-d H:i:s", strtotime($enddate));

$leaveReq = $process->requestLeave($requester, $description, $type, $startdate, $enddate);

if ($leaveReq) {

	$leaveList = $process->getAllLeave();

	$result = '';

	$result .='
	<table id="example3" class="table table-bordered table-hover table-responsive-lg">
	    <thead>
	        <tr>
	            <th>Requester</th>
	            <th>type</th>
	            <th>Description</th>
	            <th>Time Start</th>
	            <th>Time End</th>
	        </tr>
	    </thead>
	    <tbody class="tbody">';

	$loop=0;
	$count = count(array_filter($leaveList));

	if($count!=0){
		while($loop<$count){
				$result .='
				<tr>
	                <td>'.$leaveList[$loop]["req_name"].'</td>
	                <td>'.$leaveList[$loop]["type"].'</td>
	                <td>'.$leaveList[$loop]["description"].'</td>
	                <td>'.$leaveList[$loop]["date_start"].'</td>
	                <td>'.$leaveList[$loop]["date_end"].'</td>
	            </tr>';
			$loop++;
		}
	}

	$result .='</tbody></table>';

    echo "1|".$result;
}
else{
    echo "2|";
}

// echo "1|".$id."|".$fullname."|".$description."|".$department."|".$startdate."|".$enddate;

?>