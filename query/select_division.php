<?php

include_once('conf.php');
$e_endtodiv = $_POST['e_endtodiv'];
$e_endtoclass = $_POST['e_endtoclass'];
$stat_block = "Blocked";
$oic = "OIC";

if($e_endtoclass !=""){

          if($e_endtodiv =="ORD"){
              $sql = "SELECT * FROM tbl_account WHERE acct_division = '$e_endtodiv' && acct_head = '$e_endtoclass' && acct_status != '$stat_block' ||  acct_desig = '$oic' && acct_status != '$stat_block' ORDER BY acct_name";
            }else{
              $sql = "SELECT * FROM tbl_account WHERE acct_division = '$e_endtodiv' && acct_head = '$e_endtoclass' && acct_status != '$stat_block' ORDER BY acct_name";
            }

    }else{
      $sql = "SELECT * FROM tbl_account WHERE acct_division = '$e_endtodiv' && acct_status != '$stat_block' ORDER BY acct_name";
    }


$result = $conn->query($sql);
$options = '';

$options .= '<option value="">Select</option>';

while ($row = $result->fetch_assoc()) {
  $options .= '<option value="' . $row['acct_name'] . '">' . $row['acct_name'] . '</option>';
  
}

echo $options;
$conn->close();
?>