<?php

include_once('conf.php');
$f_div = $_POST['f_div'];
$f_names = $_POST['f_names'];
$f_class = $_POST['f_class'];

      $sql = "SELECT * FROM tbl_account WHERE acct_division = '$f_div' ORDER BY acct_name";


$result = $conn->query($sql);
$options = '';

  if ($f_class =="RNRD" || $f_class == "RNRM" || $f_class == "Admin"){
    $options .= '<option value="">All</option>';

    while ($row = $result->fetch_assoc()) {
      $options .= '<option value="' . $row['acct_name'] . '">' . $row['acct_name'] . '</option>';
    }

  }else{

    $options .= '<option value="'.$f_names.'">'.$f_names.'</option>';
  }

echo $options;
$conn->close();
?>