
<?php

$from_date = $_POST["from_date"];
$to_date = $_POST["to_date"];
//filter.php  
if (isset($_POST["from_date"], $_POST["to_date"])) {


    require_once("_process.php");
//echo "sini1";
    $listCompleteJob = $process->getAllListReport($from_date, $to_date);
    $output = '';
    $output .= '  
           <table class="table table-bordered">  
                 <tr>
                                <th>Job ID</th>
                                <th>Project Name</th>
                                <th>Company</th>
                                <th>Person Incharge</th>
                                <th>Printing Type</th>
                                <th>Delivery Type</th>
                                <th>Created At</th>
                                <th>Status</th>

                            </tr>
      ';

        if ($listCompleteJob == NULL) {
            $output .= '  
                <tr>  
                     <td colspan="8">No Order Found</td>  
                </tr>  
           ';
        }

    foreach ($listCompleteJob as $listCompleteJobs) {


        $output .= '  
                     <tr>  
                          <td>' . $listCompleteJobs["job_id"] . '</td>  
                          <td>' . $listCompleteJobs["project_name"] . '</td>  
                          <td>' . $listCompleteJobs["company"] . '</td>  
                          <td>' . $listCompleteJobs["pic"] . '</td>  
                          <td>' . $listCompleteJobs["printing_type"] . '</td>  
                          <td>' . $listCompleteJobs["delivery_type"] . '</td>  
                          <td>' . $listCompleteJobs["created_at"] . '</td>  
                          <td>' . $listCompleteJobs["job_status"] . '</td>  
                     </tr>  
                ';



    }
} else {
    $output .= '  
                <tr>  
                     <td colspan="6">No Order Found</td>  
                </tr>  
           ';
}
$output .= '</table>';
echo $output;
?>