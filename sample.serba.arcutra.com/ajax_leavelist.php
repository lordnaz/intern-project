<?php

require_once("_process.php");

$date_picked = $_POST["formattedDate"];

$datestart = date("Y-m-d 00:00:00", strtotime($date_picked));
$dateend = date("Y-m-d 23:59:59", strtotime($date_picked));


$leaveList = $process->findLeaveByDate($datestart, $dateend);
$result = '';

$result .='
<table id="example11" class="table table-bordered table-hover table-responsive-lg">
    <thead>
        <tr>
            <th>Requester</th>
            <th>Type</th>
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
                <td>'.$leaveList[$loop]["date_start"].'</td>
                <td>'.$leaveList[$loop]["date_end"].'</td>
            </tr>';
		$loop++;
	}
}

$result .='</tbody></table>';

echo $result;

?>