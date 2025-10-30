<?php
include_once("header.php");

include("nav.php");

$meetingList = $process->getAllMeeting();

$pendingList = $process->getAllRequestMeeting();
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">APPROVE</span> <span style="color: #28a745">MEETING</span></h3>
            </div>

            <div class="row ">

                <div class="col-md-12">

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Booked Time Slot</h3>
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

                    <hr>


                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Pending Request Time Slot</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-danger btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <table id="example4" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>Requester</th>
                                        <th>Department</th>
                                        <th>Description</th>
                                        <th>Time Start</th>
                                        <th>Time End</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody class="tbody">
                                    <?php
                                        $max = count(array_filter($pendingList));
                                        $count = 0;
                                        
                                        while ($count<$max) {
                                            $no = $count+1;
                                    ?>
                                        <tr>
                                            <td><?php echo $pendingList[$count]["req_name"]; ?></td>
                                            <td><?php echo $pendingList[$count]["department"]; ?></td>
                                            <td><?php echo $pendingList[$count]["description"]; ?></td>
                                            <td><?php echo $pendingList[$count]["date_start"]; ?></td>
                                            <td><?php echo $pendingList[$count]["date_end"]; ?></td>
                                            <td style="text-align: center;">
                                                <button identifier="<?php echo $pendingList[$count]["id"]; ?>" type="button" class="btn btn-success meet_approve" id="meet_approve_<?php echo $pendingList[$count]["id"]; ?>" style="margin: 2px;">Approve</button> 
                                                <button identifier="<?php echo $pendingList[$count]["id"]; ?>" type="button" class="btn btn-danger meet_reject" id="meet_reject_<?php echo $pendingList[$count]["id"]; ?>" style="margin: 2px;">Reject</button>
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


        $("#example4").on("click", ".meet_approve", function(){

            var identifier = $(this).attr("identifier");
            var obj = $("#meet_approve_"+identifier);

            if(identifier){

                if(!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    $.ajax({
                        url:"ajax_meeting_approve.php",
                        method:'POST',
                        data:{identifier},
                        success:function(data){
            
                            console.log(data);
                            var response = data.split("|");
                            if(response[0]==1){
                                location.reload();
                            }

                            obj.removeClass("disabled");

                        }
                    })
                }

            }

        });


        $("#example4").on("click", ".meet_reject", function(){

            var identifier = $(this).attr("identifier");
            var obj = $("#meet_approve_"+identifier);

            if(identifier){

                if(!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    $.ajax({
                        url:"ajax_meeting_reject.php",
                        method:'POST',
                        data:{identifier},
                        success:function(data){
            
                            console.log(data);
                            var response = data.split("|");
                            if(response[0]==1){
                                location.reload();
                            }

                            obj.removeClass("disabled");

                        }
                    })
                }
                
            }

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
