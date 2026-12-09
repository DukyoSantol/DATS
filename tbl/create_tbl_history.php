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
  $sql = "CREATE TABLE tbl_history (
  hist_id INT(7)AUTO_INCREMENT PRIMARY KEY,
  hist_docno VARCHAR(15) NOT NULL,
  hist_date VARCHAR(50) NOT NULL,
  hist_creatediv varchar(15) NOT NULL,
  hist_createby varchar(80) NOT NULL,
  hist_subject VARCHAR(200) NOT NULL,
  hist_addressee VARCHAR(100) NOT NULL,
  hist_byname VARCHAR(50) NOT NULL,
  hist_todate VARCHAR(50) NOT NULL,
  hist_todiv VARCHAR(50) NOT NULL,
  hist_toname VARCHAR(50) NOT NULL,
  hist_toremarks VARCHAR(200) NOT NULL,
  hist_attach VARCHAR(50) NOT NULL,
  hist_time VARCHAR(50) NOT NULL,
  hist_hrs VARCHAR(50) NOT NULL,
  hist_status VARCHAR(50) NOT NULL
  )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_History created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>