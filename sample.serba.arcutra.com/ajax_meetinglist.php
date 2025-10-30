<?php

require_once("_process.php");

$date_picked = $_POST["formattedDate"];

$datestart = date("Y-m-d 00:00:00", strtotime($date_picked));
$dateend = date("Y-m-d 23:59:59", strtotime($date_picked));


$meetingList = $process->findMeetingByDate($datestart, $dateend);
$result = '';

$result .='
<table id="example1" class="table table-bordered table-hover table-responsive-lg">
    <thead>
        <tr>
            <th>Requester</th>
            <th>Time Start</th>
            <th>Time End</th>
            <th>Department</th>
        </tr>
    </thead>
    <tbody class="tbody">';
$loop=0;
$count = count(array_filter($meetingList));


if($count!=0){
	while($loop<$count){
			$result .='
			<tr>
                <td>'.$meetingList[$loop]["req_name"].'</td>
                <td>'.$meetingList[$loop]["date_start"].'</td>
                <td>'.$meetingList[$loop]["date_end"].'</td>
                <td>'.$meetingList[$loop]["department"].'</td>
            </tr>';
		$loop++;
	}
}

$result .='</tbody></table>';

echo $result;

?>