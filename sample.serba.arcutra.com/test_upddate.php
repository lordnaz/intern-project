<?php
include_once("header.php");
$listCompleteJob = $process->getAllListCompleteJob($min, $max);
include("nav.php");
?>  


<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #28a745">REPORTING</span></h3>
            </div>


            <div class="row ">

                <div class="col-md-12">
                    <div class="card">

                        <br>
                        <div class=" form-group row">
                            <div class="form-group col-md-4" style="float: left;margin-left: 40px;"> 
                                <label for="from">From</label>
                                <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" />  
                            </div>  
                            <div class="form-group col-md-4" style="float: left;margin-left: 40px;"> 
                                <label for="from">To</label>
                                <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" />  
                            </div> 
                            
                        </div>
                        
                         <div class="col-lg-12 ">
                                            <div class="row">
                        
                            <div class="form-group" style="float: left;margin-left: 40px;"> 
                                <input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />  
                            </div> 

                            <div class="form-group"style="float: left;margin-left: 40px;"> 
                                <input type="button" onclick="window.print()"value="Print" class="btn btn-success" />  
                            </div> 
                        </div>

                        
                            <div style="clear:both"></div> 
                        





                        <br />  

                        <div class="col-md-12">
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="order_table" class="table_list table table-bordered table-hover table-responsive-lg">
                                    <thead>
                                        <tr>
                                            <th>Job ID</th>
                                            <th>Project Name</th>
                                            <th>Company</th>
                                            <th>Person Incharge</th>
                                            <th>Created At</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>

                                    <?php
                                    foreach ($listCompleteJob as $listCompleteJobs) {

                                        $jobID = $listCompleteJobs['job_id'];
                                        $projName = $listCompleteJobs['project_name'];
                                        $company = $listCompleteJobs['company'];
                                        $pic = $listCompleteJobs['pic'];

                                        $created_at = $listCompleteJobs['created_at'];
                                        $status = $listCompleteJobs['job_status'];
                                        //$input = 1;
                                        $jobIDs = str_pad($jobID, 3, "0", STR_PAD_LEFT);  // produces "0001"


                                        echo "<tr>";
                                        echo "<td>$jobIDs</td>";
                                        echo "<td>$projName</td>";
                                        echo "<td>$company</td>";
                                        echo "<td>$pic</td>";
                                        echo "<td>$created_at</td>";
                                        echo "<td>$status</td>";

                                        echo"</tr>";
                                    }
                                    ?>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>


                        <!--                           <button onclick="window.print()">Print this page</button>-->
                    </div>

                </div>


            </div>
    </section>
</div>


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
                                        $.datepicker.setDefaults({
                                            dateFormat: 'yy-mm-dd'
                                        });
//        $(function () {
//            $("#from_date").datepicker();
//            $("#to_date").datepicker();
//        });
                                        $('#filter').click(function () {
                                            var from_date = $('#from_date').val();
                                            var to_date = $('#to_date').val();
                                            if (from_date != '' && to_date != '')
                                            {
                                                $.ajax({
                                                    url: "ajax_date.php",
                                                    method: "POST",
                                                    data: {from_date: from_date, to_date: to_date},
                                                    success: function (data)
                                                    {
                                                        $('#order_table').html(data);
                                                    }
                                                });
                                            } else
                                            {
                                                alert("Please Select Date");
                                            }
                                        });
                                    });
</script>


<script>
    $(function () {
        $("#example1").DataTable();
        $('#example2').DataTable();
        $('#example3').DataTable();
        $('#example4').DataTable();
        $('#order_table').DataTable({
            "pageLength": 10,
            "autoWidth": false,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]]

        });
    });


</script>

<?php
include_once('footer.php');
?>