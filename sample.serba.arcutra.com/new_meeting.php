<?php
include_once("header.php");

include("nav.php");

// $req_id = $_SESSION["roles"];

$meetingList = $process->getAllMeeting();

$ownList = $process->getAllMeetingByReqID();
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">REQUEST</span> <span style="color: #28a745">MEETING</span></h3>
            </div>

            <div class="row ">

                <div class="col-md-12">
                    <div class="card card-primary">
                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="new_meeting" class="new_meeting text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">
                                        <input type="hidden" class="form-control" value="In Progress" name="status" id="status" style="border-radius: 25px;"><br>
                                        <input type="hidden" class="form-control" value="Order Created" name="order_status" id="order_status" style="border-radius: 25px;"><br>
                                        <div class="row">
                                            <div class="col-lg-6">

                                                <div class="form-group row">
                                                    <label for="description" class="col-sm-3 col-form-label">Description</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" id="description" name="description" placeholder="Meeting Description" rows="5"></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="department" class="col-sm-3 col-form-label">Department</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="department" name="department" placeholder="Department">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="startdate" class="col-sm-3 col-form-label">Start Date</label>
                                                    <div class="col-sm-9">
                                                        <input type="datetime-local" class="form-control" id="startdate" name="startdate" placeholder="Start Date">
                                                    </div> 
                                                </div>

                                                <div class="form-group row">
                                                    <label for="enddate" class="col-sm-3 col-form-label">End Date</label>
                                                    <div class="col-sm-9">
                                                        <input type="datetime-local" class="form-control" id="enddate" name="enddate" placeholder="End Date">
                                                    </div> 
                                                </div>

                                            </div>



                                            <div class="row" style="text-align: center;">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-success alert-dismissible fade show created" role="alert">
                                                        <strong>Great!</strong> Timeslot applied, please wait for approval.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show failed" role="alert">
                                                        <strong>Ops!</strong> Timeslot applied failed.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-warning alert-dismissible fade show duplicate" role="alert">
                                                        <strong>Ops!</strong> Timeslot booked already.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>


                                            </div>

                                        </div>
                                        <div class="col-lg-1"></div>
                                    </div>

                                    <hr>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-6">
                                    <a href="main.php" class="btn btn-warning" style="margin-bottom: 40px; background-color: #f89824; margin-left: 50px; float: left;">Back</a>
                                </div>

                                <div class="col-6" style="text-align: center;">

                                    <button type="submit" name="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Request</button> 
                                </div>
                                <!-- <div class="col-4"></div> -->
                            </div>




                        </form>
                    </div>
                    <!-- <div class="col-lg-6"></div> -->

                    <hr>


                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Your Request Status</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example1" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Requester</th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Time Start</th>
                                        <th>Time End</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody class="tbody">
                                    <?php
                                        $max = count(array_filter($ownList));
                                        $count = 0;
                                        
                                        while ($count<$max) {
                                            $no = $count+1;
                                    ?>
                                        <tr>
                                            <td><?php echo $ownList[$count]["req_name"]; ?></td>
                                            <td><?php echo $ownList[$count]["department"]; ?></td>
                                            <td><?php echo $ownList[$count]["description"]; ?></td>
                                            <td><?php echo $ownList[$count]["date_start"]; ?></td>
                                            <td><?php echo $ownList[$count]["date_end"]; ?></td>
                                            <td style="text-align: center;">
                                                <?php if ($ownList[$count]["status_flag"] == 0) : ?>
                                                    <span class="badge badge-warning" style="padding: 5px;">Pending</span>
                                                <?php endif ?>
                                                <?php if ($ownList[$count]["status_flag"] == 1) : ?>
                                                    <span class="badge badge-success" style="padding: 5px;">Approved</span>
                                                <?php endif ?>
                                                <?php if ($ownList[$count]["status_flag"] == 2) : ?>
                                                    <span class="badge badge-danger" style="padding: 5px;">Rejected</span>
                                                <?php endif ?>
                                            </td>
                                        </tr>
                                    <?php
                                            $count++;
                                        }
                                    ?>

                                </tbody>

                            </table>
                        </div>

                    </div>


                    <hr>


                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Meeting Slot</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example3" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Requester</th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Time Start</th>
                                        <th>Time End</th>
                                    </tr>
                                </thead>

                                <tbody class="tbody">
                                    <?php
                                        $max = count(array_filter($meetingList));
                                        $count = 0;
                                        
                                        while ($count<$max) {
                                            $no = $count+1;
                                    ?>
                                        <tr>
                                            <td><?php echo $meetingList[$count]["req_name"]; ?></td>
                                            <td><?php echo $meetingList[$count]["department"]; ?></td>
                                            <td><?php echo $meetingList[$count]["description"]; ?></td>
                                            <td><?php echo $meetingList[$count]["date_start"]; ?></td>
                                            <td><?php echo $meetingList[$count]["date_end"]; ?></td>
                                        </tr>
                                    <?php
                                            $count++;
                                        }
                                    ?>

                                </tbody>

                            </table>
                        </div>

                    </div>

                </div>
            </div>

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
<!-- Custom jQuery -->
<script type="text/javascript" src="js/main.js"></script>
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

<script type="text/javascript">
    $(document).ready(function () {

        $(".created, .failed, .duplicate").hide();

        $("#example1").DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
        $('#example4').DataTable();
        $('#example5').DataTable({
            "pageLength": 5,
            "autoWidth": false

        });

        var canceling;

        $(function () {
            $(".new_meeting").validate({
                rules:
                {
                    "description": {
                        required: true
                    },
                    "department": {
                        required: true
                    },
                    "startdate": {
                        required: true
                    },
                    "enddate": {
                        required: true
                    }
                },
                submitHandler: function ()
                {
                    var obj = $(".new_meeting");
                    if (!obj.hasClass("disabled"))
                    {

                        var form = $('.new_meeting')[0];
                        var formData = new FormData(form);
                        canceling = $.ajax({
                            type: "POST",
                            url: "ajax_new_meeting.php",
                            processData: false,
                            contentType: false,
                            data: formData,
                            cache: true,
                            success: function (data) {
                                console.log("Ajax Data: " + data);
                                console.log("Masok Ajax");
                                var response = data.split("|");

                                if (response[0] == 1) {
                                    $('.new_meeting').trigger("reset");
                                    $(".created").show();
                                    $(".failed").hide();
                                    $(".duplicate").hide();
                                } else if (response[0] == 2) {
                                    // reset form
                                    $('.new_meeting').trigger("reset");
                                    // notification
                                    $(".failed").show();
                                    $(".created").hide();
                                    $(".duplicate").hide();
                                } else {
                                    // reset form
                                    $('.new_meeting').trigger("reset");
                                    // notification
                                    $(".failed").hide();
                                    $(".created").hide();
                                    $(".duplicate").show();
                                }

                                obj.removeClass("disabled");
                            }
                        })
                    }
                }
            })
        })  // register-officer

    });


</script>

<?php
include_once('footer.php');
?>
