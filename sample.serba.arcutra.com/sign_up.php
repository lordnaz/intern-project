
<?php
error_reporting(0);
include_once("header.php");

//$company = $process->getAllCompanyBySession();
// $invName = $process->getAllInvName();
// $state = $process->getAllState();
//$_SESSION["company"] = $company;
// $_SESSION["invName"] = $invName;
// var_dump($_SESSION["company"]);

include("nav.php");
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">CREATE</span> <span style="color: #28a745">USER</span></h3>
            </div>

            <div class="row ">
                <!--<div class="col-lg-3"></div> -->
                <!--                    <div class="card-body">-->
                <!--                        <div class="col-lg-12">-->

                <div class="col-md-12">
                    <div class="card card-primary">
                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="register-profile" class="register-profile text-left login-container">
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="email"class="col-sm-3 col-form-label">Email </label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required>
                                    </div>
                                </div>
                                <!-- <div class="form-group row">
                                    <label for="username"class="col-sm-3 col-form-label">Username </label>
                                    <div class="col-sm-9">
                                        <input type="username" class="form-control" id="username" name="username" placeholder="" required>
                                    </div>
                                </div> -->
                                <div class="form-group row">
                                    <label for="password"class="col-sm-3 col-form-label">Password </label>
                                    <div class="col-sm-9">
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="fullname"class="col-sm-3 col-form-label">Full Name</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Full Name" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="roles"class="col-sm-3 col-form-label">Roles</label>
                                    <div class="col-sm-9">
                                        <select class="form-control branch_opt" id="roles" name="roles" required="">
                                            <option selected="true" disabled="">Choose Roles</option>
                                            <option value="admin">Admin</option>
                                            <option value="user">User</option>
                                            <option value="printer">Printer</option>
                                        </select>
                <!--<input type="text" class="form-control" id="phoneno_comp" name="roles" placeholder="Phonenumber" required>-->
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="position"class="col-sm-3 col-form-label">Position</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" id="position" name="position" placeholder="Position" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-4"></div>
                                    <div class="col-4" style="text-align: center;">
                                        <button type="submit" class="btn btn-success" style="margin-bottom: 40px; background-color:#28a745 ;">Sign Up</button> 
                                    </div>
                                    <div class="col-4"></div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="alert alert-success alert-dismissible fade show created" role="alert">
                                        <strong>Great!</strong> Profile successfully registered.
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
<script type="text/javascript" src="js/main.js?v1.001"></script>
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
                            $(".register-profile").validate({
                                rules:
                                        {
                                            "email": {
                                                required: true
                                            },
                                            // "username": {
                                            //     required: true
                                            // },
                                            "password": {
                                                required: true
                                            },
                                            "fullname": {
                                                required: true
                                            },
                                            "roles": {
                                                required: true
                                            },
                                            "position": {
                                                required: true
                                            }
                                        },
                                submitHandler: function ()
                                {
                                    var obj = $(".register-profile");
                                    if (!obj.hasClass("disabled"))
                                    {
                                        obj.addClass("disabled");
                                        var serializeData = obj.serialize();

                                        //                                                var form = $('.upd_profile')[0];
                                        //                                                var formData = new FormData(form);
                                        canceling = $.ajax({
                                            type: "POST",
                                            url: "ajax_register.php",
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
                                                    $(".register-profile")[0].reset();
                                                    $(".created").show();
                                                    $(".failed").hide();
                                                    //                                                            location.reload();

                                                } else {
                                                    // reset dropbox
                                                    //$("#state").empty();
                                                    // reset form
                                                    $('.register-profile').trigger("reset");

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
include_once("footer.php");
?>