<?php
include_once("header.php");
error_reporting(0);

$id = $_SESSION["loginID"];


$profDetail = $process->getProfileInfo($id);

include("nav.php");
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">UPDATE</span> <span style="color: #28a745">PROFILE</span></h3>
            </div>

            <div class="row ">
                <!--<div class="col-lg-3"></div> -->
                <!--                    <div class="card-body">-->
                <!--                        <div class="col-lg-12">-->

                <div class="col-md-12">
                    <div class="card card-primary">
                        <!--<form class="pure-form">-->
                            <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="upd_form" class="upd_form text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">

                                        <div class="row">
                                            <div class="col-lg-6">

                                                <input type="hidden" class="form-control" value="<?php echo $profDetail['id'] ?>" name="id" id="id" style="border-radius: 25px;"><br>

                                                <div class="form-group row">
                                                    <label for="name"class="col-sm-3 col-form-label">Name</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" value="<?php echo $profDetail['fullname'] ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="contact"class="col-sm-3 col-form-label">Contact No</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="phoneno" name="phoneno" placeholder="Contact No" required value="<?php echo $profDetail['phoneno'] ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="phoneno_comp"class="col-sm-3 col-form-label">Phone Company</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="phoneno_comp" name="phoneno_comp" placeholder="Phonenumber" required value="<?php echo $profDetail['phoneno_comp'] ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="email"class="col-sm-3 col-form-label">Email</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="email" name="email" placeholder="example@gmail.com" required value="<?php echo $profDetail['email'] ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="division"class="col-sm-3 col-form-label">Division</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="department" name="department" placeholder="Division" required value="<?php echo $profDetail['department'] ?>">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label for="hod"class="col-sm-3 col-form-label">HOD</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="hod" name="hod" placeholder="Hod Name" required value="<?php echo $profDetail['hod'] ?>">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label for="address"class="col-sm-3 col-form-label">Address</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" rows="3" id="address" name="address"  placeholder="Address"><?php echo $profDetail['address'] ?></textarea></div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="postcode"class="col-sm-3 col-form-label">Postcode</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="postcode" name="postcode" placeholder="Postcode" required value="<?php echo $profDetail['postcode'] ?>">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="password"class="col-sm-3 col-form-label">New Password </label>
                                                    <div class="col-sm-9">
                                                        <!--<input type="password" placeholder="Password" id="password" required>-->
                                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" require value="<?php echo $profDetail['password'] ?>">
                                                    </div>
                                                </div>





                                            </div>




                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-success alert-dismissible fade show created" role="alert">
                                                        <strong>Great!</strong> Profile succesfully updated.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show failed" role="alert">
                                                        <strong>Ops!</strong> Registration unsuccessful.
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

                                    <button type="submit" name="submit" id="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Update</button> 
                                </div>
                                <!-- <div class="col-4"></div> -->
                            </div>




                        </form>
                    </div>
                    <!-- <div class="col-lg-6"></div> -->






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
<!-- Custom jQuery -->
<script type="text/javascript" src="js/main.js"></script>
<script type="text/javascript">
 



$(document).ready(function () {

    $(".created, .failed").hide();

    var canceling;

    $(function () {
        $(".upd_form").validate({
            rules:
                    {
                        "name": {
                            required: true
                        },
                        "phoneno": {
                            required: true
                        },
                        "phoneno_comp": {
                            required: true
                        },
                        "email": {
                            required: true
                        },
                        "department": {
                            required: true
                        },
                        "hod": {
                            required: true
                        },
                        "address": {
                            required: true
                        },
                        "postcode": {
                            required: true
                        },
                        "password": {
                            required: true
                        }
                    },
            submitHandler: function ()
            {
                var obj = $(".upd_form");
                if (!obj.hasClass("disabled"))
                {
                    obj.addClass("disabled");
                    var serializeData = obj.serialize();

//                                                var form = $('.upd_profile')[0];
//                                                var formData = new FormData(form);
                    canceling = $.ajax({
                        type: "POST",
                        url: "ajax_upd_profile.php",
                        data: serializeData,
                        cache: true,
                        success: function (data) {
                            console.log("Ajax Data: " + data);
                            console.log("Masok Ajax");
                            var response = data.split("|");
                            console.log("Response ajax: " + response[0]);
                            if (response[0] == 1) {
                                // reset form
                                //location.reload();
                                //$(".upd_form")[0].reset();
                                //$('.upd_form').trigger("reset");
                                // notification
//                                                            $(".created").show();
//                                                            $(".failed").hide();
                                location.reload();
                                $(".upd_form")[0].reset();
                            } else {
                                // reset dropbox
                                //$("#state").empty();
                                // reset form
                                $('.upd_form').trigger("reset");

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
</script>


<?php
include_once('footer.php');
?>
