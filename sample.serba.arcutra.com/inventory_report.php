<?php
include_once("header.php");
$listCompleteJob = $process->getAllListCompleteJob();
include("nav.php");

$year_now = date("Y");

$jan = $process->getMonthCostData("01", $year_now);
$feb = $process->getMonthCostData("02", $year_now);
$mac = $process->getMonthCostData("03", $year_now);
$apr = $process->getMonthCostData("04", $year_now);
$may = $process->getMonthCostData("05", $year_now);
$jun = $process->getMonthCostData("06", $year_now);
$jly = $process->getMonthCostData("07", $year_now);
$ags = $process->getMonthCostData("08", $year_now);
$spt = $process->getMonthCostData("09", $year_now);
$oct = $process->getMonthCostData("10", $year_now);
$nov = $process->getMonthCostData("11", $year_now);
$dec = $process->getMonthCostData("12", $year_now);

$jan = $jan["Costing"];
$feb = $feb["Costing"];
$mac = $mac["Costing"];
$apr = $apr["Costing"];
$may = $may["Costing"];
$jun = $jun["Costing"];
$jly = $jly["Costing"];
$ags = $ags["Costing"];
$spt = $spt["Costing"];
$oct = $oct["Costing"];
$nov = $nov["Costing"];
$dec = $dec["Costing"];

// echo "Data Date: ".$jan["Costing"]."|".$feb["Costing"]."|".$mac["Costing"]."|".$apr["Costing"]."|".$may["Costing"]."|".$jun["Costing"]."|".$jly["Costing"]."|".$ags["Costing"]."|".$spt["Costing"]."|".$oct["Costing"]."|".$nov["Costing"]."|".$dec["Costing"];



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

                    <!-- AREA CHART -->
                    <div class="card card-primary" style="display: none;">
                      <div class="card-header">
                        <h3 class="card-title">Area Chart</h3>

                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                          <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="chart">
                          <canvas id="areaChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                      </div>
                      <!-- /.card-body -->
                    </div>
                    <!-- /.card -->


                    <br>
                    <!-- LINE CHART -->
                    <div class="card card-success">
                      <div class="card-header">
                        <h3 class="card-title">Monthly total costing for year of <?php echo $year_now; ?></h3>

                        <div class="card-tools">
                          <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                          </button>
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="chart">
                          <canvas id="lineChart" style="min-height: 250px; height: 400px; max-height: 400px; max-width: 100%;"></canvas>
                        </div>
                      </div>
                      <!-- /.card-body -->

                        <div style="text-align: center;">
                            <input type="button" onclick="window.print()"value="Print" class="btn btn-success" />  
                        </div>
                        <br>

                    </div>
                    <!-- /.card -->

                    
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
    $.datepicker.setDefaults({
        dateFormat: 'yy-mm-dd'
    });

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


    var jan, feb, mac, apr, may, jun, jly, ags, spt, oct, nov, dec;

    jan = <?php echo json_encode($jan); ?>;
    feb = <?php echo json_encode($feb); ?>;
    mac = <?php echo json_encode($mac); ?>;
    apr = <?php echo json_encode($apr); ?>;
    may = <?php echo json_encode($may); ?>;
    jun = <?php echo json_encode($jun); ?>;
    jly = <?php echo json_encode($jly); ?>;
    ags = <?php echo json_encode($ags); ?>;
    spt = <?php echo json_encode($spt); ?>;
    oct = <?php echo json_encode($oct); ?>;
    nov = <?php echo json_encode($nov); ?>;
    dec = <?php echo json_encode($dec); ?>;


    //--------------
    //- AREA CHART -
    //--------------

    // Get context with jQuery - using jQuery's .get() method.
    var areaChartCanvas = $('#areaChart').get(0).getContext('2d')

    var areaChartData = {
      labels  : ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      datasets: [
        {
          label               : 'Stock Inventory',
          backgroundColor     : 'rgba(60,141,188,0.9)',
          borderColor         : 'rgba(60,141,188,0.8)',
          // pointRadius          : true,
          pointRadius: 5,
          pointHoverRadius: 5,
          pointColor          : '#3b8bba',
          pointStrokeColor    : 'rgba(60,141,188,1)',
          pointHighlightFill  : '#fff',
          pointHighlightStroke: 'rgba(60,141,188,1)',
          data                : [jan, feb, mac, apr, may, jun, jly, ags, spt, oct, nov, dec]
        },
      ]
    }

    var areaChartOptions = {
      maintainAspectRatio : false,
      responsive : true,
      legend: {
        display: false
      },
      scales: {
        xAxes: [{
          gridLines : {
            display : true,
          },
          scaleLabel: {
            display: true,
            labelString: 'Month'
          }
        }],
        yAxes: [{
          gridLines : {
            display : true,
          },
          ticks: {
                beginAtZero: true
          },
          scaleLabel: {
            display: true,
            labelString: 'Price (RM)'
          }
        }]
      }
    }

    // This will get the first returned node in the jQuery collection.
    var areaChart       = new Chart(areaChartCanvas, { 
      type: 'line',
      data: areaChartData, 
      options: areaChartOptions
    })

    //-------------
    //- LINE CHART -
    //--------------
    var lineChartCanvas = $('#lineChart').get(0).getContext('2d')
    var lineChartOptions = jQuery.extend(true, {}, areaChartOptions)
    var lineChartData = jQuery.extend(true, {}, areaChartData)
    lineChartData.datasets[0].fill = false;
    lineChartOptions.datasetFill = false

    var lineChart = new Chart(lineChartCanvas, { 
      type: 'line',
      data: lineChartData, 
      options: lineChartOptions
    })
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