<?php
include_once("header.php");

//$company = $process->getAllCompanyBySession();
$invName = $process->getAllInvName();
// $state = $process->getAllState();
//$_SESSION["company"] = $company;
$_SESSION["invName"] = $invName;
// var_dump($_SESSION["company"]);

include("nav.php");
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">STOCK</span> <span style="color: #28a745">INVENTORY</span></h3>
            </div>

            <br>
            <div class="row">
                <div class="col-md-12">

                    <!-- DONUT CHART -->
                    <div class="card card-success">
                      <div class="card-header">
                        <h3 class="card-title">Total Stock (GUI)</h3>

                        <div class="card-tools">
                          <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                        </div>
                      </div>
                      <div class="card-body">
                      <div class="row">
                        
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="wbChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="pbChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="nbChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="smChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="acChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="apChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>

                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="evChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="lhChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="ivChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                            <div class="col-md-6" style="padding-bottom: 20px;">
                                <canvas id="cpChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                            </div>
                        
                      </div>
                      </div>
                      
                      
                      <!-- /.card-body -->
                    </div>
                    <!-- /.card -->

                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Total Stock (List)</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <table id="example5" class="table table-bordered table-hover table-responsive-lg">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Item Name/Type</th>
                                        <th>Quantity</th>
                                        <th>Last Updated</th>
                                    </tr>
                                </thead>
                                <tbody class="tbody">
                                    <?php
                                        $max = count(array_filter($invName));
                                        $count = 0;
                                        
                                        while ($count<$max) {
                                            $no = $count+1;
                                    ?>
                                        <tr>
                                            <td><?php echo $no ?></td>
                                            <td><?php echo $invName[$count]["name"]; ?></td>
                                            <td><?php echo $invName[$count]["quantity"]; ?></td>
                                            <td><?php echo $invName[$count]["latest_at"]; ?></td>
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
                            <h3 class="card-title">New Stock Purchase</h3>
                        </div>

                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="new_stock" class="new_stock text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group row">
                                                    <label for="invName" class="col-sm-3 col-form-label">Item Name</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control" id="invName" name="invName" required="">
                                                            <option selected="true" disabled="">Choose Item</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="quantity" class="col-sm-3 col-form-label">Quantity</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="quantity" name="quantity" placeholder="0" required>
                                                    </div>
                                                </div>

                                                <!-- <div class="form-group row">
                                                    <label for="size"class="col-sm-3 col-form-label">Size</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="size" name="size" placeholder="example: A4" required>
                                                    </div>
                                                </div> -->
                                                <div class="form-group row">
                                                    <label for="price" class="col-sm-3 col-form-label">Price (RM)</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="price" name="price" placeholder="price" required>
                                                    </div>
                                                </div>



                                                <div class="form-group row">
                                                    <label for="desc" class="col-sm-3 col-form-label">Description</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" rows="3" placeholder="Description" name="desc" id="desc"></textarea>
                                                    </div>
                                                </div>

                                            </div>


                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-success alert-dismissible fade show created" role="alert">
                                                        <strong>Great!</strong> Purchased succesfully.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show failed" role="alert">
                                                        <strong>Ops!</strong> Purchased unsuccessful.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show duplicate" role="alert">
                                                        <strong>Ops, Email already exist!</strong> Registration unsuccessful.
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

                                <div class="col-lg-12" style="text-align: center;">

                                    <button type="submit" name="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Update</button> 
                                </div>
                                <!-- <div class="col-4"></div> -->
                            </div>
                        </form>
                    </div>


                    <hr>

                    <div class="card">

                        <div class="card-header">
                            <h3 class="card-title">Update Stock/Inventory</h3>
                        </div>

                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="update_inv" class="update_inv text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <h5>WIRE BINDING: </h5>
                                                <div class="form-group row">
                                                    <label for="wb1" class="col-sm-3 col-form-label">14.3mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="wb1" name="wb1" placeholder="0" value="<?php echo $invName[22]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="wb2" class="col-sm-3 col-form-label">16mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="wb2" name="wb2" placeholder="0" value="<?php echo $invName[23]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="wb3" class="col-sm-3 col-form-label">19mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="wb3" name="wb3" placeholder="0" value="<?php echo $invName[24]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="wb4" class="col-sm-3 col-form-label">25.4mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="wb4" name="wb4" placeholder="0" value="<?php echo $invName[25]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>

                                                <hr>

                                                <h5>PLASTIC BINDING: </h5>
                                                <div class="form-group row">
                                                    <label for="pb1" class="col-sm-3 col-form-label">10mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="pb1" name="pb1" placeholder="0" value="<?php echo $invName[17]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="pb2" class="col-sm-3 col-form-label">14mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="pb2" name="pb2" placeholder="0" value="<?php echo $invName[18]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="pb3" class="col-sm-3 col-form-label">8mm</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="pb3" name="pb3" placeholder="0" value="<?php echo $invName[19]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>

                                                <h5>NOTEBOOK: </h5>
                                                <div class="form-group row">
                                                    <label for="nb1" class="col-sm-3 col-form-label">A4</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="nb1" name="nb1" placeholder="0" value="<?php echo $invName[15]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="nb2" class="col-sm-3 col-form-label">A6</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="nb2" name="nb2" placeholder="0" value="<?php echo $invName[16]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>

                                                <h5>SIMILI: </h5>
                                                <div class="form-group row">
                                                    <label for="sm1" class="col-sm-3 col-form-label">A3</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="sm1" name="sm1" placeholder="0" value="<?php echo $invName[20]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="sm2" class="col-sm-3 col-form-label">A4</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="sm2" name="sm2" placeholder="0" value="<?php echo $invName[21]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>

                                                <h5>ART CARD: </h5>
                                                <div class="form-group row">
                                                    <label for="ac1" class="col-sm-3 col-form-label">260gsm - A3+</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ac1" name="ac1" placeholder="0" value="<?php echo $invName[0]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>

                                                <h5>ART PAPER: </h5>
                                                <div class="form-group row">
                                                    <label for="ap1" class="col-sm-3 col-form-label">128gsm - A3</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ap1" name="ap1" placeholder="0" value="<?php echo $invName[1]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="ap2" class="col-sm-3 col-form-label">128gsm - A3+</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ap2" name="ap2" placeholder="0" value="<?php echo $invName[2]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="ap3" class="col-sm-3 col-form-label">157gsm - A3</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ap3" name="ap3" placeholder="0" value="<?php echo $invName[3]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="ap4" class="col-sm-3 col-form-label">157gsm - A3+</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ap4" name="ap4" placeholder="0" value="<?php echo $invName[4]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                            </div>


                                            <div class="col-lg-6">
                                                <h5>ENVELOPE: </h5>
                                                <div class="form-group row">
                                                    <label for="ev1" class="col-sm-3 col-form-label">SDGB</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ev1" name="ev1" placeholder="0" value="<?php echo $invName[6]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="ev2" class="col-sm-3 col-form-label">SDSB</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="ev2" name="ev2" placeholder="0" value="<?php echo $invName[7]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>

                                                <h5>LETTERHEAD: </h5>
                                                <div class="form-group row">
                                                    <label for="lh1" class="col-sm-3 col-form-label">SDGB</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="lh1" name="lh1" placeholder="0" value="<?php echo $invName[13]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="lh2" class="col-sm-3 col-form-label">SDSB</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="lh2" name="lh2" placeholder="0" value="<?php echo $invName[14]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="lh3" class="col-sm-3 col-form-label">SDAE</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="lh3" name="lh3" placeholder="0" value="<?php echo $invName[12]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="lh4" class="col-sm-3 col-form-label">ENERTECH</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="lh4" name="lh4" placeholder="0" value="<?php echo $invName[11]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="lh5" class="col-sm-3 col-form-label">EMIRTECH</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="lh5" name="lh5" placeholder="0" value="<?php echo $invName[10]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>


                                                <h5>IVORY CARD: </h5>
                                                <div class="form-group row">
                                                    <label for="iv1" class="col-sm-3 col-form-label">CREAM</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="iv1" name="iv1" placeholder="0" value="<?php echo $invName[8]["quantity"]; ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="iv2" class="col-sm-3 col-form-label">WHITE</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="iv2" name="iv2" placeholder="0" value="<?php echo $invName[9]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                 <hr>

                                                <h5>COMPANY PROFILE: </h5>
                                                <div class="form-group row">
                                                    <label for="cp1" class="col-sm-3 col-form-label">N/A</label>
                                                    <div class="col-sm-9">
                                                        <input type="number" class="form-control" id="cp1" name="cp1" placeholder="0" value="<?php echo $invName[5]["quantity"]; ?>">
                                                    </div>
                                                </div>
                                                <br>
                                                <hr>

                                            </div>


                                            <!-- <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-success alert-dismissible fade show ucreated" role="alert">
                                                        <strong>Great!</strong> Officer succesfully registered.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show ufailed" role="alert">
                                                        <strong>Ops!</strong> Registration unsuccessful.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show uduplicate" role="alert">
                                                        <strong>Ops, Email already exist!</strong> Registration unsuccessful.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div> -->

                                        </div>
                                        <div class="col-lg-1"></div>
                                    </div>

                                    <hr>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-lg-12" style="text-align: center;">

                                    <button type="submit" name="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Update</button> 
                                </div>
                                <!-- <div class="col-4"></div> -->
                            </div>
                        </form>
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

    $("#example1").DataTable();
    $('#example2').DataTable();
    $('#example3').DataTable();
    $('#example4').DataTable();
    $('#example5').DataTable();

    $(".created, .failed, .branch_address, .duplicate, .ucreated, .ufailed, .uduplicate").hide();

    var invName, company;

    invName = <?php echo json_encode($_SESSION["invName"]); ?>;
    company = <?php echo json_encode($_SESSION["company"]); ?>;


    //-------------
    //- DONUT CHART -
    //-------------
    // Get context with jQuery - using jQuery's .get() method.
    var donutChartCanvas = $('#wbChart').get(0).getContext('2d')
    var donutData        = {
      labels: [
          'WIRE BINDING - 14.3mm', 
          'WIRE BINDING - 16mm',
          'WIRE BINDING - 19mm', 
          'WIRE BINDING - 25.4mm', 
      ],
      datasets: [
        {
          data: [invName[22]["quantity"], invName[23]["quantity"], invName[24]["quantity"], invName[25]["quantity"]],
          backgroundColor : ['#f56954', '#00a65a', '#f39c12', '#00c0ef'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })





    var donutChartCanvas = $('#pbChart').get(0).getContext('2d')
    var donutData        = {
      labels: [
          'PLASTIC BINDING - 8mm', 
          'PLASTIC BINDING - 10mm', 
          'PLASTIC BINDING - 14mm', 
      ],
      datasets: [
        {
          data: [invName[17]["quantity"],invName[18]["quantity"],invName[19]["quantity"]],
          backgroundColor : ['#A379C9', '#FF1654', '#f39c12'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })




    var donutChartCanvas = $('#nbChart').get(0).getContext('2d')
    var donutData        = {
      labels: [
          'NOTEBOOK - A6',
          'NOTEBOOK - A4', 
      ],
      datasets: [
        {
          data: [invName[15]["quantity"],invName[16]["quantity"]],
          backgroundColor : ['#3185FC', '#D16014'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })




    var donutChartCanvas = $('#smChart').get(0).getContext('2d')
    var donutData        = {
      labels: [ 
          'SIMILI - A3',
          'SIMILI - A4', 

      ],
      datasets: [
        {
          data: [invName[20]["quantity"],invName[21]["quantity"]],
          backgroundColor : ['#F9DC5C', '#CBFF4D'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })




    var donutChartCanvas = $('#acChart').get(0).getContext('2d')
    var donutData        = {
      labels: [ 
          'ART CARD 260gsm - A3+',
      ],
      datasets: [
        {
          data: [invName[0]["quantity"]],
          backgroundColor : ['#004E98'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })




    var donutChartCanvas = $('#apChart').get(0).getContext('2d')
    var donutData        = {
      labels: [ 
          'ART PAPER 128gsm - A3+', 
          'ART PAPER 128gsm - A3',
          'ART PAPER 157gsm - A3+', 
          'ART PAPER 157gsm - A3',
      ],
      datasets: [
        {
          data: [invName[1]["quantity"],invName[2]["quantity"],invName[3]["quantity"],invName[4]["quantity"]],
          backgroundColor : ['#FF6700', '#ADF7B6', '#A53860', '#23967F'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })





    var donutChartCanvas = $('#evChart').get(0).getContext('2d')
    var donutData        = {
      labels: [ 
          'ENVELOPE - SDGB', 
          'ENVELOPE - SDSB',
      ],
      datasets: [
        {
          data: [invName[6]["quantity"],invName[7]["quantity"]],
          backgroundColor : ['#B7990D', '#F7567C'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })





    var donutChartCanvas = $('#lhChart').get(0).getContext('2d')
    var donutData        = {
      labels: [ 
          'LETTERHEAD - SDGB', 
          'LETTERHEAD - SDSB',
          'LETTERHEAD - SDAE', 
          'LETTERHEAD - ENERTECH',
          'LETTERHEAD - EMIRTECH', 
      ],
      datasets: [
        {
          data: [invName[13]["quantity"],invName[14]["quantity"],invName[12]["quantity"],invName[11]["quantity"],invName[10]["quantity"]],
          backgroundColor : ['#87C38F', '#8C9A9E', '#16425B', '#70F8BA', '#FFB2E6'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })



    var donutChartCanvas = $('#ivChart').get(0).getContext('2d')
    var donutData        = {
      labels: [ 
          'IVORY CARD - CREAM',
          'IVORY CARD - WHITE', 
      ],
      datasets: [
        {
          data: [invName[8]["quantity"],invName[9]["quantity"]],
          backgroundColor : ['#B14AED', '#ECD444'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })



    var donutChartCanvas = $('#cpChart').get(0).getContext('2d')
    var donutData        = {
      labels: [  
          'COMPANY PROFILE',
      ],
      datasets: [
        {
          data: [invName[5]["quantity"]],
          backgroundColor : ['#568259'],
        }
      ]
    }
    var donutOptions     = {
      maintainAspectRatio : false,
      responsive : true,
    }
    //Create pie or douhnut chart
    // You can switch between pie and douhnut using the method below.
    var donutChart = new Chart(donutChartCanvas, {
      type: 'doughnut',
      data: donutData,
      options: donutOptions      
    })

    // End of DONUT



    $(function () {
        for (var i = 0, len = invName.length; i < len; i++) {
            $('#invName').append(`<option value="${invName[i]["id"]}"> 
                ${invName[i]["name"]} 
            </option>`);
        }
    });


    $("#branch_opt").change(function () {

        var branch_opt = $(this).val();

        console.log(branch_opt);

        if (branch_opt == 2) {
            $('.branch_address').show();
            $("#branch_address").prop('required', true);
        } else {
            $('.branch_address').hide();
            $("#branch_address").prop('required', false);
        }
    });


    var canceling;

    $(function () {
        $(".update_inv").validate({
            rules:
            {
            },
            submitHandler: function ()
            {
                var obj = $(".update_inv");
                if (!obj.hasClass("disabled"))
                {
                    // obj.addClass("disabled");
                    // var serializeData = obj.serialize();

                    var form = $('.update_inv')[0];
                    var formData = new FormData(form);

                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_update_inventory.php",
                        processData: false,
                        contentType: false,
                        data: formData,
                        cache: true,
                        success: function (data) {
                            console.log("Ajax Data: " + data);
                            console.log("Masok Ajax");

                            var response = data.split("|");
                            // console.log("Response ajax: "+response[0]);
                            if (response[0] == 1) {
                                // reset form
                                $('.update_inv').trigger("reset");

                                // notification
                                $(".ucreated").show();
                                $(".ufailed").hide();
                                $(".uduplicate").hide();

                                location.reload();
                            } 

                            obj.removeClass("disabled");

                        }
                    })
                }
            }
        })
    })  





    $(function () {
        $(".new_stock").validate({
            rules:
            {
                "invName": {
                    required: true
                },
                "quantity": {
                    required: true
                },
                "price": {
                    required: true
                },
                "desc": {
                    required: true
                }
            },
            submitHandler: function ()
            {
                var obj = $(".new_stock");
                if (!obj.hasClass("disabled"))
                {

                    var form = $('.new_stock')[0];
                    var formData = new FormData(form);

                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_new_stock.php",
                        processData: false,
                        contentType: false,
                        data: formData,
                        cache: true,
                        success: function (data) {
                            console.log("Ajax Data: " + data);
                            console.log("Masok Ajax");

                            var response = data.split("|");
                            // console.log("Response ajax: "+response[0]);
                            if (response[0] == 1) {
                                // reset form
                                $('.new_stock').trigger("reset");

                                // notification
                                $(".created").show();
                                $(".failed").hide();
                                $(".duplicate").hide();

                            
                                // setTimeout(function (){
                                //     location.reload();
                                // }, 2000);

                            }else{
                                // reset form
                                $('.new_stock').trigger("reset");

                                // notification
                                $(".created").hide();
                                $(".failed").show();
                                $(".duplicate").hide();

                                // setTimeout(function (){
                                //     location.reload();
                                // }, 2000);
                            }

                            location.reload();

                            obj.removeClass("disabled");

                        }
                    })
                }
            }
        })
    })  



});
</script>

<script>
    $(function () {
        
    });
</script>


<?php
include_once('footer.php');
?>
