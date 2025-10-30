<?php
        if(session_id() == "" || !isset($_SESSION)) {
            //session isn't started
            session_start();
        }

        // test user session
        // $_SESSION["login"]=0;

        $GLOBAL_DATETIME = "Asia/Kuala_Lumpur";
        date_default_timezone_set($GLOBAL_DATETIME);


        // Localhost
        $DBSERVER = "localhost";
        $DBUSER = "arcutrac_serba";  
        $DBPASS = "Serba123!";
        $DBNAME = "arcutrac_serba";


        $baseURL = "http://serba.arcutra.com";  // SIT

        $redirectMain = $baseURL."/main.php";
        $redirectAdmin = $baseURL."/admin.php";
        

        $APPNAME = "Serba Dinamik Apps";

        define('BASEPATH', $baseURL);
?>