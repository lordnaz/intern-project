<?php
include_once("header.php");

// var_dump($_SESSION["roles"]);
include("nav.php");
$roles = $_SESSION["roles"];
$listJobsuper = $process->getAllListUserApproval();
$listJob = $process->getAllOrder();
$listPrintingAll = $process->getPrintingAll();
$listDeliveryAll = $process->getDeliveryAll();
// echo $_SESSION["roles"];

$meetingList = $process->getAllMeeting();

$leaveList = $process->getAllLeave();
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
                            <h3 class="card-title">Job Status</h3>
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
                                    <?php if ($status == 'Artwork Sent') : ?>
                                        <center>
                                            <button class = "complete btn btn-success btn-xs" data-fpid = "<?php echo $jobIDs ?>" printType = "Received" delvType = "" >Received</button>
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
                                        <th>Artwork</th>
                                        <th>Comment</th>
                                        <th>Designer</th>
                                        <th>Project Name</th>
                                        <th>Printing Type</th>
                                        <th>Delivery Type</th>


                                        <th>Action</th>

                                    </tr>
                                </thead>

                                <?php
                                foreach ($listJobsuper as $listJobsSuperadmin) {

                                    $designID = $listJobsSuperadmin['design_id'];
                                    $attachment = $listJobsSuperadmin['image'];
                                    $bossApproval = $listJobsSuperadmin['boss_approval'];
                                    $clientApproval = $listJobsSuperadmin['client_approval'];
                                    $designer = $listJobsSuperadmin['designer'];
                                    $client_description = $listJobsSuperadmin['client_description'];
                                    $projName = $listJobsSuperadmin['project_name'];
                                    $printing_type = $listJobsSuperadmin['printing_type'];
                                    $dellivery_type = $listJobsSuperadmin['dellivery_type'];

                                    //$input = 1;
                                    $jobIDs = str_pad($designID, 3, "0", STR_PAD_LEFT);  // produces "0001"
                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";

                                    echo "<td><a href='./$attachment' target='_blank'>Designer Artwork</a></td>";
                                    echo "<td>$client_description</td>";

                                    echo "<td>$designer</td>";
                                    echo "<td>$projName</td>";
                                    echo "<td>$printing_type</td>";
                                    echo "<td>$dellivery_type</td>";
                                    ?>

                                    <?php echo "</td><td>"; ?>

                                    <?php if ($clientApproval == 'Rejected' || $clientApproval == 'Approved') : ?>
                                        <center> <?php echo $clientApproval ?></center>
                                    <?php else: ?>  
                                        <div class="col-lg-12 ">
                                            <div class="row">

                                                <div class="col-6">

                                                    <button class="reject btn btn-danger btn-xs" data-fpid="<?php echo $jobIDs ?>" statusApp="reject" style="">Reject</button>

                                                </div>
                                                <div class="col-6" >

                                                    <button class="approve btn btn-success btn-xs" data-fpid="<?php echo $designID ?>" statusApp="Approved" printType="<?php echo $printing_type ?>"style=" margin-left: 50px ; float: right;">Approve</button>

                                                </div>
                                            </div>
                                        </div>
                                    <?php endif ?>

                                    <?php
                                    echo"</tr>";
                                }
                                ?>

                            </table>
                        </div>

                        <!-- /.card-body -->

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
                                        <th>Company</th>
                                        <th>Person Incharge</th>
                                        <th>Printing Type</th>
                                        <!--<th>Status</th>-->
                                        <th>Attachment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <?php
                                foreach ($listPrintingAll as $listPrintingAlls) {

                                    $jobID = $listPrintingAlls['design_id'];
                                    $projName = $listPrintingAlls['project_name'];
                                    $company = $listPrintingAlls['company'];
                                    $pic = $listPrintingAlls['pic'];
                                    $printBy = $listPrintingAlls['type_printing'];
                                    $printStatus = $listPrintingAlls['print_status'];
                                    $receipt = $listPrintingAlls['receipt'];
                                    $invoice = $listPrintingAlls['invoice'];
                                    //$input = 1;
                                    $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                    echo "<tr>";
                                    echo "<td>$jobIDs</td>";
                                    echo "<td>$projName</td>";
                                    echo "<td>$company</td>";
                                    echo "<td>$pic</td>";
                                    echo "<td>$printBy</td>";
//                                    echo "<td>$printStatus</td>";
                                    echo "</td><td>";

                                    if ($invoice != null) {
                                        echo"INVOICE:<br>";
                                        echo "<a href='./$invoice' target='_blank'>View Invoice</a>";
                                    }

                                    if ($receipt != null) {

                                        echo"<br>RECEIPT :<br>";

                                        echo "<a href='./$receipt' target='_blank'>View Receipt</a>";
                                    }

                                    echo "</td><td>";
                                    ?>
                                    <?php if ($printStatus == 'Sent Artwork' || $printStatus == 'Ready To Collect') : ?>

                                        <center>

                                            <button class="received btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>" printStatus="Received">Received</button>
                                        </center>
                                    <?php elseif ($printStatus == 'Wait Payment'): ?>

                                        <center>

                                            <button class="upload btn btn-warning btn-xs" data-fpid="<?php echo $jobIDs ?>" printStat="Ready To Collect" delType="<?php echo $deliveryType ?>" description="">Upload Receipt</button>
                                        </center>
                                    <?php else: ?>

                                        <?php echo $printStatus ?>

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

                                    echo"Tracking Number :<br>";
                                    echo"$track_no ";


                                    echo "</td><td>";
                                    ?>                          
                                    <?php if ($printStatus == 'Tracking Number Updated') : ?>
                                        <center>

                                            <button class="received btn btn-success btn-xs" data-fpid="<?php echo $jobIDs ?>"  printStatus="Received" delType="<?php echo $deliveryType ?>" description="">Received</button>
                                        </center>
                                    <?php else: ?>
                                        <?php
                                        if ($deliveryType == 'Delivery' && $printStatus == 'Order Delivery In Progress') {

                                            echo "$printStatus<br>";

                                            echo"Tracking Number :<br>";
                                            echo"$track_no ";
                                        } else {
                                            echo "$printStatus";
                                        }
                                        ?>
                                    <?php endif ?> 
                                    <?php
                                    echo"</tr>";
                                }
                                ?>

                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
    </section>
</div>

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

        $("#example11").DataTable();
        $("#example1").DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
        $('#example4').DataTable();
        $('#example5').DataTable();

        var roles, baseurl;
        roles = <?php echo json_encode($_SESSION["roles"]); ?>;
        baseurl = <?php echo json_encode($baseURL); ?>;
        // console.log("URL: "+baseurl+"/usr_main.php");

        if (roles == 'printer') {
            window.location.replace(baseurl + "/prt_main.php");
        } else if (roles == 'admin') {

            window.location.replace(baseurl + "/adm_main.php");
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


        $(".complete").click(function () {
            var id = $(this).data("fpid");
            var print_type = $(this).attr("printType");
            var delv_type = $(this).attr("delvType");
//                                                    var delete_id = $(this).attr("id");

            console.log("id approve: " + id);
            console.log("printing type: " + print_type);
            console.log("delivery type: " + delv_type);
            if (id) {
                $.ajax({
                    url: "ajax_received_order.php",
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
        $(".approve").click(function () {
            var id = $(this).data("fpid");
            var client_approval = $(this).attr("statusApp");
            var print_type = $(this).attr("printType");
//                                                    var delete_id = $(this).attr("id");

            console.log("id approve: " + id);
            console.log("status approve: " + client_approval);
            console.log("print type: " + print_type);
            if (id) {
                $.ajax({
                    url: "ajax_client_approval.php",
                    method: 'POST',
                    data: {id, client_approval, print_type},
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
        $(".upload").click(function () {
            var id = $(this).data("fpid");
//                                                    var delete_id = $(this).attr("id");
            window.location.href = "updated_new_attach.php?id=" + id;
            console.log("id approve: " + id);
        });
        $(".received").click(function () {
            var id = $(this).data("fpid");
            var print_status = $(this).attr("printStatus");
//                                                    var delete_id = $(this).attr("id");

            console.log("id approve: " + id);
            console.log("print status: " + print_status);
            if (id) {
                $.ajax({
                    url: "ajax_client_received.php",
                    method: 'POST',
                    data: {id, print_status},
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

    });
</script>
<!--
<script>


    $(function () {
        $("#example1").DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
        $('#example4').DataTable();
        $('#example5').DataTable({
            "pageLength": 5,
            "autoWidth": false,
        });
    });
</script>-->


<?php
include_once('footer.php');
?>
