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
  $sql = "CREATE TABLE tbl_internal (
  int_id INT(6)AUTO_INCREMENT PRIMARY KEY,
  int_docno VARCHAR(15) NOT NULL,
  int_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  int_creatediv varchar(15) NOT NULL,
  int_createby varchar(80) NOT NULL,
  int_subject VARCHAR(200) NOT NULL,
  int_addressee VARCHAR(100) NOT NULL,
  int_byname VARCHAR(50) NOT NULL,
  int_transdiv VARCHAR(50) NOT NULL,
  int_toname VARCHAR(50) NOT NULL,
  int_tocomments VARCHAR(200) NOT NULL,
  int_time VARCHAR(50) NOT NULL,
  int_hrs VARCHAR(50) NOT NULL,
  int_attach VARCHAR(50) NOT NULL,
  int_status VARCHAR(50) NOT NULL
    )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_Internal created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>