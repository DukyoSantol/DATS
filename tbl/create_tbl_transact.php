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
  $sql = "CREATE TABLE tbl_transact (
  trans_id INT(7)AUTO_INCREMENT PRIMARY KEY,
  trans_docno VARCHAR(15) NOT NULL,
  trans_date VARCHAR(50) NOT NULL,
  trans_sender VARCHAR(100) NOT NULL,
  trans_subject VARCHAR(200) NOT NULL,
  trans_addressee VARCHAR(100) NOT NULL,
  trans_byname VARCHAR(50) NOT NULL,
  trans_todate VARCHAR(50) NOT NULL,
  trans_todiv VARCHAR(50) NOT NULL,
  trans_toname VARCHAR(50) NOT NULL,
  trans_toremarks VARCHAR(200) NOT NULL,
  trans_attach VARCHAR(50) NOT NULL,
  trans_time VARCHAR(50) NOT NULL,
  trans_hrs VARCHAR(50) NOT NULL,
  trans_status VARCHAR(50) NOT NULL
  )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_Transact created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>