<?php
error_reporting(0);

include("_process.php");

//if ($_SESSION["login"] == 1) {
//    header("Location: " . $redirectMain); /* Redirect to Main Page if logged in */
//} else {
//    
//}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


        <!-- Font Awesome -->
        <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
        <!-- Tempusdominus Bbootstrap 4 -->
        <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        <!-- iCheck -->
        <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
        <!-- JQVMap -->
        <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="dist/css/adminlte.min.css">
        <!-- overlayScrollbars -->
        <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
        <!-- Daterange picker -->
        <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
        <!-- summernote -->
        <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="css/bootstrap4.css">
        <!-- DataTables -->
        <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.css">
        <!-- Google Font: Source Sans Pro -->
        <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

        <!-- Custom CSS -->
        <link rel="stylesheet" href="css/style.css?v1.000"/>

        <title>CRM System</title>
    </head>

    <body class="hold-transition login-page" style="background-color: #f9f9f9 !important;">
        <div class="col-md-6">
            <!--    <div class="card card-primary"> -->

            <div class="login-box col-md-12">

                <div class="card-body " style="background-color: #f9f9f9 !important;">

<form class="pure-form">

                    <!--<form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="password_update" class="password_update text-left login-container">-->
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="email"class="col-sm-3 col-form-label">Email </label>
                                <div class="col-sm-9">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password"class="col-sm-3 col-form-label">New Password </label>
                                <div class="col-sm-9">
                                    <!--<input type="password" placeholder="Password" id="password" required>-->
                                                                  <input type="password" class="form-control" id="password" name="password" placeholder="Password" required onkeyup='check();'>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password"class="col-sm-3 col-form-label">Re-type Password </label>
                                <div class="col-sm-9">
                                    <!--<input type="password" placeholder="Confirm Password" id="confirm_password" required>-->
                                    <!--<input type="password" placeholder="Confirm Password" id="confirm_password" required>-->
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required onkeyup='check();'>
                                    <span id='message'></span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4"></div>
                                <div class="col-4" style="text-align: center;">
                                        <!--<button type="submit" class="pure-button pure-button-primary">Confirm</button>-->
                                    <button type="submit" class="btn btn-success" style="margin-bottom: 40px; background-color:#28a745 ;">Confirm</button> 
                                </div>
                                <div class="col-4"></div>
                            </div>
                            <div style="text-align: center;">
                                <a href="index.php" style="color: #28a745;">Back to Login page</a>
                            </div>
                        </div>






                        <!--                        <div class="row">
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
                        
                        
                                                </div>-->

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- </div> -->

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



                        var password = document.getElementById("password")
                                , confirm_password = document.getElementById("confirm_password");

                        function validatePassword() {
                            if (password.value != confirm_password.value) {
                                confirm_password.setCustomValidity("Passwords Don't Match");
                            } else {
                                confirm_password.setCustomValidity('');
                            }
                        }

                        password.onchange = validatePassword;
                        confirm_password.onkeyup = validatePassword;






//                                        var check = function () {
//                                            if (document.getElementById('password').value ===
//                                                    document.getElementById('confirm_password').value) {
//                                                document.getElementById('message').style.color = 'green';
//                                                document.getElementById('message').innerHTML = 'matching';
//                                            } else {
//                                                document.getElementById('message').style.color = 'red';
//                                                document.getElementById('message').innerHTML = 'Passwords Don't Match';
//                                            }
//                                        };



//                                        function password_update() {
//
//                                            var password = document.getElementById('password').value;
//                                            var confirm = document.getElementById('confirm_password').value;
//
//                                            if (confirm !== password) {
//                                                var field = document.getElementById("checkconfirm")
//                                                field.innerHTML = "not match";
//                                            }
//                                        }


//                                        $("#password_update").submit(function () {
//                                            if ($("#password").val() != $("#confirm_password").val())
//                                            {
//                                                console.log("Masok Ajax");
//                                                alert("password should be same");
//                                                return false;
//                                            }
//                                        }),
                        $(document).ready(function () {

                            $(".created, .failed").hide();

                            var canceling;

                            $(function () {
                                $(".pure-form").validate({
                                    rules:
                                            {
                                                "username": {
                                                    required: true
                                                },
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
                                        var obj = $(".pure-form");
                                        if (!obj.hasClass("disabled"))
                                        {
                                            obj.addClass("disabled");
                                            var serializeData = obj.serialize();

                                            //                                                var form = $('.upd_profile')[0];
                                            //                                                var formData = new FormData(form);
                                            canceling = $.ajax({
                                                type: "POST",
                                                url: "ajax_pwd_update.php",
                                                data: serializeData,
                                                cache: true,
                                                success: function (data) {
                                                    console.log("Ajax Data: " + data);
                                                    console.log("Masok Ajax");
                                                    var response = data.split("|");

                                                    console.log("Response ajax: " + response[0]);
                                                    if (response[0] == 1) {

                                                                    setTimeout(function () {
                                                                        window.location.href = "index.php";
                                                                    }, 500);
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