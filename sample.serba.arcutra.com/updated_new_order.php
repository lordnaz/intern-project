
<?php
include_once("header.php");


$projName = $process->getAllProjectName();

$_SESSION["projName"] = $projName;

$id = $_SESSION["loginID"];
$roles = $_SESSION["roles"];
$fullname = $_SESSION["fullname"];
$profDetail = $process->getProfileInfo($id);
$listJob = $process->getAllListJob();
$rejectedComment = $process->getAllListUserApproval();

$jobByID = $_GET['id'];
$listJobByID = $process->getAllListJobByID($jobByID);
$rejectedComment = $process->getAllComments($jobByID);

$projName = $listJobByID["project_name"];
$company = $listJobByID["company"];
$pic = $listJobByID["pic"];
$email = $listJobByID["email"];
$contact = $listJobByID["no_tel"];
$printing = $listJobByID["printing_type"];
$job_status = $listJobByID["job_status"];
$description = $listJobByID["description"];
$delivery = $listJobByID["delivery_type"];
$receiver_name = $listJobByID["receiver_name"];
$address = $listJobByID["address"];
$postcode = $listJobByID["postcode"];
$phone_comp = $listJobByID["phoneno_comp"];
$art_work = $listJobByID["artwork_attchmnt"];
$boss_approval = $rejectedComment["boss_approval"];
$client_approval = $rejectedComment["client_approval"];
$description_supervisor = $rejectedComment["description"];
$client_description = $rejectedComment["client_description"];
include("nav.php");
?>

<div class="content-wrapper">
    <br>
    <section class="content ">
        <div class="container-fluid " >
            <div style="text-align: left;">
                <h3><span style="color: #000000">NEW</span> <span style="color: #28a745">ORDER</span></h3>
            </div>

            <div class="row ">
                <!--<div class="col-lg-3"></div> -->
                <!--                    <div class="card-body">-->
                <!--                        <div class="col-lg-12">-->

                <div class="col-md-12">
                    <div class="card card-primary">
                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="new_updated_order" class="new_updated_order text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">

                                        <div class="row">
                                            <div class="col-lg-6">
<!--                                                <input type="" class="form-control" value="<?php echo $jobByID ?>" name="id" id="id" style="border-radius: 25px;"><br>
                                                <input type="" class="form-control" value="<?php echo $fullname ?>" name="fullname" id="fullname" style="border-radius: 25px;"><br>
                                                <input type="" class="form-control" value="new design" name="status_design" id="status_design" style="border-radius: 25px;"><br>-->
                                                <div class="form-group row">
                                                    <label for="projName"class="col-sm-3 col-form-label">Project Name</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control projName" id="projName" name="projName" readonly="">
                                                            <option selected="true" disabled="" selected=""><?php echo $projName ?></option>
                                                        </select>
                                                    </div>
                                                </div>




                                                <div class="form-group row">
                                                    <label for="company"class="col-sm-3 col-form-label">Company</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="company" name="company" placeholder="Company" value="<?php echo $company ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="company"class="col-sm-3 col-form-label">PIC</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="pic" name="pic" placeholder="Pic Name" value="<?php echo $pic ?>"readonly>

                                                    </div> 
                                                </div>

                                                <div class="form-group row">
                                                    <label for="email"class="col-sm-3 col-form-label">Email</label>
                                                    <div class="col-sm-9">
                                                        <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com"  value="<?php echo $email ?>"readonly>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="contact"class="col-sm-3 col-form-label">Contact No</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="contact" name="contact" placeholder="Contact No" value="<?php echo $contact ?>"readonly>
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="printing"class="col-sm-3 col-form-label">Printing Type</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="printing" name="printing" placeholder="Printing Type" value="<?php echo $printing ?>"readonly>
                                                    </div>
                                                </div>




                                                <?php if ($roles == 'admin') : ?>


                                                    <div class="form-group row" id="attch">
                                                        <label for="attch"class="col-sm-3 col-form-label">Attachment</label>
                                                        <div class="col-sm-9">
                                                            <input type="file" class="form-control-file" id="attch" name="attch" required="" style="border: 1px solid #ced4da;">
                                                        </div>
                                                    </div>
                                                <?php endif ?>

                                                <?php if ($boss_approval == 'Rejected') : ?>



                                                    <div class="form-group row">
                                                        <label for="logo"class="col-sm-3 col-form-label">Supervisor Comment</label>
                                                        <div class="col-sm-9">
                                                            <textarea class="form-control" rows="3" id="desc" name="desc"  readonly placeholder="Description" ><?php echo $description_supervisor ?></textarea></div>
                                                    </div>
                                                
                                                 <?php endif ?>
                                                
                                                <?php if ($client_approval == 'Rejected') : ?>
                                                    <div class="form-group row">
                                                        <label for="logo"class="col-sm-3 col-form-label">Client Comment</label>
                                                        <div class="col-sm-9">
                                                            <textarea class="form-control" rows="3" id="desc" name="desc"  readonly placeholder="Description" ><?php echo $client_description ?></textarea></div>
                                                    </div>
                                               <?php endif ?>

                                                <div class="form-group row">
                                                    <label for="logo"class="col-sm-3 col-form-label">Description</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" rows="3" id="desc" name="desc"  readonly placeholder="Description" ><?php echo $description ?></textarea></div>
                                                </div>


                                            </div>

                                            <div class="col-lg-6">
                                                <!-- radio -->
                                                <div class="form-group">

                                                    <?php if ($delivery != 'None') : ?>
                                                        <div class="form-group row">
                                                            <label for="delivery"class="col-sm-3 col-form-label">Delivery Type</label>
                                                            <div class="col-sm-9">
                                                                <input type="text" class="form-control" id="delivery" name="delivery" placeholder="Delivery Type" value="<?php echo $delivery ?>"readonly>
                                                            </div>
                                                        </div>
                                                    <?php endif ?>

                                                    <div class="form-group row">
                                                        <label for="receiver_name"class="col-sm-3 col-form-label">Receiver Name</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="receiver_name" name="receiver_name" placeholder="Receiver Name" readonly value="<?php echo $receiver_name ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="logo"class="col-sm-3 col-form-label">Address</label>
                                                        <div class="col-sm-9">
                                                            <textarea class="form-control" rows="3" id="address" name="address" readonly placeholder="Address"><?php echo $address ?></textarea></textarea></div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="postcode"class="col-sm-3 col-form-label">Postcode</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="postcode" name="postcode" placeholder="Postcode" required="" value="<?php echo $postcode ?>"readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="phonenumber"class="col-sm-3 col-form-label">Phone Number</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="phone_comp" name="phone_comp" placeholder="Phone Number" required="" value="<?php echo $phone_comp ?>"readonly>
                                                        </div>
                                                    </div>


                                                    <input type="hidden" class="form-control" value="<?php echo $jobByID ?>" name="id" id="id" style="border-radius: 25px;"><br>
                                                    <input type="hidden" class="form-control" value="<?php echo $fullname ?>" name="fullname" id="fullname" style="border-radius: 25px;"><br>
                                                    <input type="hidden" class="form-control" value="New Design" name="status_design" id="status_design" style="border-radius: 25px;"><br>
                                                    <input type="hidden" class="form-control" value="In Progress" name="bos_approval" id="bos_approval" style="border-radius: 25px;"><br>
                                                    <input type="hidden" class="form-control" value="In Progress" name="client_approval" id="client_approval" style="border-radius: 25px;"><br>
                                                </div>





                                            </div>


                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-success alert-dismissible fade show created" role="alert">
                                                        <strong>Great!</strong> Order successfully submitted.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="alert alert-danger alert-dismissible fade show failed" role="alert">
                                                        <strong>Ops!</strong> Order submitted unsuccessful.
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

                            <?php if ($roles == 'admin') : ?>

                                <div class="row">

                                    <div class="col-6">
                                        <a href="main.php" class="btn btn-warning" style="margin-bottom: 40px; background-color: #f89824; margin-left: 50px; float: left;">Back</a>
                                    </div>
                                    <div class="col-6" style="text-align: center;">

                                        <button type="submit" name="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Submit</button> 
                                    </div>
                                    <!-- <div class="col-4"></div> -->
                                </div>

                            <?php endif ?>


                        </form>

                        <!--<div class="content-wrapper">-->
                        <?php if ($roles == 'superadmin') : ?>
                            <section class="content ">
                                <div class="container-fluid " >
                                    <div class="row">

                                        <div class="col-10">
                                            <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="superadmin_comment" class="superadmin_comment text-left login-container">

                                                <div class="form-group row">
                                                    <label for="logo"class="col-sm-3 col-form-label">Comments</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" rows="3" id="desc" name="desc"   placeholder="Please describe your comment on the artwork" ></textarea></div>
                                                </div>
                                                <input type="hidden" class="form-control" value="<?php echo $jobByID ?>" name="id" id="id" style="border-radius: 25px;"><br>
                                                <input type="hidden" class="form-control" value="Rejected" name="bos_approval" id="bos_approval" style="border-radius: 25px;"><br>
                                                <div class="col-10">
                                                    <div class="alert alert-success alert-dismissible fade show insert" role="alert">
                                                        <strong>Great!</strong> Order successfully submitted.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>


                                                <button type="submit2" name="submit2" class=" btn btn-success" style="margin-bottom: 40px;  margin-left: 60px; float: right;">Submit</button> 

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        <?php endif ?>   
                        <?php if ($roles == 'user') : ?>
                            <section class="content ">
                                <div class="container-fluid " >
                                    <div class="row">

                                        <div class="col-10">
                                            <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="client_comment" class="client_comment text-left login-container">

                                                <div class="form-group row" id="attch">
                                                    <label for="attch"class="col-sm-3 col-form-label">Attachment</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" class="form-control-file" id="attch" name="attch"  style="border: 1px solid #ced4da;">
                                                    </div>
                                                </div>




                                                <div class="form-group row">
                                                    <label for="logo"class="col-sm-3 col-form-label">Comments</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" rows="3" id="desc" name="desc"   placeholder="Please describe your comment on the artwork" ></textarea></div>
                                                </div>
                                                <input type="hidden" class="form-control" value="<?php echo $jobByID ?>" name="id" id="id" style="border-radius: 25px;"><br>
                                                <input type="hidden" class="form-control" value="Rejected" name="client_approval" id="client_approval" style="border-radius: 25px;"><br>
                                                <div class="col-10">
                                                    <div class="alert alert-success alert-dismissible fade show insert" role="alert">
                                                        <strong>Great!</strong> Order successfully submitted.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="col-6">

                                                    <button type="submit2" name="submit2" class=" btn btn-success" style="margin-bottom: 40px;  margin-left: 60px; float: right;">Submit</button> 
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        <?php endif ?> 


                        <?php if ($roles == 'printer') : ?>
                            <section class="content ">
                                <div class="container-fluid " >
                                    <div class="row">

                                        <div class="col-10">
                                            <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="invoice_uploaded" class="invoice_uploaded text-left login-container">

                                                <div class="form-group row" id="attch">
                                                    <label for="attch"class="col-sm-3 col-form-label">Attachment</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" class="form-control-file" id="attch" name="attch" required="" style="border: 1px solid #ced4da;">
                                                    </div>
                                                </div>
                                                <input type="hidden" class="form-control" value="<?php echo $jobByID ?>" name="id" id="id" style="border-radius: 25px;"><br>
                                                <input type="hidden" class="form-control" value="Wait Payment" name="printStat" id="printStat" style="border-radius: 25px;"><br>
                                                <div class="col-10">
                                                    <div class="alert alert-success alert-dismissible fade show insert" role="alert">
                                                        <strong>Great!</strong> Order successfully submitted.
                                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="col-7">

                                                    <button type="submit3" name="submit3" class=" btn btn-success" style="margin-bottom: 40px;  margin-left: 60px; float: right;">Submit</button> 
                                                </div>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        <?php endif ?> 

                        <!--</div>-->


                    </div>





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


                                                    $(".created, .failed").hide();




                                                    var projName;
                                                    projName = <?php echo json_encode($_SESSION["projName"]); ?>;
                                                    //console.log(company);


                                                    $(function () {
                                                        for (var i = 0, len = projName.length; i < len; i++) {
                                                            $('#projName').append(`<option value="${projName[i]["name"]}"> 
                               ${projName[i]["name"]} 
                          </option>`);
                                                        }

                                                    });


                                                    var canceling;
                                                    $(function () {
                                                        $(".new_updated_order").validate({

                                                            submitHandler: function ()
                                                            {
                                                                var obj = $(".new_updated_order");
                                                                if (!obj.hasClass("disabled"))
                                                                {
                                                                    // obj.addClass("disabled");
                                                                    // var serializeData = obj.serialize();

                                                                    var form = $('.new_updated_order')[0];
                                                                    var formData = new FormData(form);
                                                                    canceling = $.ajax({
                                                                        type: "POST",
                                                                        url: "ajax_update_order.php",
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
//                                                                            console.log("Masok sinike?");
                                                                                window.location.href = "main.php";
//                                                                                $('.new_updated_order').trigger("reset");
//                                                                            $('.new_updated_order').trigger("reset");
                                                                                //                                                            $('.new_order').trigger("reset");
                                                                                // notification
                                                                                $(".created").show();
                                                                                $(".failed").hide();
                                                                                //$(".duplicate").hide();
                                                                            } else if (response[0] == 2) {
                                                                                // reset form
                                                                                console.log("Masok sinike2?");
                                                                                $('.new_updated_order').trigger("reset");
                                                                                // notification
                                                                                $(".failed").show();
                                                                                $(".created").hide();
                                                                                //$(".duplicate").hide();
                                                                            } else {
                                                                                // reset form
                                                                                $('.new_updated_order').trigger("reset");
                                                                                // notification
                                                                                $(".failed").hide();
                                                                                $(".created").hide();
                                                                                //$(".duplicate").show();
                                                                            }

                                                                            obj.removeClass("disabled");
                                                                        }
                                                                    })
                                                                }
                                                            }
                                                        })
                                                    }) // register-officer



                                                })
</script>


<script type="text/javascript">
    $(document).ready(function () {



        $(".insert, .failed").hide();
        var canceling;
        $(function () {
            $(".superadmin_comment").validate({

                submitHandler: function ()
                {
                    var obj = $(".superadmin_comment");
                    if (!obj.hasClass("disabled"))
                    {
                        // obj.addClass("disabled");
                        // var serializeData = obj.serialize();

                        var form = $('.superadmin_comment')[0];
                        var formData = new FormData(form);
                        canceling = $.ajax({
                            type: "POST",
                            url: "ajax_update_aprovalSuperadmin.php",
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
//                                    console.log("Masok sinike?");
                                    // $(".superadmin_comment")[0].reset();
                                    window.location.href = "main.php";
                                    $('.superadmin_comment').trigger("reset");
                                    // notification
                                    $(".insert").show();
                                    $(".failed").hide();
                                    //$(".duplicate").hide();
                                } else if (response[0] == 2) {
                                    // reset form
                                    $('.superadmin_comment').trigger("reset");
                                    // notification
                                    $(".failed").show();
                                    $(".insert").hide();
                                    //$(".duplicate").hide();
                                } else {
                                    // reset form
                                    $('.superadmin_comment').trigger("reset");
                                    // notification
                                    $(".failed").hide();
                                    $(".insert").hide();
                                    //$(".duplicate").show();
                                }

                                obj.removeClass("disabled");
                            }
                        })
                    }
                }
            })
        });// description reject
        var canceling;
        $(function () {
            $(".client_comment").validate({

                submitHandler: function ()
                {
                    var obj = $(".client_comment");
                    if (!obj.hasClass("disabled"))
                    {
                        // obj.addClass("disabled");
                        // var serializeData = obj.serialize();

                        var form = $('.client_comment')[0];
                        var formData = new FormData(form);
                        canceling = $.ajax({
                            type: "POST",
                            url: "ajax_client_approval.php",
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
//                                    console.log("Masok sinike?");
                                    window.location.href = "main.php";
                                    // $(".superadmin_comment")[0].reset();
                                    $('.new_order').trigger("reset");
                                    // notification
                                    $(".insert").show();
                                    $(".failed").hide();
                                    //$(".duplicate").hide();
                                } else if (response[0] == 2) {
                                    // reset form
                                    $('.superadmin_comment').trigger("reset");
                                    // notification
                                    $(".failed").show();
                                    $(".insert").hide();
                                    //$(".duplicate").hide();
                                } else {
                                    // reset form
                                    $('.superadmin_comment').trigger("reset");
                                    // notification
                                    $(".failed").hide();
                                    $(".insert").hide();
                                    //$(".duplicate").show();
                                }

                                obj.removeClass("disabled");
                            }
                        })
                    }
                }
            })
        });// 


        var canceling;
        $(function () {
            $(".invoice_uploaded").validate({

                submitHandler: function ()
                {
                    var obj = $(".invoice_uploaded");
                    if (!obj.hasClass("disabled"))
                    {
                        // obj.addClass("disabled");
                        // var serializeData = obj.serialize();

                        var form = $('.invoice_uploaded')[0];
                        var formData = new FormData(form);
                        canceling = $.ajax({
                            type: "POST",
                            url: "ajax_upload_invoice.php",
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
//                                    console.log("Masok sinike?");
                                    window.location.href = "main.php";
                                    // $(".superadmin_comment")[0].reset();
//                                    $('.invoice_uploaded').trigger("reset");
                                    // notification
                                    $(".insert").show();
                                    $(".failed").hide();
                                    //$(".duplicate").hide();
                                } else if (response[0] == 2) {
                                    // reset form
                                    $('.invoice_uploaded').trigger("reset");
                                    // notification
                                    $(".failed").show();
                                    $(".insert").hide();
                                    //$(".duplicate").hide();
                                } else {
                                    // reset form
                                    $('.invoice_uploaded').trigger("reset");
                                    // notification
                                    $(".failed").hide();
                                    $(".insert").hide();
                                    //$(".duplicate").show();
                                }

                                obj.removeClass("disabled");
                            }
                        })
                    }
                }
            })
        });// 
    })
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
        $('#submit2').prop('disabled', true);
    });
</script>


<?php
include_once('footer.php');
?>
