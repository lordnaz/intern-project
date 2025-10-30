<?php
include_once("header.php");



$roles = $_SESSION["roles"];
$listJobCreated = $process->getAllOrderCreated();
$listJobUploaded = $process->getAllListSuperadmin();
$listJob = $process->getAllOrder();
$listPrinting = $process->getListPrinting();
$listDeliveryAll = $process->getDeliveryAll();

$meetingList = $process->getAllMeeting();

$leaveList = $process->getAllLeave();
include("nav.php");
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <br>

    <!--<div class="content">-->
    <section class="content">
        <div class="container-fluid">

            <!--<div class="row">-->
            <div class="row">
                <div class="col-md-12">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Approved Appointment List</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <!-- Calendar -->
                                            <div class="card bg-gradient-success">
                                                <div class="card-header border-0">

                                                    <h3 class="card-title">
                                                        <i class="far fa-calendar-alt"></i>
                                                        Date Picker
                                                    </h3>

                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                    </div>
                                                    <!-- /. tools -->
                                                </div>
                                                <!-- /.card-header -->
                                                <div class="card-body pt-0">
                                                    <!--The calendar -->
                                                    <!-- <div id="calendar" style="width: 100%"></div> -->

                                                    <div style="overflow:hidden; width: 100%;">
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div id="datetimepicker13"></div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <!-- /.card-body -->
                                            </div>
                                            <!-- /.card -->
                                        </div>

                                        <div class="col-lg-8 meeting_sect">
                                            <table id="example1" class="table table-bordered table-hover table-responsive-lg">
                                                <thead>
                                                    <tr>
                                                        <th>Requester</th>
                                                        <th>Time Start</th>
                                                        <th>Time End</th>
                                                        <th>Department</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="tbody">
                                                    <?php
                                                    $max = count(array_filter($meetingList));
                                                    $count = 0;

                                                    while ($count < $max) {
                                                        $no = $count + 1;
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $meetingList[$count]["req_name"]; ?></td>
                                                            <td><?php echo $meetingList[$count]["date_start"]; ?></td>
                                                            <td><?php echo $meetingList[$count]["date_end"]; ?></td>
                                                            <td><?php echo $meetingList[$count]["department"]; ?></td>
                                                        </tr>
                                                        <?php
                                                        $count++;
                                                    }
                                                    ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <br>
                                    <div class="row" style="text-align: center;">
                                        <div class="col-lg-12">
                                            <button class="meeting btn btn-success btn-xs">Submit</button>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                            <!-- /.card -->
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Approved Staff Leaves</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-warning btn-sm" data-card-widget="collapse">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-lg-4">
                                            <!-- Calendar -->
                                            <div class="card bg-gradient-warning">
                                                <div class="card-header border-0">

                                                    <h3 class="card-title">
                                                        <i class="far fa-calendar-alt"></i>
                                                        Date Picker
                                                    </h3>

                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-warning btn-sm" data-card-widget="collapse">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                    </div>
                                                    <!-- /. tools -->
                                                </div>
                                                <!-- /.card-header -->
                                                <div class="card-body pt-0">
                                                    <!--The calendar -->
                                                    <!-- <div id="calendar" style="width: 100%"></div> -->

                                                    <div style="overflow:hidden; width: 100%;">
                                                        <div class="form-group">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div id="datetimepicker14"></div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <!-- /.card-body -->
                                            </div>
                                            <!-- /.card -->
                                        </div>

                                        <div class="col-lg-8 leave_sect">
                                            <table id="example11" class="table table-bordered table-hover table-responsive-lg">
                                                <thead>
                                                    <tr>
                                                        <th>Requester</th>
                                                        <th>Type</th>
                                                        <th>Time Start</th>
                                                        <th>Time End</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="tbody">
                                                    <?php
                                                    $max = count(array_filter($leaveList));
                                                    $count = 0;

                                                    while ($count < $max) {
                                                        $no = $count + 1;
                                                        ?>
                                                        <tr>
                                                            <td><?php echo $leaveList[$count]["req_name"]; ?></td>
                                                            <td><?php echo $leaveList[$count]["type"]; ?></td>
                                                            <td><?php echo $leaveList[$count]["date_start"]; ?></td>
                                                            <td><?php echo $leaveList[$count]["date_end"]; ?></td>
                                                        </tr>
                                                        <?php
                                                        $count++;
                                                    }
                                                    ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <br>
                                    <div class="row" style="text-align: center;">
                                        <div class="col-lg-12">
                                            <button class="leaves btn btn-warning btn-xs">Submit</button>
                                        </div>
                                    </div>

                                </div>
                                <!-- /.card-body -->
                            </div>
                            <!-- /.card -->
                            <!-- /.card -->
                        </div>
                    </div>



                </div>
            </div>


            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">New Job</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example2" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Job ID</th>
                                        <th>Project Name</th>
                                        <th>Company</th>
                                        <th>Person Incharge</th>
                                        <th>Attachment</th>
                                        <th>Proof HOD</th>
                                        <th>Job Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <?php
                                foreach ($listJobCreated as $listJobCreateds) {

                                    $jobID = $listJobCreateds['job_id'];
                                    $projName = $listJobCreateds['project_name'];
                                    $company = $listJobCreateds['company'];
                                    $pic = $listJobCreateds['pic'];
                                    $artwork_attchmnt = $listJobCreateds['artwork_attchmnt'];
                                    $proof_hod_attch = $listJobCreateds['proof_hod_attch'];
                                    $job_option = $listJobCreateds['job_option'];
                                    $status = $listJobCreateds['order_status'];
                                    //$input = 1;
                                    $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";
                                    echo "<td>$projName</td>";
                                    echo "<td>$company</td>";
                                    echo "<td>$pic</td>";

                                    if ($artwork_attchmnt == NULL) {
                                        echo "<td>$artwork_attchmnt</td>";
                                    } else {
                                        echo "<td><a href='./$artwork_attchmnt' target='_blank'>Attachment</a></td>";
                                    }

                                    if ($proof_hod_attch == NULL) {
                                        echo "<td>$proof_hod_attch</td>";
                                    } else {
                                        echo "<td><a href='./$proof_hod_attch' target='_blank'>Proof Hod</a></td>";
                                    }

                                    echo "<td> $job_option</td>";
                                    echo "<td> $status</td>";
                                    ?>


                                    <?php echo "</td><td>"; ?>


                                    <?php if ($status == "Order Created") : ?>

                                        <center>

                                            <button class="accept btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" orderAcc="Order Accepted">Accept</button>
                                        </center>
                                    <?php else: ?> 

                                        <center>
                                            <?php echo"<a href=\"updated_new_order.php?id=$jobIDs\"<a class='btn btn-app' id='test' ><i class='fas fa-edit'></i> Edit</a></a><br>" ?>
                                                                                        <!--<button class="accept btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printStat="Wait Invoice" delType="<?php echo $deliveryType ?>" description="" disabled="disabled">Accept</button>-->
                                        </center>
                                    <?php endif ?>



                                    <?php
                                    echo"</tr>";
                                }
                                ?>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Job Status</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example6" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Job ID</th>
                                        <th>Project Name</th>
                                        <th>Company</th>
                                        <th>Person Incharge</th>
                                        <th>Attachment</th>
                                        <th>Proof HOD</th>
                                        <th>Printing Type</th>
                                        <th>Delivery Type</th>
                                        <th>Created At</th>
                                        <!-- <th>Modify At</th> -->
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <?php
                                foreach ($listJob as $listJobs) {

                                    $jobID = $listJobs['job_id'];
                                    $projName = $listJobs['project_name'];
                                    $company = $listJobs['company'];
                                    $pic = $listJobs['pic'];
                                    $artwork_attchmnt = $listJobs['artwork_attchmnt'];
                                    $proof_hod_attch = $listJobs['proof_hod_attch'];
                                    $delivery_type = $listJobs['delivery_type'];
                                    $printing_type = $listJobs['printing_type'];
                                    $created_at = $listJobs['created_at'];
                                    $modify_at = $listJobs['modify_at'];
                                    $status = $listJobs['job_status'];
                                    //$input = 1;
                                    $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";
                                    echo "<td>$projName</td>";
                                    echo "<td>$company</td>";
                                    echo "<td>$pic</td>";

                                    if ($artwork_attchmnt == NULL) {
                                        echo "<td>$artwork_attchmnt</td>";
                                    } else {
                                        echo "<td><a href='./$artwork_attchmnt' target='_blank'>Attachment</a></td>";
                                    }

                                    if ($proof_hod_attch == NULL) {
                                        echo "<td>$proof_hod_attch</td>";
                                    } else {
                                        echo "<td><a href='./$proof_hod_attch' target='_blank'>Proof Hod</a></td>";
                                    }

                                    echo "<td>$printing_type</td>";
                                    echo "<td>$delivery_type</td>";
                                    echo "<td>$created_at</td>";
                                    // echo "<td>$modify_at</td>";
                                    echo "</td><td>";
                                    ?>
                                    <?php if ($status == 'Completed') : ?>
                                        <center>
                                            <button class = "approve btn btn-success btn-xs" data-fpid = "<?php echo $jobIDs ?>" printType = "<?php echo $printing_type ?>" delvType = "" >Send Email</button>
                                        </center>
                                    <?php else: ?>
                                        <?php
                                        echo "$status";
                                        ?>
                                    <?php endif ?>
                                    <?php
                                    echo"</tr>";
                                }
                                ?>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>



                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Job List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example3" class="table_list table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Job ID</th>
                                        <th>Designer</th>
                                        <th>Boss Approval</th>
                                        <th>Client Approval</th>
                                        <th>Printing Status</th>
                                        <th>Delivery Status</th>
                                        <th>Artwork</th>

                                        <th>Action</th>

                                    </tr>
                                </thead>

                                <?php
                                foreach ($listJobUploaded as $listJobUploadeds) {

                                    $jobID = $listJobUploadeds['design_id'];
                                    $designer = $listJobUploadeds['designer'];
                                    $boss_approval = $listJobUploadeds['boss_approval'];
                                    $client_approval = $listJobUploadeds['client_approval'];
                                    $art_work = $listJobUploadeds['image'];
                                    $printing_type = $listJobUploadeds['printing_type'];
                                    $delivery_type = $listJobUploadeds['delivery_type'];
                                    //$input = 1;
                                    $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";
                                    echo "<td>$designer</td>";
                                    echo "<td>$boss_approval</td>";
                                    echo "<td>$client_approval</td>";
                                    echo "<td>$printing_type</td>";
                                    echo "<td>$delivery_type</td>";

                                    $downloadpdf = $baseURL . $art_work;

                                    echo "<td><a href='./$art_work' target='_blank'>Designer Artwork</a></td>";


                                    echo "</td><td>";
                                    ?>
                                    <?php if ($client_approval == 'Rejected' || $boss_approval == 'Rejected') : ?>

                                        <div class = "col-6">

                                            <button class = "reject btn btn-warning btn-xs" data-fpid = "<?php echo $jobIDs ?>" statusApp = "reject" style = "">Upload New Design</button>

                                        </div>


                                                <!--echo "<a href=\"updated_new_order.php?id=$jobIDs\"<a class='btn btn-app' id='test' ><i class='fas fa-edit' disabled='disabled'></i> Edit</a></a><br>";-->

                                    <?php else: ?>
                                        <center>
                                            <?php
                                            echo "<a href=\"display_order.php?id=$jobIDs\"<a class='btn btn-app' id='test' ><i class='fas fa-edit'></i> Edit</a></a><br>";
                                            ?>
                                        </center>
                                    <?php endif ?>
                                    <?php
                                    echo"</tr>";
                                }
                                ?>

                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Printing</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example4" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Job ID</th>
                                        <th>Project Name</th>
                                        <th>Delivery Type</th>
                                        <th>Printing Type</th>
                                        <th>Printing By</th>
                                        <!--<th>Status</th>-->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <?php
                                foreach ($listPrinting as $listPrintings) {

                                    $jobID = $listPrintings['design_id'];
                                    $projName = $listPrintings['project_name'];
                                    $delivery_type = $listPrintings['delivery_type'];
                                    $printing_type = $listPrintings['printing_type'];
                                    $printBy = $listPrintings['type_printing'];
                                    $printStatus = $listPrintings['print_status'];

                                    //$input = 1;
                                    $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";
                                    echo "<td>$projName</td>";
                                    echo "<td>$delivery_type</td>";
                                    echo "<td>$printing_type</td>";
                                    echo "<td>$printBy</td>";
//                                    echo "<td>$printStatus</td>";

                                    echo "</td><td>";
                                    ?>
                                    <?php if ($printing_type == 'Printing') : ?>
                                        <?php if ($printBy == NULL) : ?>
                                            <center>
                                                <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printType="Internal Printing" delvType="<?php echo $delivery_type ?>">Internal</button>&nbsp;
                                                <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printType="External Printing" delvType="<?php echo $delivery_type ?>">External</button>
                                            </center>

                                        <?php elseif ($printStatus == 'Printing Ongoing' && $delivery_type != 'Delivery') : ?>
                                            <center>
                                                <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printType="Ongoing" delvType="" >Ready To Collect</button>
                                            </center>



                                        <?php else: ?>
                                            <?php echo $printStatus ?>
                                        <?php endif ?>


                                    <?php else: ?>

                                        <?php if ($delivery_type == 'Delivery') : ?>
                                            <center>

                                                <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printType="Artwork Sent" delvType="">Send Artwork</button>
                                            </center>

                                        <?php else: ?>
                                            <center>
                                                <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printType="Sent Artwork" disabled="disabled">Completed</button>
                                            </center>
                                        <?php endif ?>     
                                    <?php endif ?>
                                    <?php
                                    echo"</tr>";
                                }
                                ?>


                            </table>
                        </div>
                        <!-- /.card-body -->

                        <!-- /.card -->


                        <!-- /.card -->
                    </div>



                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Delivery</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example5" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Job ID</th>
                                        <th>Project Name</th>
                                        <th>Company</th>
                                        <th>Person Incharge</th>
                                        <th>Artwork</th>
                                        <th>Printing Type</th>
                                        <th>Delivery Type</th>
                                        <th>Tracking Number</th>
                                        <th>Action</th>


                                    </tr>
                                </thead>
                                <?php
                                foreach ($listDeliveryAll as $listDeliveryAlls) {

                                    $jobID = $listDeliveryAlls['design_id'];
                                    $projName = $listDeliveryAlls['project_name'];
                                    $company = $listDeliveryAlls['company'];
                                    $pic = $listDeliveryAlls['pic'];
                                    $deliveryType = $listDeliveryAlls['delivery_type'];
                                    $printBy = $listDeliveryAlls['type_printing'];
                                    $art_work = $listDeliveryAlls['image'];
                                    $printStatus = $listDeliveryAlls['print_status'];
                                    $track_no = $listDeliveryAlls['track_no'];

                                    //$input = 1;
                                    $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";
                                    echo "<td>$projName</td>";
                                    echo "<td>$company</td>";
                                    echo "<td>$pic</td>";
                                    echo "<td><a href='./$art_work' target='_blank'>Designer Artwork</a></td>";
                                    echo "<td>$printBy</td>";
                                    echo "<td>$deliveryType</td>";

                                    echo "</td><td>";

                                    // echo"Tracking Number :<br>";
                                    echo"$track_no ";

                                    echo "</td><td>";
                                    ?>
                                    <?php if ($printBy == 'Internal Printing') : ?>
                                        <?php if ($printBy == 'Internal Printing' && $printStatus == 'Artwork Sent') : ?>
                                            <center>

                                                <button class="btn-edit btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printStat="Tracking Number Updated" delType="<?php echo $deliveryType ?>" description="">Tracking Number</button>
                                            </center>

                                        <?php elseif ($printBy == 'Internal Printing' && $printStatus == 'Printing Ongoing'): ?>
                                            <center>

                                                <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printType="Artwork Sent" delvType="">Delivered</button>
                                            </center>
                                        <?php else: ?>
                                            <?php
                                            echo "$printStatus<br>";
                                            ?>

                                        <?php endif ?>  

                                    <?php else: ?>
                                        <?php
                                        echo "$printStatus<br>";
                                        ?>
                                    <?php endif ?>     

                                    <?php
                                    echo"</tr>";
                                }
                                ?>

                            </table>

                            <div id="modal-edit" class="modal" tabindex="-1" role="dialog">
                                <form id="form-edit" action="">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tracking Number</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <!--                                                    <label>Name: </label>-->
                                                    <input id="edit-name" class="form-control" type="hidden" name="name" value="" required>
                                                    <input id="edit-id" class="form-control" type="text" name="name" value="" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>





                    <!--                    <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title">Inventory</h3>
                                            </div>
                    
                                            <div class="card-body">
                                                <table id="example6" class="table table-bordered table-hover table-responsive-lg">
                                                    <thead>
                                                        <tr>
                                                            <th>Item ID</th>
                                                            <th>Name</th>
                                                            <th>Size</th>
                                                            <th>Type</th>
                                                            <th>Quantity</th>
                                                            <th>Last Updated</th>
                                                            <th>Status</th>
                    
                    
                    
                                                        </tr>
                                                    </thead>
                    
                    
                                                </table>
                                            </div>
                    
                                        </div>-->
                </div>
            </div>
            <!-- /.card -->
        </div>

    </section>

</div>

<!-- Main Footer -->
<footer class="main-footer small">
    <strong>Copyright &copy; 2020 Serba Dinamik Holdings Berhad</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.1
    </div>
</footer>


<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
    $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Validate -->
<script src="js/jquery.validate.js"></script>
<!-- Custom jQuery -->
<script type="text/javascript" src="js/main.js"></script>

<script type="text/javascript">
    $(document).ready(function () {


        var roles, baseurl;
        roles = <?php echo json_encode($_SESSION["roles"]); ?>;
        baseurl = <?php echo json_encode($baseURL); ?>;

//        $("#example11").DataTable();
//        $("#example1").DataTable();
//        $('#example2').DataTable();
//        $('#example3').DataTable();
//        $('#example4').DataTable();
//        $('#table_deliver').DataTable();
//        $('#example6').DataTable();

        // console.log("URL: "+baseurl+"/usr_main.php");

        if (roles == 'officer') {
            window.location.replace(baseurl + "/prt_main.php");
        } else {

        }


        $('#datetimepicker13').datetimepicker({
            format: 'L',
            inline: true,
            format: 'DD/MM/YYYY',
            sideBySide: true
        });
        $('#datetimepicker14').datetimepicker({
            format: 'L',
            inline: true,
            format: 'DD/MM/YYYY',
            sideBySide: true
        });
        $(".meeting").click(function () {

            var date_picked = $('#datetimepicker13').datetimepicker('viewDate');
            // alert(date_picked);

            console.log('data: ', date_picked._d);
            var strDateTime = date_picked._d;
            var myDate = new Date(strDateTime);
            var formattedDate = moment(myDate).format('YYYY-MM-DD');
            // alert(formattedDate);

            if (formattedDate) {
                $.ajax({
                    url: "ajax_meetinglist.php",
                    method: 'POST',
                    data: {formattedDate},
                    cache: true,
                    success: function (data) {

                        $('.meeting_sect').html(data);
                        $("#example1").DataTable();
                    }
                })
            }
        });
        $(".leaves").click(function () {

            var date_picked = $('#datetimepicker14').datetimepicker('viewDate');
            // alert(date_picked);

            console.log('data: ', date_picked._d);
            var strDateTime = date_picked._d;
            var myDate = new Date(strDateTime);
            var formattedDate = moment(myDate).format('YYYY-MM-DD');
            // alert(formattedDate);

            if (formattedDate) {
                $.ajax({
                    url: "ajax_leavelist.php",
                    method: 'POST',
                    data: {formattedDate},
                    cache: true,
                    success: function (data) {

                        $('.leave_sect').html(data);
                        $("#example11").DataTable();
                    }
                })
            }
        });
        $(".accept").click(function () {
            var id = $(this).data("fpid");
            var order = $(this).attr("orderAcc");
            console.log("id approve: " + id);
            console.log("order approve: " + order);
            if (id) {
                $.ajax({
                    url: "ajax_accept_order.php",
                    method: 'POST',
                    data: {id, order},
                    cache: true,
                    success: function (data) {
                        console.log("Ajax Data: " + data);
                        console.log("Masok Ajax");
                        // console.log("Masok Ajax");
                        var response = data.split("|");
                        //console.log("Response ajax: " + response[1]);
                        if (response[0] == 1) {
                            console.log("Come Ajax");
                            window.location.href = "main.php";
//                                                                        location.reload();
                        }
                    }
                })
            }
        });
        $(".approve").click(function () {
            var id = $(this).data("fpid");
            var print_type = $(this).attr("printType");
            var delv_type = $(this).attr("delvType");
//                                                    var delete_id = $(this).attr("id");

            console.log("id approve: " + id);
            console.log("printing type: " + print_type);
            console.log("delivery type: " + delv_type);
            if (id) {
                $.ajax({
                    url: "ajax_printer_type.php",
                    method: 'POST',
                    data: {id, print_type, delv_type},
                    cache: true,
                    success: function (data) {
                        console.log("Ajax Data: " + data);
                        console.log("Masok Ajax");
                        // console.log("Masok Ajax");
                        var response = data.split("|");
                        //console.log("Response ajax: " + response[1]);
                        if (response[0] == 1) {
                            console.log("Come Ajax");
                            window.location.href = "main.php";
//                                                                        location.reload();
                        }
                    }
                })
            }
        });
        $(".update").click(function () {
            var id = $(this).data("fpid");
            var printStat = $(this).attr("printStat");
            var delType = $(this).attr("delType");
            var description = $(this).attr("description");
//                                                    var delete_id = $(this).attr("id");

            console.log("id approve: " + id);
            console.log("printing status: " + printStat);
            console.log("delivery type: " + delType);
            console.log("description: " + description);
            if (id) {
                $.ajax({
                    url: "ajax_delivery_update.php",
                    method: 'POST',
                    data: {id, printStat, delType, description},
                    cache: true,
                    success: function (data) {
                        console.log("Ajax Data: " + data);
                        console.log("Masok Ajax");
                        // console.log("Masok Ajax");
                        var response = data.split("|");
                        //console.log("Response ajax: " + response[1]);
                        if (response[0] == 1) {
                            console.log("Come Ajax");
                            window.location.href = "main.php";
//                                                                        location.reload();
                        }
                    }
                })
            }
        });

        $(".reject").click(function () {
            var id = $(this).data("fpid");

//                                                    var delete_id = $(this).attr("id");
            window.location.href = "updated_new_order.php?id=" + id;
            console.log("id approve: " + id);


        });

    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        var table = $('#example5').DataTable({
            'columnDefs': [
                {
//            'targets': 9,
                    'data': null,
                    'searchable': false,
                    'orderable': false,
//            'defaultContent': '<button type="button" class="btn btn-primary btn-edit">Edit</button>'
                }
            ]
        });
        // Handle click on "Edit" button
        // NOTE: Doesn't work on pages other than first
        $('#example5').on('click', '.btn-edit', function () {
            // Reset form
            $('#form-edit').get(0).reset();
            // Store current row
            $('#modal-edit').data('row', $(this).closest('tr'));
            // Show dialog
            $('#modal-edit').modal('show');
        });
        // Handle modal shown event
        $('#modal-edit').on('shown.bs.modal', function (e) {
            // Get row data
            var data = table.row($(this).data('row')).data();
            // Set initial data
            data[1] = "Please Insert Tracking Number";
            $('#edit-name').val(data[0]).focus();
            $('#edit-id').val(data[1]).focus();
        });
        // Handle form submission event
        $('#form-edit').on('submit', function (e) {
            e.preventDefault();
            // Hide dialog
            $('#modal-edit').modal('hide');
            // Update table data
            var row = $('#modal-edit').data('row');
            var data = table.row(row).data();
            data[0] = $('#edit-name').val();
            data[1] = $('#edit-id').val();
//                                                        table.row(row).data(data).invalidate();
            console.log("id approve 1: " + data[0]);
            console.log("id approve 2: " + data[1]);
            // Refresh table
            var printStat = "Tracking Number Updated";
            var id = data[0];
            var description = data[1];
            if (id) {
                $.ajax({
                    url: "ajax_delivery_update.php",
                    method: 'POST',
                    data: {id, description, printStat},
                    cache: true,
                    success: function (data) {
                        console.log("Ajax Data: " + data);
                        console.log("Masok Ajax");
                        // console.log("Masok Ajax");
                        var response = data.split("|");
                        //console.log("Response ajax: " + response[1]);
                        if (response[0] == 1) {
                            console.log("Come Ajax");
                            window.location.href = "main.php";
//                                                                        location.reload();
                        }
                    }
                })
            }




            table.draw(false);
        });
    });

</script>
<script>
    $(function () {
        $("#example11").DataTable();
        $("#example1").DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
        $('#example4').DataTable();
        $('#example5').DataTable();
        $('#example6').DataTable();
        $('#example9').DataTable({
            "pageLength": 7,
            "autoWidth": false,
        });
    });
</script>


<?php
include_once('footer.php');
?>
