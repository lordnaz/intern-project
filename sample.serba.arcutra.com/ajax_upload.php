<?php
require_once("_process.php");
include_once('phpexcel2/Classes/PHPExcel.php');

require __DIR__.'/vendor/autoload.php';

use Spipu\Html2Pdf\Html2Pdf;

$html2pdf = new Html2Pdf();

if(isset($_POST['submit'])){

   $company_id=$_POST["company"];
   $officer_id=$_POST["officer"];

   $company=$process->getCompanyNameByID($company_id);
   $officer=$process->getOfficerNameByID($officer_id);

   $company=$company['name'];
   $branchIdExist = $officer['client_brc_id'];
   $officer_name=$officer['fullname'];
   $officer_email=$officer['email'];

   if ($branchIdExist!=0) {
      $company_address = $process->getBranchCompanyAddress($branchIdExist);
      $cmp_address = $company_address['address'];

      $company_state = $process->getCompanyNameByID($company_id);
      $stateId = $company_state['state_id'];
      $company_state = $process->getCompanyStateByID($stateId);
      $cmp_state = $company_state['name'];

      $fullAddress = $cmp_address.", ".$cmp_state;
   }
   else{
      $company_address = $process->getCompanyNameByID($company_id);
      $cmp_address = $company_address['address'];

      $stateId = $company_address['state_id'];
      $company_state = $process->getCompanyStateByID($stateId);
      $cmp_state = $company_state['name'];

      $fullAddress = $cmp_address.", ".$cmp_state;

   }

   // type
   // 0 - local move 
   // 1 - intl move (LCL)
   // 2 - intl move (FCL)
   $type=$_POST["type"];

   $filename = $_FILES['excel']['name'];
   $file_tmp=$_FILES['excel']['tmp_name'];
   $filename = str_replace(' ', '', $filename);

   $tmp = explode('.', $filename);
   $file_extension = end($tmp);

   $extensions= array("xlsx");

   if(in_array($file_extension,$extensions)=== false){
      $errors[]="extension not allowed, please upload only .xlsx file";
   }


   if(empty($errors)==true){

      //generate random alphanumeric
      $now_dt = date("YmdHis");
      $length = 4;
      $used_symbols = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
       
      $identifier = substr(str_shuffle($used_symbols), 0, $length);

      $identifier = strtoupper($identifier);

      $run_no = $process->getQuotationLastID();

      $run_no = $run_no["id"] + 1;

      // $default = 00000000;
      // $run_no = substr($default + $run_no["id"],0,8);
      $run_no = substr(sprintf('%08d', $run_no),0,8); 

      $identifier = $identifier.$run_no;

      $login_id = $_SESSION["loginID"];
      $path = 'doc/'.$login_id.'/'.$identifier;

      if (!file_exists($path)) {
          mkdir($path, 0777, true);
      }

      $uploaded = move_uploaded_file($file_tmp,$path."/".$filename);

      $url = $baseURL;

      $after_path = $path."/".$filename;

      if ($uploaded) {

         //calling function to read excel
         $data = readExcel($after_path, $type, $url, $company, $officer_name);

         $pdfFilename = '/'.$path.'/Q_'.$identifier.'_'.$now_dt.'.pdf';

         $addressData = array(
            'company_address' => $fullAddress,
            'RefNo' => $identifier,
            'CostingType' => $type
         );

         $data = $data + $addressData;

         // print_r($data);
         $grand_total = $data['grandTotal'];

         // start pdf logic
         $url = $url.'/template.php';
         
         $options = array(
             'http' => array(
                 'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                 'method'  => 'POST',
                 'content' => json_encode($data)
             )
         );

         $context  = stream_context_create($options);

         $pageData = file_get_contents($url, false, $context);

         $html2pdf = new HTML2PDF('P','A4','en');
         $html2pdf->WriteHTML($pageData); // in $content you put your content to have in pdf
         $html2pdf->Output(__DIR__ .$pdfFilename, 'F');

         // insert into quotation record
         $quotation=$process->InsertQuoteRecord($identifier,$pdfFilename, $company_id, $officer_id, $type, $grand_total);

         echo '1|PDF has been generated!';

      }
      else{
         echo "3|PDF generate unsuccessful";
      }
      
   }else{
      echo "4|Only .xlsx format allowed! Extension not allowed!";
   }

}

function readExcel($after_path, $type, $url, $company, $officer_name){

      $inputFileName = $after_path;

      try{
          $inputFileType  =   PHPExcel_IOFactory::identify($inputFileName);
          $objReader      =   PHPExcel_IOFactory::createReader($inputFileType);
          $objPHPExcel    =   $objReader->load($inputFileName);
      }catch(Exception $e){
          die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
      }


      switch ($type) {
         case 0:
            $objPHPExcel->setActiveSheetIndex($type);
            $sheet = $objPHPExcel->getActiveSheet();

            $grandTotal = $objPHPExcel->getActiveSheet()->getCell('H50')->getCalculatedValue();

            $grandTotal = round($grandTotal, 2);

            // Packing Item Section
            $packingItem = array();
            
            for ($row = 13; $row <= 21; $row++){ 
               // B13:B21 && A13:A21 

               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('B'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('A'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc;

                  array_push($packingItem,$item);
               }

            }

            // Transportation Section
            $transportItem = array();

            for ($row = 26; $row <= 30; $row++){ 
               // A26:A30 && C26:C30 && D26:D30
               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('C'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('A'.$row)->getValue();
                  $duration = $objPHPExcel->getActiveSheet()->getCell('D'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc." for ".$duration." days";

                  array_push($transportItem,$item);
               }

            }

            // Manpower Section
            $manpowerItem = array();

            for ($row = 35; $row <= 38; $row++){ 
               // A35:A38 && C35:C38 && D35:D38
               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('C'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('A'.$row)->getValue();
                  $duration = $objPHPExcel->getActiveSheet()->getCell('D'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc." for ".$duration." days";

                  array_push($manpowerItem,$item);
               }

            }

            $data = array(
               'company' => $company,
               'officer' => $officer_name,
               'packing' => $packingItem, 
               'transport' => $transportItem,
               'manpower' => $manpowerItem,
               'grandTotal' => $grandTotal
            );

            return $data;

            break;

         case 1:
            $objPHPExcel->setActiveSheetIndex($type);
            $sheet = $objPHPExcel->getActiveSheet();

            $grandTotal = $objPHPExcel->getActiveSheet()->getCell('G41')->getCalculatedValue();

            $grandTotal = round($grandTotal, 2);

            // Household Item Section
            $householdItem = array();
            
            for ($row = 13; $row <= 24; $row++){ 
               // D13:B24 && B13:B24 

               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('D'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('B'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc;

                  array_push($householdItem,$item);
               }

            }

            // Vessel Section
            $vesselItem = array();

            for ($row = 29; $row <= 37; $row++){ 
               // D29:B37 && B29:B37 

               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('D'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('B'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc;

                  array_push($vesselItem,$item);
               }

            }

            $data = array(
               'company' => $company,
               'officer' => $officer_name,
               'household' => $householdItem, 
               'vessel' => $vesselItem,
               'grandTotal' => $grandTotal
            );

            return $data;

            break;

         case 2:
            $objPHPExcel->setActiveSheetIndex($type);
            $sheet = $objPHPExcel->getActiveSheet();

            // 20'ft container price
            $grandTotal = $objPHPExcel->getActiveSheet()->getCell('G41')->getCalculatedValue();
            $grandTotal = round($grandTotal, 2);

            // 40'ft container price
            $grandTotal2 = $objPHPExcel->getActiveSheet()->getCell('I41')->getCalculatedValue();
            $grandTotal2 = round($grandTotal2, 2);

            // Vessel Section
            $vesselItem = array();

            for ($row = 13; $row <= 21; $row++){ 
               // D13:D21 && B13:B21 

               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('D'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('B'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc;

                  array_push($vesselItem,$item);
               }

            }

            // Household Item Section
            $householdItem = array();
            
            for ($row = 27; $row <= 37; $row++){ 
               // D27:B37 && B27:B37 

               // get cell value and push into array
               $quantity = $objPHPExcel->getActiveSheet()->getCell('D'.$row)->getValue();

               if ($quantity != 0) {

                  $itemDesc = $objPHPExcel->getActiveSheet()->getCell('B'.$row)->getValue();

                  $item = $quantity." x 1 ".$itemDesc;

                  array_push($householdItem,$item);
               }

            }

            $data = array(
               'company' => $company,
               'officer' => $officer_name,
               'household' => $householdItem, 
               'vessel' => $vesselItem,
               'grandTotal' => $grandTotal,
               'grandTotal2' => $grandTotal2
            );

            return $data;

            break;
         
         default:
            $value = 'wrong type info!';

            return $value;

            break;
      }
   }


?>