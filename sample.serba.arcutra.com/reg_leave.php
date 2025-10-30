<?php
include_once("header.php");

include("nav.php");

$leaveList = $process->getAllLeave();
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">REGISTER</span> <span style="color: #28a745">LEAVES</span></h3>
            </div>

            <div class="row ">

                <div class="col-md-12">
                    <div class="card card-primary">
                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="new_leave" class="new_leave text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">
                                        <input type="hidden" class="form-control" value="In Progress" name="status" id="status" style="border-radius: 25px;"><br>
                                        <input type="hidden" class="form-control" value="Order Created" name="order_status" id="order_status" style="border-radius: 25px;"><br>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group row">
                                                    <label for="requester" class="col-sm-3 col-form-label">Requester</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="requester" id="requester" class="form-control" placeholder="Requester Name">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="description" class="col-sm-3 col-form-label">Description</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" id="description" name="description" placeholder="Meeting Description" rows="5"></textarea>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="type" class="col-sm-3 col-form-label">Leave Type</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control type" id="type" name="type" required="">
                                                            <option selected="true" disabled="">Choose Leave type</option>
                                                            <option value="Annual Leave">Annual Leave</option>
                                                            <option value="Half Day">Half Day</option>
                                                            <option value="Emergency">Emergency</option>
                                                            <option value="Medical Leave">Medical Leave</option>
                                                            <option value="Hospitalization">Hospitalization</option>
                                                            <option value="Maternity Leave">Maternity Leave</option>
                                                            <option value="Paternity Leave">Paternity Leave</option>
                                                        </select>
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
                                                        <strong>Great!</strong> Successful.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show failed" role="alert">
                                                        <strong>Ops!</strong> Failed.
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

                                    <button type="submit" name="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Submit</button> 
                                </div>
                                <!-- <div class="col-4"></div> -->
                            </div>




                        </form>
                    </div>
                    <!-- <div class="col-lg-6"></div> -->

                    <hr>


                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Leave Application</h3>

                            <div class="card-tools">
                                <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body leave_sect">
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

                                <tbody class="tbody">
                                    <?php
                                        $max = count(array_filter($leaveList));
                                        $count = 0;
                                        
                                        while ($count<$max) {
                                            $no = $count+1;
                                    ?>
                                        <tr>
                                            <td><?php echo $leaveList[$count]["req_name"]; ?></td>
                                            <td><?php echo $leaveList[$count]["type"]; ?></td>
                                            <td><?php echo $leaveList[$count]["description"]; ?></td>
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

        $(".created, .failed").hide();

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
            $(".new_leave").validate({
                rules:
                {
                    "requester": {
                        required: true
                    },
                    "description": {
                        required: true
                    },
                    "type": {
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
                    var obj = $(".new_leave");
                    if (!obj.hasClass("disabled"))
                    {

                        var form = $('.new_leave')[0];
                        var formData = new FormData(form);
                        canceling = $.ajax({
                            type: "POST",
                            url: "ajax_new_leave.php",
                            processData: false,
                            contentType: false,
                            data: formData,
                            cache: true,
                            success: function (data) {
                                console.log("Ajax Data: " + data);
                                console.log("Masok Ajax");
                                var response = data.split("|");

                                if (response[0] == 1) {
                                    $('.new_leave').trigger("reset");
                                    $(".created").show();
                                    $(".failed").hide();

                                    $('.leave_sect').html(response[1]);

                                    $("#example3").DataTable();

                                }else {
                                    // reset form
                                    $('.new_leave').trigger("reset");
                                    // notification
                                    $(".failed").show();
                                    $(".created").hide();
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
