<?php

require_once("_config.php");

//**********************************************************************//
//                                                                      //
//              PHP MySQL Backend Process                               //
//              Fullstack : Nazrul                                      //
//              Date : 20200914                                         //
//              Version : 1.0                                           //
//              Description : Backend logic for CRM                     //
//                                                                      //
//**********************************************************************//

class Process {

    function InitDB($host, $uname, $pwd, $database) {
        $this->db_host = $host;
        $this->username = $uname;
        $this->pwd = $pwd;
        $this->database = $database;
    }

    function checkUserRecord($email) {

        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection checkUserRecord Failed: " . mysqli_connect_errno();
            exit();
        }

        if ($stmt = $mysqli->prepare("SELECT * FROM user WHERE email = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("s", $email);
            /* Execute it */
            $stmt->execute();

            /* store result */
            $stmt->store_result();

            $result = $stmt->num_rows;

            $stmt->close();
        } else {
            /* Error */
            echo "Prepared checkSubscribersRecord Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getUserInfo($email, $password) {

        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getUserInfo Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM user WHERE email = ? AND password = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ss", $email, $password);
            /* Execute it */
            $stmt->execute();

            /* store result */
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $result = array();
                $stmt->bind_result($id, $user_id, $password, $roles, $employee_id, $fullname, $position, $internal_brc_id, $client_cmp_id, $client_brc_id, $phoneno, $email, $email_validation, $first_timer, $status, $created_by, $created_at, $modify_at, $department, $hod, $phoneno_comp, $address, $postcode);

                while ($stmt->fetch()) {
                    $result["id"] = $id;
                    $result["username"] = $user_id;
                    $result["password"] = $password;
                    $result["roles"] = $roles;
                    $result["employee_id"] = $employee_id;
                    $result["fullname"] = $fullname;
                    $result["position"] = $position;
                    $result["internal_brc_id"] = $internal_brc_id;
                    $result["client_cmp_id"] = $client_cmp_id;
                    $result["client_brc_id"] = $client_brc_id;
                    $result["phoneno"] = $phoneno;
                    $result["email"] = $email;
                    $result["email_validation"] = $email_validation;
                    $result["first_timer"] = $first_timer;
                    $result["status"] = $status;
                    $result["created_by"] = $created_by;
                    $result["created_at"] = $created_at;
                    $result["modify_at"] = $modify_at;
                    $result["department"] = $department;
                    $result["hod"] = $hod;
                    $result["phoneno_comp"] = $phoneno_comp;
                    $result["address"] = $address;
                    $result["postcode"] = $postcode;
                }
            } else {

                $stmt->close();
                $result = 0;
            }
            /* Close statement */
        } else {
            /* Error */
            echo "Prepared getUserInfo Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();

        return $result;
    }

    function UpdateUserInfoByID($id, $username, $password, $fullname, $nric, $bank, $bank_acc, $phonenum, $email, $parent, $investment, $created_at, $status) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection UpdateUserInfoByID Failed: " . mysqli_connect_errno();
            exit();
        }

        echo "Backend: " . $created_at . "\n";

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE user_login SET UserID = ?, Password = ?, Fullname = ?, NRIC = ?, Bank = ?, AccNum = ?, PhoneNumber = ?, Email = ?, ParentID = ?, Investment = ?, created_at = ?, user_status = ? WHERE id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssssssssissi", $username, $password, $fullname, $nric, $bank, $bank_acc, $phonenum, $email, $parent, $investment, $created_at, $status, $id);

// echo $stmt;
            /* Execute it */
            $stmt->execute();
        } else {
            /* Error */
            echo "Prepared UpdateUserInfoByID Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

//  end of UpdateUserInfoByID
//new function   
    function getAllProjectName() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllProjectName Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT name FROM project_name ORDER BY name ASC")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($name);
            while ($stmt->fetch()) {
//                $result[$count]["id"] = $id;
                $result[$count]["name"] = $name;


                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllProjectName Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllInvName() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllInvName Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM inv_list ORDER BY name ASC")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $name, $quantity, $latest_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["name"] = $name;
                $result[$count]["quantity"] = $quantity;
                $result[$count]["latest_at"] = $latest_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllInvName Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getProfileInfo($id) {

        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getProfileInfo Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM user WHERE id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("i", $id);
            /* Execute it */
            $stmt->execute();

            /* store result */
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $result = array();
                $stmt->bind_result($id, $user_id, $password, $roles, $employee_id, $fullname, $position, $internal_brc_id, $client_cmp_id, $client_brc_id, $phoneno, $email, $email_validation, $first_timer, $status, $created_by, $created_at, $modify_at, $department, $hod, $phoneno_comp, $address, $postcode);

                while ($stmt->fetch()) {
                    $result["id"] = $id;
                    $result["username"] = $user_id;
                    $result["password"] = $password;
                    $result["roles"] = $roles;
                    $result["employee_id"] = $employee_id;
                    $result["fullname"] = $fullname;
                    $result["position"] = $position;
                    $result["internal_brc_id"] = $internal_brc_id;
                    $result["client_cmp_id"] = $client_cmp_id;
                    $result["client_brc_id"] = $client_brc_id;
                    $result["phoneno"] = $phoneno;
                    $result["email"] = $email;
                    $result["email_validation"] = $email_validation;
                    $result["first_timer"] = $first_timer;
                    $result["status"] = $status;
                    $result["created_by"] = $created_by;
                    $result["created_at"] = $created_at;
                    $result["modify_at"] = $modify_at;
                    $result["department"] = $department;
                    $result["hod"] = $hod;
                    $result["phoneno_comp"] = $phoneno_comp;
                    $result["address"] = $address;
                    $result["postcode"] = $postcode;
                }
            } else {

                $stmt->close();
                $result = 0;
            }
            /* Close statement */
        } else {
            /* Error */
            echo "Prepared getProfileInfo Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();

        return $result;
    }

    function UpdateProfilByID($id, $fullname, $phoneno, $email, $department, $hod, $phoneno_comp, $address, $postcode, $pwd) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection UpdateProfilByID Failed: " . mysqli_connect_errno();
            exit();
        }

//        echo "Backend: " . $created_at . "\n";

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE user SET fullname = ?, phoneno = ?, email = ?, department = ?, hod = ? ,phoneno_comp = ?, address = ?, postcode = ?,password=? WHERE id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssssssssi", $fullname, $phoneno, $email, $department, $hod, $phoneno_comp, $address, $postcode, $pwd, $id);

// echo $stmt;
            /* Execute it */
            $stmt->execute();
        } else {
            /* Error */
            echo "Prepared UpdateProfilByID Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

    function registerProfile($email, $password, $fullname, $roles, $position) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection registerProfile Failed: " . mysqli_connect_errno();
            exit();
        }

        $created_by = $_SESSION["loginID"];
//
        $now_dt = date("Y-m-d H:i:s");

        if ($stmt = $mysqli->prepare("INSERT INTO user (email, password, fullname, roles, position, created_by, created_at, modify_at) VALUES (?,?,?,?,?,?,?,?)")) {



            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssssiss", $email, $password, $fullname, $roles, $position, $created_by, $now_dt, $now_dt);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);

            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared registerProfile Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function updatePassword($password, $email) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updatePassword Failed: " . mysqli_connect_errno();
            exit();
        }

//        echo "Backend: " . $created_at . "\n";

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE user SET password = ? WHERE email = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ss", $password, $email);

// echo $stmt;
            /* Execute it */
            $stmt->execute();
        } else {
            /* Error */
            echo "Prepared updatePassword Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

    function newOrder($projName, $company, $email, $contact, $pic, $radio1, $status, $job_option, $order_status, $desc, $radio2, $receiver_name, $address, $postcode, $phone_comp, $img_attch, $proof_attch, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newOrder Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//

        if ($radio1 == "Non-Printing") {
            $radio2 = "None";
        };
        $now_dt = date("Y-m-d H:i:s");

        if ($stmt = $mysqli->prepare("INSERT INTO list_job (project_name, company, email, no_tel, pic, printing_type, job_status, job_option, order_status, description, delivery_type, receiver_name, address, postcode, phoneno_comp, created_at, modify_at, artwork_attchmnt,proof_hod_attch,designer) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ssssssssssssssssssss", $projName, $company, $email, $contact, $pic, $radio1, $status, $job_option, $order_status, $desc, $radio2, $receiver_name, $address, $postcode, $phone_comp, $now_dt, $now_dt, $img_attch, $proof_attch, $fullname);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);

            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared newOrder Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllOrder() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllInvName Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM list_job ORDER BY job_id ASC")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($job_id, $project_name, $company, $email, $no_tel, $pic, $dateline, $designer, $printing_type, $artwork_attchmnt, $proof_hod_attch, $job_status, $job_option, $order_status, $description, $delivery_type, $receiver_name, $address, $postcode, $phoneno_comp, $created_at, $modify_at);
            while ($stmt->fetch()) {
                $result[$count]["job_id"] = $job_id;
                $result[$count]["project_name"] = $project_name;
                $result[$count]["company"] = $company;
                $result[$count]["email"] = $email;
                $result[$count]["no_tel"] = $no_tel;
                $result[$count]["pic"] = $pic;
                $result[$count]["dateline"] = $dateline;
                $result[$count]["designer"] = $designer;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["artwork_attchmnt"] = $artwork_attchmnt;
                $result[$count]["proof_hod_attch"] = $proof_hod_attch;
                $result[$count]["job_status"] = $job_status;
                $result[$count]["job_option"] = $job_option;
                $result[$count]["order_status"] = $order_status;
                $result[$count]["description"] = $description;
                $result[$count]["delivery_type"] = $delivery_type;
                $result[$count]["receiver_name"] = $receiver_name;
                $result[$count]["address"] = $address;
                $result[$count]["postcode"] = $postcode;
                $result[$count]["phoneno_comp"] = $phoneno_comp;
                $result[$count]["created_at"] = $created_at;
                $result[$count]["modify_at"] = $modify_at;
                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllInvName Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllListJob() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.designer, list_job.job_id, list_job.project_name, list_job.company, list_job.pic, list_job.artwork_attchmnt, list_job.created_at, list_job.job_status, list_job.modify_at  FROM list_job left join design_uploaded on design_uploaded.design_id=list_job.job_id")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $designer, $jobID, $projName, $company, $pic, $artwork_attchmnt, $created_at, $status, $modify_at);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["designer"] = $designer;
                $result[$count]["job_id"] = $jobID;
                $result[$count]["project_name"] = $projName;
                $result[$count]["company"] = $company;
                $result[$count]["pic"] = $pic;
                $result[$count]["artwork_attchmnt"] = $artwork_attchmnt;
                $result[$count]["created_at"] = $created_at;
                $result[$count]["modify_at"] = $modify_at;
                $result[$count]["job_status"] = $status;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllListJobByID($jobByID) {

        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJobByID Failed: " . mysqli_connect_errno();
            exit();
        }



        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM list_job WHERE job_id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("i", $jobByID);
            /* Execute it */
            $stmt->execute();

            /* store result */
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $result = array();
                $stmt->bind_result($jobByID, $projName, $company, $email, $contact, $pic, $dateline, $designer, $radio1, $art_attch, $proof_hod, $job_status, $job_option, $order_status, $desc, $radio2, $receiver_name, $address, $postcode, $phone_comp, $created_at, $modify_at);

                while ($stmt->fetch()) {
                    $result["job_id"] = $jobByID;
                    $result["project_name"] = $projName;
                    $result["company"] = $company;
                    $result["email"] = $email;
                    $result["no_tel"] = $contact;
                    $result["pic"] = $pic;
                    $result["dateline"] = $dateline;
                    $result["designer"] = $designer;
                    $result["printing_type"] = $radio1;
                    $result["artwork_attchmnt"] = $art_attch;
                    $result["proof_hod_attch"] = $proof_hod;
                    $result["job_status"] = $job_status;
                    $result["job_option"] = $job_option;
                    $result["order_status"] = $order_status;
                    $result["description"] = $desc;
                    $result["delivery_type"] = $radio2;
                    $result["receiver_name"] = $receiver_name;
                    $result["address"] = $address;
                    $result["postcode"] = $postcode;
                    $result["phoneno_comp"] = $phone_comp;
                    $result["created_at"] = $created_at;
                    $result["modify_at"] = $modify_at;
                }
            } else {

                $stmt->close();
                $result = 0;
            }
            /* Close statement */
        } else {
            /* Error */
            echo "Prepared getProfileInfo Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();

        return $result;
    }

    function newUpdateOrder($id, $fullname, $status_design, $img_ecpt, $bos_approval, $client_approval) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newUpdateOrder Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");

        $stmt = $mysqli->prepare("SELECT * FROM design_uploaded WHERE design_id = ?");
        /* Bind parameters
          s - string, b - blob, i - int, etc */
        $stmt->bind_param("i", $id);
        /* Execute it */
        $stmt->execute();

        /* store result */
        $stmt->store_result();

        $result = $stmt->num_rows;

        $stmt->close();



        if ($result == 0) {
            $stmt = $mysqli->prepare("INSERT INTO design_uploaded (design_id, designer, status, image,boss_approval,client_approval, created_at, modify_at) VALUES (?,?,?,?,?,?,?,?)");
//            echo "Masukkeni ?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("isssssss", $id, $fullname, $status_design, $img_ecpt, $bos_approval, $client_approval, $now_dt, $now_dt);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
            $status_design = 'Waiting Approval';

            $stmt = $mysqli->prepare("UPDATE list_job SET job_status =?, modify_at = ? where job_id=?");
            $stmt->bind_param("ssi", $status_design, $now_dt, $id);
            /* Execute it */
            $stmt->execute();

            /* Close statement */
            $stmt->close();
            return true;
        } else {
            /* Error */
            $stmt = $mysqli->prepare("UPDATE design_uploaded SET image =?, modify_at = ?, boss_approval=?, client_approval=? where design_id=?");
//            echo "Prepared newUpdateOrder Statement Error: %s\n" . $mysqli->error;
//            return false; // false value always echo null
//            echo "SINI";
            $stmt->bind_param("ssssi", $img_ecpt, $now_dt, $bos_approval, $client_approval, $id);

// echo $stmt;
            /* Execute it */
            $stmt->execute();


            $status_design = 'Waiting Approval';

            $stmt = $mysqli->prepare("UPDATE list_job SET job_status =?, modify_at = ? where job_id=?");
            $stmt->bind_param("ssi", $status_design, $now_dt, $id);
            /* Execute it */
            $stmt->execute();
            $stmt->close();
            return true;
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllListSuperadmin() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval, design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status, list_job.project_name, list_job.printing_type, list_job.delivery_type, list_job.artwork_attchmnt, list_job.proof_hod_attch   FROM list_job , design_uploaded where design_uploaded.design_id=list_job.job_id")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $projName, $printing_type, $dellivery_type, $artwork_attchmnt, $proof_hod_attch);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["delivery_type"] = $dellivery_type;
                $result[$count]["artwork_attchmnt"] = $artwork_attchmnt;
                $result[$count]["proof_hod_attch"] = $proof_hod_attch;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function approvalSuperadminByID($id, $bos_approval, $desc) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updatePassword Failed: " . mysqli_connect_errno();
            exit();
        }

//        echo "Backend: " . $created_at . "\n";
//        $bos_approval = "REJECTED";
        $now_dt = date("Y-m-d H:i:s");
        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE design_uploaded SET boss_approval = ?, description =? , modify_at = ? WHERE design_id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssi", $bos_approval, $desc, $id, $now_dt);
            echo "SINI";
// echo $stmt;
            /* Execute it */
            $stmt->execute();
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared updatePassword Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

    function rejectedAdmin($id, $bos_approval, $desc, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newOrder Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");

        if ($stmt = $mysqli->prepare("UPDATE design_uploaded SET boss_approval = ?, description = ? , modify_at = ?,boss_rejected=? WHERE design_id = ?")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ssssi", $bos_approval, $desc, $now_dt, $fullname, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared newOrder Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function approvedAdmin($id, $bos_approval, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newOrder Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//


        $now_dt = date("Y-m-d H:i:s");

        if ($stmt = $mysqli->prepare("UPDATE design_uploaded SET boss_approval = ? , modify_at = ?,boss_approved=?  WHERE design_id = ?")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssi", $bos_approval, $now_dt, $fullname, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared newOrder Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllListUserApproval() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer, design_uploaded.client_description,design_uploaded.description, list_job.project_name, list_job.printing_type, list_job.delivery_type   FROM list_job , design_uploaded where design_uploaded.design_id=list_job.job_id AND boss_approval ='Approved'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $client_description,$supervisor_description, $projName, $printing_type, $dellivery_type);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["client_description"] = $client_description;
                $result[$count]["supervisor_description"] = $supervisor_description;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["dellivery_type"] = $dellivery_type;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function approvedClient($id, $client_approval, $print_type, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newOrder Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
        if ($print_type == "Non-Printing")
            $print_status = 'Artwork To Be Send';
        else {
            $print_status = 'Printing In Progress';
        }
        $now_dt = date("Y-m-d H:i:s");

        if ($stmt = $mysqli->prepare("UPDATE design_uploaded SET client_approval = ? , modify_at = ? , print_status=?,client_approved=? WHERE design_id = ?")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ssssi", $client_approval, $now_dt, $print_status, $fullname, $id);
            /* Execute it */
            $stmt->execute();
            if ($print_type == "Non-Printing")
                $print_status = 'Completed';
            else {
                $print_status == 'Printing Ongoing';
            };

            $stmt = $mysqli->prepare("UPDATE list_job SET job_status =?, modify_at = ? where job_id=?");
            $stmt->bind_param("ssi", $print_status, $now_dt, $id);
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared newOrder Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function rejectedClient($id, $client_approval, $desc, $img_ecpt, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newOrder Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");

        if ($stmt = $mysqli->prepare("UPDATE design_uploaded SET client_approval = ?, client_description = ? , modify_at = ? ,client_rejected =? WHERE design_id = ?")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ssssi", $client_approval, $desc, $now_dt, $fullname, $id);
            /* Execute it */
            $stmt->execute();

            /* Close statement */

            if ($img_ecpt != NULL) {

                $stmt = $mysqli->prepare("UPDATE list_job SET artwork_attchmnt =?, modify_at = ? where job_id=?");
                $stmt->bind_param("ssi", $img_ecpt, $now_dt, $id);
                $stmt->execute();
            }
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared newOrder Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllOrderCreated() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT list_job.job_id, list_job.project_name, list_job.company, list_job.pic, list_job.artwork_attchmnt,list_job.proof_hod_attch, list_job.created_at, list_job.job_status, list_job.order_status , list_job.job_option FROM list_job WHERE job_id NOT in (SELECT design_id FROM design_uploaded)")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($jobID, $projName, $company, $pic, $artwork_attchmnt, $proof_hod_attch, $created_at, $status, $order_status, $job_option);
            while ($stmt->fetch()) {
                $result[$count]["job_id"] = $jobID;
                $result[$count]["project_name"] = $projName;
                $result[$count]["company"] = $company;
                $result[$count]["pic"] = $pic;
                $result[$count]["artwork_attchmnt"] = $artwork_attchmnt;
                $result[$count]["proof_hod_attch"] = $proof_hod_attch;
                $result[$count]["created_at"] = $created_at;
                $result[$count]["job_status"] = $status;
                $result[$count]["order_status"] = $order_status;
                $result[$count]["job_option"] = $job_option;
                
                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllListPrinting() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status,design_uploaded.printer_incharge, list_job.project_name, list_job.printing_type, list_job.delivery_type   FROM list_job , design_uploaded where design_uploaded.design_id=list_job.job_id AND printing_type ='printing' AND client_approval = 'approved'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $printer_incharge, $projName, $printing_type, $dellivery_type);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["printer_incharge"] = $printer_incharge;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["dellivery_type"] = $dellivery_type;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function printIncharge($id, $printer_incharge) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection printIncharge Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE design_uploaded SET printer_incharge = ? WHERE design_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("si", $printer_incharge, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared printIncharge Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function printStatus($id, $print_type, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection printIncharge Failed: " . mysqli_connect_errno();
            exit();
        }



        if ($print_type == 'Non-Printing') {
            $print_status = "Artwork Sent";
        } elseif ($print_type == 'Received') {
            $print_status = "Received";
        } else {
            $print_status = "Order Delivery In Progress";
        }
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE list_job SET job_status = ? ,modify_at = ?,receiver_name=?  WHERE job_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssi", $print_status, $now_dt, $fullname, $id);
            /* Execute it */
            $stmt->execute();
            if ($print_type == 'Received') {
                $print_status = "Received";
            } else {
                $print_status = 'Artwork Sent';
            }
            $stmt = $mysqli->prepare("UPDATE design_uploaded SET print_status = ?,modify_at = ? WHERE design_id = ?");
            $stmt->bind_param("ssi", $print_status, $now_dt, $id);
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ? ,print_incharge=?,modify_at=? WHERE print_id = ?");
            $stmt->bind_param("sssi", $print_status, $fullname, $now_dt, $id);
            $stmt->execute();

            $stmt = $mysqli->prepare("UPDATE delivery_list SET delivery_status = ? ,delivery_incharge=?,modify_at=? WHERE id = ?");
            $stmt->bind_param("sssi", $print_status, $fullname, $now_dt, $id);
            $stmt->execute();
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared printIncharge Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getPrintingList() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT print_id,type_printing,print_incharge, print_status FROM printing_list")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($printID, $type_printing, $printPIC, $printStatus);
            while ($stmt->fetch()) {
                $result[$count]["print_id"] = $printID;
                $result[$count]["type_printing"] = $type_printing;
                $result[$count]["print_incharge"] = $printPIC;
                $result[$count]["print_status"] = $printStatus;


                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getListPrinting() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status,design_uploaded.printer_incharge, list_job.project_name, list_job.printing_type, list_job.delivery_type ,printing_list.print_id , printing_list.type_printing, printing_list.print_status FROM list_job  left join design_uploaded ON design_uploaded.design_id=list_job.job_id   left JOIN  printing_list on list_job.job_id=printing_list.print_id where design_uploaded.client_approval = 'Approved' AND  list_job.printing_type != 'Non-Printing'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $printer_incharge, $projName, $printing_type, $dellivery_type, $printID, $printBy, $printStatus);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["printer_incharge"] = $printer_incharge;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["delivery_type"] = $dellivery_type;
                $result[$count]["print_id"] = $printID;
                $result[$count]["type_printing"] = $printBy;
                $result[$count]["print_status"] = $printStatus;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function printType($id, $print_type, $delv_type, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection printIncharge Failed: " . mysqli_connect_errno();
            exit();
        }
        if ($print_type == "Internal Printing") {

            $print_status = "Printing Ongoing";
        } else {

            $print_status = "Waiting Printing Approval";
        };

        $stmt = $mysqli->prepare("SELECT * FROM printing_list WHERE print_id = ?");
        /* Bind parameters
          s - string, b - blob, i - int, etc */
        $stmt->bind_param("i", $id);
        /* Execute it */
        $stmt->execute();

        /* store result */
        $stmt->store_result();

        $result = $stmt->num_rows;

        $stmt->close();

        $now_dt = date("Y-m-d H:i:s");

        if ($result == 0) {

            $stmt = $mysqli->prepare("INSERT INTO printing_list (print_id, type_printing,print_status, created_at, modify_at, print_assigner) VALUES (?,?,?,?,?,?)");
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("isssss", $id, $print_type, $print_status, $now_dt, $now_dt, $fullname);
            /* Execute it */
            $stmt->execute();
            $stmt = $mysqli->prepare("UPDATE design_uploaded SET print_status = ?,modify_at=? WHERE design_id = ?");
            $stmt->bind_param("ssi", $print_type, $now_dt, $id);
            $stmt->execute();
            if ($print_type == "Internal Printing") {
                $print_status = "Delivery In Progress";
                $stmt = $mysqli->prepare("INSERT INTO delivery_list (id, delivery_type,delivery_status,delivery_incharge, created_at, modify_at) VALUES (?,?,?,?,?,?)");
                $stmt->bind_param("isssss", $id, $delType, $print_status, $fullname, $now_dt, $now_dt);
                $stmt->execute();
            }
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else if ($result > 0) {
            if ($print_type == "Internal Printing" && $delv_type == 'Self-Pickup') {

                $print_status = "Printing Ongoing";
            } else {

                $print_status = "Ready To Collect";
            };



//            echo "sini eh";
            /* Error */
//            $print_status = "Ready To Collect";
            $stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ? ,print_incharge=?,modify_at=? WHERE print_id = ?");
            $stmt->bind_param("sssi", $print_status, $fullname, $now_dt, $id);
            $stmt->execute();

            $stmt = $mysqli->prepare("UPDATE list_job SET job_status = ?,modify_at=? WHERE job_id = ?");
            $stmt->bind_param("ssi", $print_status, $now_dt, $id);
            $stmt->execute();
        } else {

            echo "Prepared printIncharge Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null 
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getPrintingAll() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status,design_uploaded.printer_incharge, list_job.project_name, list_job.printing_type, list_job.delivery_type ,list_job.company, list_job.pic, printing_list.print_id , printing_list.type_printing , printing_list.print_status, printing_list.invoice,printing_list.receipt FROM list_job  join design_uploaded ON design_uploaded.design_id=list_job.job_id  JOIN  printing_list on list_job.job_id=printing_list.print_id")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $printer_incharge, $projName, $printing_type, $dellivery_type, $company, $pic, $printID, $printBy, $printStatus, $invoice, $receipt);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["printer_incharge"] = $printer_incharge;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["delivery_type"] = $dellivery_type;
                $result[$count]["company"] = $company;
                $result[$count]["pic"] = $pic;
                $result[$count]["print_id"] = $printID;
                $result[$count]["type_printing"] = $printBy;
                $result[$count]["print_status"] = $printStatus;
                $result[$count]["invoice"] = $invoice;
                $result[$count]["receipt"] = $receipt;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getDeliveryAll() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status,design_uploaded.printer_incharge, list_job.project_name, list_job.printing_type, list_job.delivery_type ,list_job.company, list_job.pic, printing_list.print_id , printing_list.type_printing , printing_list.print_status, printing_list.track_no FROM list_job  join design_uploaded ON design_uploaded.design_id=list_job.job_id  JOIN  printing_list on list_job.job_id=printing_list.print_id JOIN delivery_list on list_job.job_id=delivery_list.id WHERE printing_list.type_printing != 'Non-Printing' AND list_job.delivery_type != 'Self-Pickup'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $printer_incharge, $projName, $printing_type, $dellivery_type, $company, $pic, $printID, $printBy, $printStatus, $track_no);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["printer_incharge"] = $printer_incharge;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["delivery_type"] = $dellivery_type;
                $result[$count]["company"] = $company;
                $result[$count]["pic"] = $pic;
                $result[$count]["print_id"] = $printID;
                $result[$count]["type_printing"] = $printBy;
                $result[$count]["print_status"] = $printStatus;
                $result[$count]["track_no"] = $track_no;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function updatePrinting($id, $printStat, $delType) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection printIncharge Failed: " . mysqli_connect_errno();
            exit();
        }
        if ($delType == "Self-Pickup") {
            $printStat = "Ready To Collect";
        } else {
            $printStat = $printStat;
        }
//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ? WHERE print_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("si", $printStat, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared printIncharge Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function updateTrackingNo($id, $desc, $printStat) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updateTrackingNo Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE printing_list SET track_no = ?, print_status= ? ,modify_at=? WHERE print_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssi", $desc, $printStat, $now_dt, $id);
            /* Execute it */
            $stmt->execute();

            $stmt = $mysqli->prepare("UPDATE delivery_list SET track_no = ? ,delivery_status=?,modify_at=? WHERE id = ?");
            $stmt->bind_param("sssi", $desc, $printStat, $now_dt, $id);
            $stmt->execute();


//            $print_status = 'Delivery In Progress';
//
//            $stmt = $mysqli->prepare("UPDATE list_job SET job_status =?, modify_at = ? where job_id=?");
//            $stmt->bind_param("ssi", $print_status, $now_dt, $id);
//            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared updateTrackingNo Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function clientReceived($id, $print_status, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updateTrackingNo Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ?,pic_collect=?,modify_at=? WHERE print_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssi", $print_status, $fullname, $now_dt, $id);
            /* Execute it */
            $stmt->execute();
            $print_status = 'Received';

            $stmt = $mysqli->prepare("UPDATE list_job SET job_status =?, modify_at = ?,receiver_name=? where job_id=?");
            $stmt->bind_param("sssi", $print_status, $now_dt, $fullname, $id);
            $stmt->execute();

// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared updateTrackingNo Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getExternalPrinting() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status,design_uploaded.printer_incharge, list_job.project_name, list_job.printing_type, list_job.delivery_type ,printing_list.print_id , printing_list.type_printing, printing_list.print_status , printing_list.invoice, printing_list.receipt FROM list_job  left join design_uploaded ON design_uploaded.design_id=list_job.job_id   left JOIN  printing_list on list_job.job_id=printing_list.print_id where printing_list.type_printing = 'External Printing'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $printer_incharge, $projName, $printing_type, $dellivery_type, $printID, $printBy, $printStatus, $invoice, $receipt);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["printer_incharge"] = $printer_incharge;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["delivery_type"] = $dellivery_type;
                $result[$count]["print_id"] = $printID;
                $result[$count]["type_printing"] = $printBy;
                $result[$count]["print_status"] = $printStatus;
                $result[$count]["invoice"] = $invoice;
                $result[$count]["receipt"] = $receipt;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function acceptExternalPrint($id, $print_status, $fullname, $delType) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updateTrackingNo Failed: " . mysqli_connect_errno();
            exit();
        }


        if ($print_status == 'Waiting Printing Approval') {
            $print_status = "Wait Invoice";
        } elseif ($print_status == 'Printing Ongoing') {
            $print_status = "Ready To Collect";
        } else {
            $print_status = "Printing Ongoing";
        }
//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ?, print_incharge=?,modify_at=? WHERE print_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("sssi", $print_status, $fullname, $now_dt, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            if ($print_status == "Printing Ongoing") {
                $print_status = "Delivery In Progress";
                $stmt = $mysqli->prepare("INSERT INTO delivery_list (id, delivery_type,delivery_status,delivery_incharge, created_at, modify_at) VALUES (?,?,?,?,?,?)");


//            echo"masukeni?";
                /* Bind parameters
                  s - string, b - blob, i - int, etc */
                $stmt->bind_param("isssss", $id, $delType, $print_status, $fullname, $now_dt, $now_dt);
                /* Execute it */
                $stmt->execute();
            }
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared updateTrackingNo Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function uploadInvoice($id, $img_ecpt, $printStat, $fullname) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updateTrackingNo Failed: " . mysqli_connect_errno();
            exit();
        }

//        $internal_branch_id = $_SESSION["internal_brc_id"];
//
        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($printStat == 'Verify Payment') {

            $stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ?, receipt=?,receipt_uploader=?,modify_at=? WHERE print_id = ?");
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ssssi", $printStat, $img_ecpt, $fullname, $now_dt, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else if ($printStat == 'Wait Payment') {

            $stmt = $mysqli->prepare("UPDATE printing_list SET print_status = ?, invoice=?,invoice_uploader=?,modify_at=? WHERE print_id = ?");
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ssssi", $printStat, $img_ecpt, $fullname, $now_dt, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared updateTrackingNo Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getDeliveryExternal() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT design_uploaded.design_id, design_uploaded.image, design_uploaded.boss_approval,design_uploaded.client_approval, design_uploaded.designer,design_uploaded.print_status,design_uploaded.printer_incharge, list_job.project_name, list_job.printing_type, list_job.delivery_type ,list_job.company, list_job.pic, printing_list.print_id , printing_list.type_printing , printing_list.print_status, printing_list.track_no FROM list_job  join design_uploaded ON design_uploaded.design_id=list_job.job_id  JOIN  printing_list on list_job.job_id=printing_list.print_id JOIN delivery_list ON list_job.job_id=delivery_list.id WHERE printing_list.type_printing = 'External Printing' AND list_job.delivery_type = 'Delivery'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($designID, $attachment, $bossApproval, $clientApproval, $designer, $print_status, $printer_incharge, $projName, $printing_type, $dellivery_type, $company, $pic, $printID, $printBy, $printStatus, $track_no);
            while ($stmt->fetch()) {
                $result[$count]["design_id"] = $designID;
                $result[$count]["image"] = $attachment;
                $result[$count]["boss_approval"] = $bossApproval;
                $result[$count]["client_approval"] = $clientApproval;
                $result[$count]["designer"] = $designer;
                $result[$count]["print_status"] = $print_status;
                $result[$count]["printer_incharge"] = $printer_incharge;
                $result[$count]["project_name"] = $projName;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["delivery_type"] = $dellivery_type;
                $result[$count]["company"] = $company;
                $result[$count]["pic"] = $pic;
                $result[$count]["print_id"] = $printID;
                $result[$count]["type_printing"] = $printBy;
                $result[$count]["print_status"] = $printStatus;
                $result[$count]["track_no"] = $track_no;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function acceptedOrder($id, $order) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection acceptedOrder Failed: " . mysqli_connect_errno();
            exit();
        }

        $now_dt = date("Y-m-d H:i:s");
//        echo"sini?";
        if ($stmt = $mysqli->prepare("UPDATE list_job SET order_status = ? WHERE job_id = ?")) {
//            echo"masukeni?";
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("si", $order, $id);
            /* Execute it */
            $stmt->execute();
// printf($mysqli->error);
//            echo "SINI";
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared acceptedOrder Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllMeeting() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllMeeting Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM meeting WHERE status_flag = 1 order by date_start desc")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            // $stmt->bind_param("ss", $datestart, $dateend);
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $req_id, $req_name, $description, $department, $status_flag, $date_start, $date_end, $created_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["req_id"] = $req_id;
                $result[$count]["req_name"] = $req_name;
                $result[$count]["description"] = $description;
                $result[$count]["department"] = $department;
                $result[$count]["status_flag"] = $status_flag;
                $result[$count]["date_start"] = $date_start;
                $result[$count]["date_end"] = $date_end;
                $result[$count]["created_at"] = $created_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllMeeting Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllMeetingByReqID() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllMeetingByReqID Failed: " . mysqli_connect_errno();
            exit();
        }


        $req_id = $_SESSION["loginID"];

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM meeting WHERE req_id = ? order by date_start desc")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("i", $req_id);
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $req_id, $req_name, $description, $department, $status_flag, $date_start, $date_end, $created_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["req_id"] = $req_id;
                $result[$count]["req_name"] = $req_name;
                $result[$count]["description"] = $description;
                $result[$count]["department"] = $department;
                $result[$count]["status_flag"] = $status_flag;
                $result[$count]["date_start"] = $date_start;
                $result[$count]["date_end"] = $date_end;
                $result[$count]["created_at"] = $created_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllMeetingByReqID Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllRequestMeeting() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllRequestMeeting Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM meeting WHERE status_flag = 0 order by date_start desc")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            // $stmt->bind_param("ss", $datestart, $dateend);
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $req_id, $req_name, $description, $department, $status_flag, $date_start, $date_end, $created_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["req_id"] = $req_id;
                $result[$count]["req_name"] = $req_name;
                $result[$count]["description"] = $description;
                $result[$count]["department"] = $department;
                $result[$count]["status_flag"] = $status_flag;
                $result[$count]["date_start"] = $date_start;
                $result[$count]["date_end"] = $date_end;
                $result[$count]["created_at"] = $created_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllRequestMeeting Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function findMeetingByDate($datestart, $dateend) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection findMeeting Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM meeting WHERE date_start BETWEEN ? AND ? and status_flag = 1")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ss", $datestart, $dateend);
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $req_id, $req_name, $description, $department, $status_flag, $date_start, $date_end, $created_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["req_id"] = $req_id;
                $result[$count]["req_name"] = $req_name;
                $result[$count]["description"] = $description;
                $result[$count]["department"] = $department;
                $result[$count]["status_flag"] = $status_flag;
                $result[$count]["date_start"] = $date_start;
                $result[$count]["date_end"] = $date_end;
                $result[$count]["created_at"] = $created_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared findMeeting Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function requestMeeting($id, $fullname, $description, $department, $startdate, $enddate) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection requestMeeting Failed: " . mysqli_connect_errno();
            exit();
        }

        $now_dt = date("Y-m-d H:i:s");
        $status = 0;

        if ($stmt = $mysqli->prepare("INSERT INTO meeting (req_id, req_name, description, department, status_flag, date_start, date_end,created_at) VALUES (?,?,?,?,?,?,?,?)")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("isssisss", $id, $fullname, $description, $department, $status, $startdate, $enddate, $now_dt);
            /* Execute it */
            $stmt->execute();
            // printf($mysqli->error);

            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared requestMeeting Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllLeave() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllLeave Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM staff_leave WHERE status_flag = 1 order by date_start desc")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            // $stmt->bind_param("ss", $datestart, $dateend);
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $req_id, $req_name, $description, $type, $status_flag, $date_start, $date_end, $created_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["req_id"] = $req_id;
                $result[$count]["req_name"] = $req_name;
                $result[$count]["description"] = $description;
                $result[$count]["type"] = $type;
                $result[$count]["status_flag"] = $status_flag;
                $result[$count]["date_start"] = $date_start;
                $result[$count]["date_end"] = $date_end;
                $result[$count]["created_at"] = $created_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllLeave Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function findLeaveByDate($datestart, $dateend) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection findLeaveByDate Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM staff_leave WHERE date_start BETWEEN ? AND ? and status_flag = 1")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ss", $datestart, $dateend);
            /* Execute it */
            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($id, $req_id, $req_name, $description, $type, $status_flag, $date_start, $date_end, $created_at);
            while ($stmt->fetch()) {
                $result[$count]["id"] = $id;
                $result[$count]["req_id"] = $req_id;
                $result[$count]["req_name"] = $req_name;
                $result[$count]["description"] = $description;
                $result[$count]["type"] = $type;
                $result[$count]["status_flag"] = $status_flag;
                $result[$count]["date_start"] = $date_start;
                $result[$count]["date_end"] = $date_end;
                $result[$count]["created_at"] = $created_at;

                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared findLeaveByDate Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function requestLeave($requester, $description, $type, $startdate, $enddate) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection requestLeave Failed: " . mysqli_connect_errno();
            exit();
        }

        $now_dt = date("Y-m-d H:i:s");
        $status = 1;
        $id = "";

        if ($stmt = $mysqli->prepare("INSERT INTO staff_leave (req_id, req_name, description, type, status_flag, date_start, date_end,created_at) VALUES (?,?,?,?,?,?,?,?)")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("isssisss", $id, $requester, $description, $type, $status, $startdate, $enddate, $now_dt);
            /* Execute it */
            $stmt->execute();
            // printf($mysqli->error);

            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared requestLeave Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function approveMeeting($id) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection approveMeeting Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE meeting SET status_flag = 1 WHERE id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("i", $id);

            /* Execute it */
            $stmt->execute();
        } else {
            /* Error */
            echo "Prepared approveMeeting Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

    function rejectMeeting($id) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection rejectMeeting Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE meeting SET status_flag = 2 WHERE id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("i", $id);

            /* Execute it */
            $stmt->execute();
        } else {
            /* Error */
            echo "Prepared rejectMeeting Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

    function updateStock($value, $id) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection updateStock Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("UPDATE inv_list SET quantity = ? WHERE id = ? limit 1")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("ii", $value, $id);

            /* Execute it */
            $stmt->execute();
        } else {
            /* Error */
            echo "Prepared updateStock Statement Error: %s\n" . $mysqli->error;
            return false;
        }

        /* Close connection */
        $mysqli->close();
        return true;
    }

    function newRestock($invName, $quantity, $price, $desc) {

        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection newRestock Failed: " . mysqli_connect_errno();
            exit();
        }

        $now_dt = date("Y-m-d H:i:s");
        $updated_by = $_SESSION["fullname"];

        if ($stmt = $mysqli->prepare("INSERT INTO inv_purc_record (item_id, quantity, price, description, updated_by, created_at) VALUES (?,?,?,?,?,?)")) {

            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("iiisss", $invName, $quantity, $price, $desc, $updated_by, $now_dt);
            /* Execute it */
            $stmt->execute();
            // printf($mysqli->error);

            /* Close statement */
            $stmt->close();

            /* Create a prepared statement */
            if ($stmt = $mysqli->prepare("UPDATE inv_list SET quantity = quantity + ? WHERE id = ? limit 1")) {
                /* Bind parameters
                  s - string, b - blob, i - int, etc */
                $stmt->bind_param("ii", $quantity, $invName);

                /* Execute it */
                $stmt->execute();
            } else {
                /* Error */
                echo "Prepared newRestock Statement Error: %s\n" . $mysqli->error;
                return false;
            }
        } else {
            /* Error */
            echo "Prepared newRestock Statement Error: %s\n" . $mysqli->error;
            return false; // false value always echo null
        }

        /* Close connection */
        $mysqli->close();
        return true;  // true value always echo 1
    }

    function getAllListCompleteJob() {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("Select * from list_job where job_status='Received'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */


            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($job_id, $project_name, $company, $email, $no_tel, $pic, $dateline, $designer, $printing_type, $artwork_attchmnt, $proof_hod_attch, $job_status, $job_option, $order_status, $description, $delivery_type, $receiver_name, $address, $postcode, $phoneno_comp, $created_at, $modify_at);
            while ($stmt->fetch()) {
                $result[$count]["job_id"] = $job_id;
                $result[$count]["project_name"] = $project_name;
                $result[$count]["company"] = $company;
                $result[$count]["email"] = $email;
                $result[$count]["no_tel"] = $no_tel;
                $result[$count]["pic"] = $pic;
                $result[$count]["dateline"] = $dateline;
                $result[$count]["designer"] = $designer;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["artwork_attchmnt"] = $artwork_attchmnt;
                $result[$count]["proof_hod_attch"] = $proof_hod_attch;
                $result[$count]["job_status"] = $job_status;
                $result[$count]["job_option"] = $job_option;
                $result[$count]["order_status"] = $order_status;
                $result[$count]["description"] = $description;
                $result[$count]["delivery_type"] = $delivery_type;
                $result[$count]["receiver_name"] = $receiver_name;
                $result[$count]["address"] = $address;
                $result[$count]["postcode"] = $postcode;
                $result[$count]["phoneno_comp"] = $phoneno_comp;
                $result[$count]["created_at"] = $created_at;
                $result[$count]["modify_at"] = $modify_at;
                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }

    function getAllListReport($from_date, $to_date) {
        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJob Failed: " . mysqli_connect_errno();
            exit();
        }

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("Select * from list_job  WHERE DATE_FORMAT(created_at,'%Y-%m-%d') Between '" . $from_date . "' AND '" . $to_date . "'  AND job_status='Received'")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            /* Execute it */


            $stmt->execute();

            $result = array();
            $count = 0;
            $stmt->bind_result($job_id, $project_name, $company, $email, $no_tel, $pic, $dateline, $designer, $printing_type, $artwork_attchmnt, $proof_hod_attch, $job_status, $job_option, $order_status, $description, $delivery_type, $receiver_name, $address, $postcode, $phoneno_comp, $created_at, $modify_at);
            while ($stmt->fetch()) {
                $result[$count]["job_id"] = $job_id;
                $result[$count]["project_name"] = $project_name;
                $result[$count]["company"] = $company;
                $result[$count]["email"] = $email;
                $result[$count]["no_tel"] = $no_tel;
                $result[$count]["pic"] = $pic;
                $result[$count]["dateline"] = $dateline;
                $result[$count]["designer"] = $designer;
                $result[$count]["printing_type"] = $printing_type;
                $result[$count]["artwork_attchmnt"] = $artwork_attchmnt;
                $result[$count]["proof_hod_attch"] = $proof_hod_attch;
                $result[$count]["job_status"] = $job_status;
                $result[$count]["job_option"] = $job_option;
                $result[$count]["order_status"] = $order_status;
                $result[$count]["description"] = $description;
                $result[$count]["delivery_type"] = $delivery_type;
                $result[$count]["receiver_name"] = $receiver_name;
                $result[$count]["address"] = $address;
                $result[$count]["postcode"] = $postcode;
                $result[$count]["phoneno_comp"] = $phoneno_comp;
                $result[$count]["created_at"] = $created_at;
                $result[$count]["modify_at"] = $modify_at;
                $count++;
            }
            /* Close statement */
            $stmt->close();
        } else {
            /* Error */
            echo "Prepared getAllListJob Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();
        return $result;
    }


     function getAllComments($jobByID) {

        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getAllListJobByID Failed: " . mysqli_connect_errno();
            exit();
        }



        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT * FROM design_uploaded WHERE design_id = ?")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("i", $jobByID);
            /* Execute it */
            $stmt->execute();

            /* store result */
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $result = array();
                $stmt->bind_result($id, $design_id, $image, $uploaded, $designer, $status, $boss_approval, $boss_approved, $boss_rejected, $client_approval, $client_approved, $client_rejected, $print_status, $printer_incharge, $description, $client_description, $created_at, $modify_at);

                while ($stmt->fetch()) {
                    $result["id"] = $id;
                    $result["design_id"] = $design_id;
                    $result["image"] = $image;
                    $result["uploaded"] = $uploaded;
                    $result["designer"] = $designer;
                    $result["status"] = $status;
                    $result["boss_approval"] = $boss_approval;
                    $result["boss_approved"] = $boss_approved;
                    $result["boss_rejected"] = $boss_rejected;
                    $result["boss_rejected"] = $boss_rejected;
                    $result["client_approval"] = $client_approval;
                    $result["client_approved"] = $client_approved;
                    $result["client_rejected"] = $client_rejected;
                    $result["print_status"] = $print_status;
                    $result["printer_incharge"] = $printer_incharge;
                    $result["description"] = $description;
                    $result["client_description"] = $client_description;
                    $result["created_at"] = $created_at;
                    $result["modify_at"] = $modify_at;
                    
                }
            } else {

                $stmt->close();
                $result = 0;
            }
            /* Close statement */
        } else {
            /* Error */
            echo "Prepared getProfileInfo Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();

        return $result;
    }



    function getMonthCostData($month, $year) {

        /* Create a new mysqli object with database connection parameters */
        $mysqli = new mysqli($this->db_host, $this->username, $this->pwd, $this->database);

        if (mysqli_connect_errno()) {
            echo "Connection getMonthCostData Failed: " . mysqli_connect_errno();
            exit();
        }

        $dateCustom = "%".$year."-".$month."-%";

        /* Create a prepared statement */
        if ($stmt = $mysqli->prepare("SELECT SUM(price) AS Costing FROM inv_purc_record WHERE created_at LIKE ?;")) {
            /* Bind parameters
              s - string, b - blob, i - int, etc */
            $stmt->bind_param("s", $dateCustom);
            /* Execute it */
            $stmt->execute();

            /* store result */
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $result = array();
                $stmt->bind_result($Costing);

                while ($stmt->fetch()) {
                    $result["Costing"] = $Costing;
                }
            } else {

                $stmt->close();
                $result = 0;
            }
            /* Close statement */
        } else {
            /* Error */
            echo "Prepared getMonthCostData Statement Error: %s\n" . $mysqli->error;
        }

        /* Close connection */
        $mysqli->close();

        return $result;
    }
//new function 
}

$process = new Process();

$process->InitDB(/* hostname */$DBSERVER,
        /* username */ $DBUSER,
        /* password */ $DBPASS,
        /* database name */ $DBNAME
);
?>
