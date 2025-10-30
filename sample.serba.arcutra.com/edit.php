<?php
include("_process.php");

error_reporting(0);

$user = $_SESSION["UserID"];

if ($_SESSION["login"] == 1) {

    session_start();
    $user = $_SESSION["UserID"];
    $user_type = $_SESSION["UserType"];

    if ($user_type != 1) {
        header("Location: " . $redirectMain); /* Redirect browser */
    }
    // echo $_SERVER['REQUEST_URI'];		
} else {
    session_unset();
    header("Location: " . $baseURL); /* Redirect browser */
    exit();
}

$id = $_GET["id"];

$getSubs = $process->getSubscriberById($id);


$id = $getSubs["id"];
$user_id = $getSubs["user_id"];
$password = $getSubs["password"];
$fullname = $getSubs["fullname"];
$nric = $getSubs["nric"];
$bank = $getSubs["bank"];
$acc_num = $getSubs["acc_num"];
$phonenum = $getSubs["phonenum"];
$user_type = $getSubs["user_type"];
$email = $getSubs["email"];
$parent_id = $getSubs["parent_id"];
$investment = $getSubs["investment"];
$created_at = $getSubs["created_at"];
$modify_at = $getSubs["modify_at"];
$status = $getSubs["status"];
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Smart Gold</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">


        <link rel="stylesheet" href="css/bootstrap.css"/>
        <link rel="stylesheet" href="css/bootstrap-theme.css"/>
        <link rel="stylesheet" href="css/style.css"/>
        <link rel="stylesheet" href="css/jquery-ui.css"/>	

        <script src="js/jquery-3.3.1.slim.js"></script>
        <script src="js/jquery-3.2.1.js"></script>
        <script src="js/jquery-ui.js"></script>
        <script src="js/jquery.validate.js"></script>
        <script src="js/popper.js"></script>
        <script src="js/bootstrap.bundle.js"></script>
        <script src="js/bootstrap.js"></script>
        <script src="js/main.js"></script>
    </head>
    <body>

        <!-- navbar -->
        <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar" aria-expanded="false">
                        <span class="icon-bar"></span>	
                        <span class="icon-bar"></span>	
                        <span class="icon-bar"></span>	
                    </button>

                    <a class="navbar-brand go-to" href="<?php echo $baseURL ?>" go-to="landing-page" style="color: orange"><strong>smartgold.com.my</strong></a>
                </div>

                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a class="go-to auth logout" go-to="about-us" data-toggle="modal" data-target="#regisModal">Logout</a></li>		
                    </ul>
                </div>	

            </div>	
        </nav>

        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4"></div>
                <div class="col-lg-4">
                    <h3 style="text-align: center; padding-top: 40px;">UPDATE USER INFO</h3><br>

                    <form enctype='multipart/form-data' method='post' onsubmit="return false"  accept-charset='UTF-8' name="update-form" class="update-form text-center login-container">


                        <input type="hidden" class="form-control" value="<?php echo $id ?>" name="id" id="id" style="border-radius: 25px;"><br>

                        <label>User ID</label>
                        <input type="text" class="form-control" value="<?php echo $user_id ?>" name="username" id="username" style="border-radius: 25px;"><br>

                        <label>Password</label>
                        <input type="text" class="form-control" id="password" name="password" value="<?php echo $password ?>" style="border-radius: 25px;"><br>

                        <label>Fullname</label>
                        <input type="text" class="form-control" value="<?php echo $fullname ?>" name="fullname" id="fullname" style="border-radius: 25px;"><br>

                        <label>NRIC</label>
                        <input type="text" class="form-control" value="<?php echo $nric ?>" name="nric" id="nric" style="border-radius: 25px;"><br>

                        <label>Bank</label>
                        <input type="text" class="form-control" value="<?php echo $bank ?>" name="bank" id="bank" style="border-radius: 25px;"><br>

                        <label>Bank Account</label>
                        <input type="text" class="form-control" value="<?php echo $acc_num ?>" name="bank_acc" id="bank_acc" style="border-radius: 25px;"><br>

                        <label>Phone Number</label>
                        <input type="text" class="form-control" value="<?php echo $phonenum ?>" name="phonenum" id="phonenum" style="border-radius: 25px;"><br>

                        <label>E-Mail</label>
                        <input type="email" class="form-control" value="<?php echo $email ?>" name="email" id="email" style="border-radius: 25px;"><br>

                        <label>Registered By</label>
                        <input type="text" class="form-control" value="<?php echo $parent_id ?>" name="parent" id="parent" style="border-radius: 25px;"><br>

                        <label>Investment Amount</label>
                        <input type="text" class="form-control" value="<?php echo $investment ?>" name="investment" id="investment" style="border-radius: 25px;"><br>

                        <label>Join Date</label>
                        <input type="date" class="form-control" value="<?php echo $created_at ?>" name="created_at" id="created_at" style="border-radius: 25px;"><br>

                        <label>Account Status</label>
                        <input type="text" class="form-control" value="<?php echo $status ?>" name="status" id="status" style="border-radius: 25px;"><br>

                        <br>

                        <div class="row">
                            <div class="col-lg-4"></div>
                            <div class="col-lg-4">
                                <input class="btn login_btn form-control" type="submit" name="submit" value="Update" style="border-radius: 25px;"><br>
                            </div>
                            <div class="col-lg-4"></div>
                        </div>


                    </form>
                </div>
                <div class="col-lg-4"></div>
            </div>
        </div>


        <div style="padding-top: 50px;"></div>

        <section class="footer">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4"></div>
                    <div class="col-lg-4">
                        <center>
                            <h6 style="color:black;">NFY Legacy Systems © 2020. All Rights Reserved</h6>
                        </center>
                    </div>
                    <div class="col-lg-4"></div>
                </div>
            </div>

        </section>


    </body>
</html>