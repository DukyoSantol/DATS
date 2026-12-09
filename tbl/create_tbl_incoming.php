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
  $sql = "CREATE TABLE tbl_incoming (
  inc_id INT(6)AUTO_INCREMENT PRIMARY KEY,
  inc_docno VARCHAR(15) NOT NULL,
  inc_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  inc_sender VARCHAR(100) NOT NULL,
  inc_subject VARCHAR(200) NOT NULL,
  inc_addressee VARCHAR(100) NOT NULL,
  inc_byname VARCHAR(50) NOT NULL,
  inc_todate DATETIME NOT NULL,
  inc_todiv VARCHAR(50) NOT NULL,
  inc_toremarks VARCHAR(200) NOT NULL,
  inc_transdiv VARCHAR(50) NOT NULL,
  inc_toname VARCHAR(50) NOT NULL,
  inc_tocomments VARCHAR(200) NOT NULL,
  inc_time VARCHAR(50) NOT NULL,
  inc_hrs VARCHAR(50) NOT NULL,
  inc_attach VARCHAR(50) NOT NULL,
  inc_status VARCHAR(50) NOT NULL,
  inc_relno VARCHAR(50) NOT NULL
  )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_Incoming created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>