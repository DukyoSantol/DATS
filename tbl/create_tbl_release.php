<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mgb_dats";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // sql to create table
  $sql = "CREATE TABLE tbl_release (
  rel_id INT(6)AUTO_INCREMENT PRIMARY KEY,
  rel_docno VARCHAR(15) NOT NULL,
  rel_incdocno VARCHAR(15) NOT NULL,
  rel_incdate VARCHAR(50) NOT NULL,
  rel_incclient VARCHAR(100) NOT NULL,
  rel_incsubject VARCHAR(200) NOT NULL,
  rel_relname VARCHAR(50) NOT NULL,
  rel_reldate VARCHAR(50) NOT NULL,
  rel_signby VARCHAR(50) NOT NULL,
  rel_attach VARCHAR(50) NOT NULL
  )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_Release created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>