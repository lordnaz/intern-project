<?php

require_once("_process.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__.'/vendor/autoload.php';

$login_id = $_SESSION["loginID"];
$fullname = $_SESSION["fullname"];
$employee_id = $_SESSION["employee_id"];
$projName = $_POST["projName"];
$company = $_POST["company"];
$pic = $_POST["pic"];
$email = $_POST["email"];
$contact = $_POST["contact"];
$radio1 = $_POST["radio1"];
$status = $_POST["status"];
$job_option = $_POST["job_option"];
$order_status = $_POST["order_status"];
$desc = $_POST["desc"];
$radio2 = $_POST["radio2"];
$receiver_name = $_POST["receiver_name"];
$address = $_POST["address"];
$postcode = $_POST["postcode"];
$phone_comp = $_POST["phone_comp"];


//$filename= date('dmYHis').str_replace(" ", "", basename($_FILES["attch"]["name"]));
if ($filename = $_FILES['attch']['name'] != NULL){
  $filename   = uniqid() . "_" . time(); // 5dab1961e93a7-1571494241
  $extension  = pathinfo( $_FILES["attch"]["name"], PATHINFO_EXTENSION ); // jpg
  $fileAttach   = $filename . "." . $extension; // 5dab1961e93a7_1571494241.jpg

  // $filename = $_FILES['attch']['name'];
  $location = "upload/attachment/".$login_id;
  if(!is_dir($location)){
    mkdir($location, 0755);
  }
  $location .= "/".$fileAttach;

  move_uploaded_file($_FILES["attch"]["tmp_name"], $location);

  $img_attch=$location;
}else{
      $img_attch='';
}

if ($filename = $_FILES['proof_hod']['name'] != NULL){
$filename   = uniqid() . "_" . time(); // 5dab1961e93a7-1571494241
$extension  = pathinfo( $_FILES["proof_hod"]["name"], PATHINFO_EXTENSION ); // jpg
$fileProof   = $filename . "." . $extension; // 5dab1961e93a7_1571494241.jpg    
    
$locationproof = "upload/proof/".$login_id;

if(!is_dir($locationproof)){
  mkdir($locationproof, 0755);
}
$locationproof .= "/".$fileProof;
move_uploaded_file($_FILES["proof_hod"]["tmp_name"], $locationproof);

$proof_attch=$locationproof;

}else{

  $proof_attch='';
    
}

$register = $process->newOrder($projName, $company, $email, $contact, $pic, $radio1, $status, $job_option, $order_status, $desc, $radio2, $receiver_name, $address, $postcode, $phone_comp, $img_attch, $proof_attch, $fullname);
// echo "1|" . $projName . "|" . $company . "|" . $pic . "|" . $email . "|" . $contact . "|" . $radio1 . "|" . $status . "|" . $job_option . "|" . $order_status . "|" . $desc . "|" . $radio2 . "|" . $receiver_name . "|" . $address
//  . "|" . $postcode . "|" . $phone_comp . "|" . $img_attch . "|" . $proof_attch . "|" . $fullname;
if ($register) {

  // $mail = new PHPMailer(true);

  // try {
  //     //Server settings
  //     $replyTo = 'nazrul.workspace@gmail.com';  // add all admin email

  //     // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
  //     $mail->isSMTP();                                            // Send using SMTP
  //     $mail->Host       = 'smtp.gmail.com';                    // Set the SMTP server to send through
  //     $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
  //     $mail->Username   = 'naz.anip92@gmail.com';                     // SMTP username
  //     $mail->Password   = 'aklababi098';                               // SMTP password
  //     // $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
  //     $mail->SMTPSecure = 'tls';             // when go live include SSL with port 465
  //     // $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
  //     $mail->Port       = 25;

  //     //Recipients
  //     $mail->setFrom('naz.anip92@gmail.com', 'System Mailer');
  //     // $mail->addAddress($officer_email);               // Name is optional
  //     $mail->addAddress('lordnaz92@gmail.com');               // testing
  //     $mail->addReplyTo($replyTo, 'Admin Officer');

  //     // Attachments
  //     // $mail->addAttachment("./".$pdfFilename);         // Add attachments

  //     // Content
  //     $mail->isHTML(true);                                  // Set email format to HTML
  //     $mail->Subject = '[New Order] Serba Dinamik Auto-Mail';
  //     $mail->Body    = 'Dear <b>Admin/Designer</b>, new order has been created. Kindly login to the system for more details. <br><br><br>Best Regards,';
  //     // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

  //     $mail->send();

  //     echo '1|Email sent!';

  //   } catch (Exception $e) {
  //     echo "2|Email not working due to Error!. Mailer Error: {$mail->ErrorInfo}";
  //   }

    echo "1";
} else {
    echo "2";
}
?>