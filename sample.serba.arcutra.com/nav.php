<?php
$roles = $_SESSION["roles"];
?>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
                </li>

            </ul>
            <ul class="nav navbar-nav flex-fill justify-content-center">
                <img src="dist/img/test.png" class="rounded mx-auto d-block" style="width:10%">
            </ul>

            <ul class="navbar-nav ml-auto">

                <div class="row">
                    <div class="col-12">
                        <ul class="navbar-nav ml-auto">
                         <!--<a href="signup.php"><small class="brand-text font-weight-light text-muted">Sign In</small></a><span> &#47;</span><a href="signup.php"><small class="brand-text font-weight-light text-muted">Sign Up</small></a>-->
                            <div class="mb-auto"><b>Welcome! </b></div>&nbsp;
                            <div class="mb-auto text-info"><b><?php echo $_SESSION["username"] ?></b></div>

                        </ul>

                        <ul class="navbar-nav ml-auto">
                            <small class="mb-auto breadcrumb-item "><a href="javascript:;" class="logout">Logout</a></small>
                            <!-- <small class="mb-auto breadcrumb-item"><a href="#">Sign Up</a></small> -->
                        </ul>
                    </div>
                </div>

                <div class="user-panel mt-2 mb-3 d-flex">
                    <div class="image">
                        <img src="dist/img/avatar6.png" class="img-circle elevation-2" alt="Avatar">
                    </div>
                </div>


            </ul>

        </nav>

        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->

            <br>

            <div class="brand-link">
                <div class="container-fluid">
                    <span class="brand-text font-weight-light text-white"><b>SERBA</b></span>
                    <span class="brand-text font-weight-light text-success"><b>DINAMIK</b></span><br>
                    <small class="brand-text font-weight-light text-white">CREATIVE SYSTEM</small>
                    <!--</a>-->

                </div>
            </div>
            <!-- Sidebar -->
            <div class="sidebar">

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                             with font-awesome or any other icon font library -->
                        <li class="nav-item">
                            <a href="main.php" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                        </li>

                        <?php if ($roles == 'user') : ?>
                            <li class="nav-item">
                                <a href="new_order.php" class="nav-link ">
                                    <i class="nav-icon fas fa-cart-plus"></i>
                                    <p>
                                        New Job Order 
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="new_meeting.php" class="nav-link ">
                                    <i class="nav-icon fas fa-tasks"></i>
                                    <p>
                                        Request Meeting 
                                    </p>
                                </a>
                            </li>

                        <?php endif ?>

                        <?php if ($roles == 'admin' || $roles == 'superadmin') : ?>

                            <li class="nav-item">
                                <a href="inv_order.php" class="nav-link ">
                                    <i class="nav-icon fas fa-warehouse"></i>
                                    <p>
                                        Inventory 
                                    </p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="meeting_approval.php" class="nav-link ">
                                    <i class="nav-icon fas fa-calendar-check"></i>
                                    <p>
                                        Approve Meeting
                                    </p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="reg_leave.php" class="nav-link ">
                                    <i class="nav-icon fas fa-hiking"></i>
                                    <p>
                                        Register Leaves
                                    </p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="sign_up.php" class="nav-link ">
                                    <i class="nav-icon fas fa-user-plus"></i>
                                    <p>
                                        Create User 
                                    </p>
                                </a>
                            </li>
      
                        <?php endif ?>

                        <li class="nav-item">
                            <a href="upd_profile.php" class="nav-link ">
                                <i class="nav-icon fas fa-user-edit"></i>
                                <p>
                                    Profile 
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="javascript:;" class="nav-link logout">
                                <i class="nav-icon fas fa-sign-out-alt"></i>
                                <p>
                                    Logout 
                                </p>
                            </a>
                        </li>


                        <?php if ($roles == 'admin' || $roles == 'superadmin') : ?>
                            <li class="nav-header">REPORTING</li>
                            <li class="nav-item">
                                <a href="print_report.php" class="nav-link ">
                                    <i class="nav-icon far fa-folder-open"></i>
                                    <p>
                                        Job History
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="inventory_report.php" class="nav-link ">
                                    <i class="nav-icon far fa-folder-open"></i>
                                    <p>
                                        Stock Purchasing 
                                    </p>
                                </a>
                            </li>
                        <?php endif ?>


                    </ul>

                </nav>




            </div>
            <!-- /.sidebar -->
        </aside>