<?php

include_once('conf.php');
$rel_sign = "Heads";
$stat_block = "Blocked";

$sql = "SELECT * FROM tbl_account WHERE acct_head = '$rel_sign' && acct_status != '$stat_block' ORDER BY acct_name";

$result = $conn->query($sql);
$options = '';

$options .= '<option value="">Select</option>';

while ($row = $result->fetch_assoc()) {
  $options .= '<option value="' . $row['acct_name'] . '">' . $row['acct_name'] . '</option>';
  
}

echo $options;
$conn->close();
?>