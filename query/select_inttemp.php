<?php

include_once('conf.php');
$ser_div = "";

// $conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT * FROM tbl_intservices ORDER BY ser_desc";

$result = $conn->query($sql);
$options = '';

$options .= '<option value="">Select Template</option>';

while ($row = $result->fetch_assoc()) {
  $options .= '<option value="' . $row['ser_desc'] . '">' . $row['ser_desc'] . '</option>';
  
}

echo $options;
$conn->close();
?>