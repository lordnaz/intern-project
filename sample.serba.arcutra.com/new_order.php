<?php
include_once("header.php");


$projName = $process->getAllProjectName();
$_SESSION["projName"] = $projName;
$id = $_SESSION["loginID"];
$roles = $_SESSION["roles"];
$profDetail = $process->getProfileInfo($id);
$listJob = $process->getAllListJob();
$jobByID = $_GET['id'];
$listJobByID = $process->getAllListJobByID($jobByID);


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

                <div class="col-md-12">
                    <div class="card card-primary">
                        <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="new_order" class="new_order text-left login-container">
                            <div class="row">
                                <div class="card-body">
                                    <div class="col-lg-1"></div>
                                    <div class="col-lg-12">
                                        <input type="hidden" class="form-control" value="Work In Progress" name="status" id="status" style="border-radius: 25px;"><br>
                                        <input type="hidden" class="form-control" value="Order Created" name="order_status" id="order_status" style="border-radius: 25px;"><br>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <!--<input type="" class="form-control" value="<?php echo $jobByID ?>" name="id" id="id" style="border-radius: 25px;"><br>-->
                                                <!--<input type="" class="form-control" value="<?php echo $projName ?>" name="id" id="id" style="border-radius: 25px;"><br>-->
                                                <div class="form-group row">
                                                    <label for="projName"class="col-sm-3 col-form-label">Project Name</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control projName" id="projName" name="projName" required="">
                                                            <option selected="true" disabled="" selected=""><?php echo $projName ?></option>
                                                        </select>
                                                    </div>
                                                </div>




                                                <div class="form-group row">
                                                    <label for="company"class="col-sm-3 col-form-label">Company</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="company" name="company" placeholder="Company" value="<?php echo $company ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="company"class="col-sm-3 col-form-label">PIC</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="pic" name="pic" placeholder="Pic Name" value="<?php echo $pic ?>">

                                                    </div> 
                                                </div>

                                                <div class="form-group row">
                                                    <label for="email"class="col-sm-3 col-form-label">Email</label>
                                                    <div class="col-sm-9">
                                                        <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required="" value="<?php echo $email ?>">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="contact"class="col-sm-3 col-form-label">Contact No</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" class="form-control" id="contact" name="contact" placeholder="Contact No" required=""value="<?php echo $contact ?>">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label for="job_option"class="col-sm-3 col-form-label">Job Status</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control job_option" id="job_option" name="job_option" required="">
                                                            <option selected="true" disabled="">Choose Status</option>
                                                            <option value="Normal">Normal</option>
                                                            <option value="Urgent">Urgent</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="form-group row" id="proof_hod">
                                                    <label for="proof_hod"class="col-sm-3 col-form-label">Proof HOD</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" class="form-control-file"  name="proof_hod" required="" style="border: 1px solid #ced4da;">
                                                    </div>
                                                </div>

                                                <!-- radio -->
                                                <div class="form-group ">
                                                    <div class="row ">
                                                        <div class="col-lg-4"> 
                                                            <label for="email">Printing Type:</label>
                                                        </div>  
                                                        <div class="col-lg-4"> 
                                                            <div class="form-check ">
                                                                <input class="form-check-input printing" type="radio" name="radio1" value="Printing" <?php echo ($printing == 'Printing') ? 'checked' : '' ?>>
                                                                <label class="form-check-label">Printing</label>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4"> 
                                                            <div class="form-check ">
                                                                <input class="form-check-input printing" type="radio" name="radio1" value="Non-Printing" <?php echo ($printing == 'Non-Printing' || $printing == null ) ? 'checked' : '' ?>>
                                                                <label class="form-check-label">Non-Printing</label>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>




                                                <div class="form-group row" id="attch">
                                                    <label for="attch" class="col-sm-3 col-form-label">Attachment</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" class="form-control-file" id="attch" name="attch" required="" style="border: 1px solid #ced4da;">
                                                    </div>
                                                </div>


                                                <div class="form-group row">
                                                    <label for="logo"class="col-sm-3 col-form-label">Description</label>
                                                    <div class="col-sm-9">
                                                        <textarea class="form-control" rows="3" id="desc" name="desc" required="" placeholder="Please state the details such as size, qty, material"><?php echo $description ?></textarea></div>
                                                </div>


                                            </div>

                                            <div class="col-lg-6">
                                                <!-- radio -->
                                                <div class="form-group ">
                                                    <div class="row radio2" id ="radio2">
                                                        <div class="col-lg-4"> 
                                                            <label for="email">Delivery:</label>
                                                        </div>  
                                                        <div class="col-lg-4"> 
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="radio2" value="Delivery" id="delivery" <?php echo ($delivery == 'Delivery') ? 'checked' : '' ?>>
                                                                <label class="form-check-label" >Delivery</label>
                                                            </div></div>
                                                        <div class="col-lg-4"> 
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="radio2" id="selfpickup" value="Self-Pickup"  <?php echo ($delivery == 'Self-Pickup' || $delivery == null ) ? 'checked' : '' ?>>
                                                                <label class="form-check-label">Self-Pickup</label>
                                                            </div></div>

                                                    </div>

                                                    <div class="form-group row" id="receiverTag">
                                                        <label for="receiver_name"class="col-sm-3 col-form-label">Receiver Name</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="receiver_name" name="receiver_name" placeholder="Receiver Name" required="" value="<?php echo $receiver_name ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="logo" class="col-sm-3 col-form-label">Address</label>
                                                        <div class="col-sm-9">
                                                            <textarea class="form-control" rows="3" id="address" name="address" placeholder="Address"><?php echo $address ?></textarea></textarea></div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="postcode" class="col-sm-3 col-form-label">Postcode</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="postcode" name="postcode" placeholder="Postcode" required="" value="<?php echo $postcode ?>">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="phonenumber" class="col-sm-3 col-form-label">Phone Number</label>
                                                        <div class="col-sm-9">
                                                            <input type="text" class="form-control" id="phone_comp" name="phone_comp" placeholder="Phone Number" required="" value="<?php echo $phone_comp ?>">
                                                        </div>
                                                    </div>



                                                </div>





                                            </div>


                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="alert alert-success alert-dismissible fade show created" role="alert">
                                                        <strong>Great!</strong> Order succesfully submitted.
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
                            <div class="row">

                                <div class="col-6">
                                    <a href="main.php" class="btn btn-warning" style="margin-bottom: 40px; background-color: #f89824; margin-left: 50px; float: left;">Back</a>
                                </div>

                                <div class="col-6" style="text-align: center;">

                                    <button type="submit" name="submit" class="btn btn-success" style="margin-bottom: 40px;  margin-right: 50px; float: right;">Register</button> 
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



                                $(".created, .failed, .radio2, #receiverTag, #proof_hod").hide();
                                var projName;
                                projName = <?php echo json_encode($_SESSION["projName"]); ?>;



                                $(function () {
                                    for (var i = 0, len = projName.length; i < len; i++) {
                                        $('#projName').append(`<option value="${projName[i]["name"]}"> 
                               ${projName[i]["name"]} 
                          </option>`);
                                    }

                                });



//                                $("#new_order").submit(function () {
//                                    if ($("input[type='submit']").val() == "text 1") {
//                                        alert("Please confirm if everything is correct");
//                                        $("input[type='submit']").val("text 2");
//                                        return false;
//                                    }
//                                });






                                $(".job_option").change(function () {

                                    var job_option = $(this).val();

                                    console.log(job_option);

                                    if (job_option == "Urgent") {

                                        $("#proof_hod").show();

                                    } else {

                                        $("#proof_hod").hide();

                                    }
                                });

                                $(".printing").click(function () {

                                    var printing = $(this).val();

                                    console.log(printing);

                                    if (printing == "Printing") {
                                        $('.radio2').show();
                                        $("#radio2").show();
                                        $("#receiverTag").show();

                                    } else {
                                        $('.radio2').hide();
                                        $("#radio2").hide();
                                        $("#receiverTag").hide();
                                    }
                                });


                                var canceling;
                                $(function () {
                                    $(".new_order").validate({
                                        rules:
                                                {
                                                    "officer": {
                                                        required: true
                                                    },
                                                    "company": {
                                                        required: true
                                                    },
                                                    "branch_opt": {
                                                        required: true
                                                    },
                                                    "position": {
                                                        required: true
                                                    },
                                                    "email": {
                                                        required: true
                                                    },
                                                    "contact": {
                                                        required: true
                                                    },
                                                    "projName": {
                                                        required: true
                                                    }
                                                },
                                        submitHandler: function ()
                                        {
                                            var obj = $(".new_order");
                                            if (!obj.hasClass("disabled"))
                                            {

                                                var form = $('.new_order')[0];
                                                var formData = new FormData(form);
                                                canceling = $.ajax({
                                                    type: "POST",
                                                    url: "ajax_new_order.php",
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
                                                            
                                                             alert("Order successfully submitted");
                                                            // reset form
//                                                            location.reload();
//                                                            $(".new_order")[0].reset();
//                                                            $('.new_order').trigger("reset");
                                                            // notification
                                                            $(".created").show();
                                                            $(".failed").hide();
                                                            //$(".duplicate").hide();
                                                        } else if (response[0] == 2) {
                                                            // reset form
                                                            $('.new_order').trigger("reset");
                                                            // notification
                                                            $(".failed").show();
                                                            $(".created").hide();
                                                            //$(".duplicate").hide();
                                                        } else {
                                                            // reset form
                                                            $('.new_order').trigger("reset");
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
            "autoWidth": false

        });

    });</script>



<?php
include_once('footer.php');
?>
