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
  $sql = "CREATE TABLE tbl_employee (
  id INT(4)  zerofill AUTO_INCREMENT PRIMARY KEY,
  emp_ref INT(4) zerofill,
  emp_datehired DATE NOT NULL,
  emp_id VARCHAR(50),
  emp_photo VARCHAR(50),
  emp_fname VARCHAR(50),
  emp_mname VARCHAR(50),
  emp_lname VARCHAR(50),
  emp_sex VARCHAR(50),
  emp_civstatus VARCHAR(20),
  emp_bdate DATE NOT NULL,
  emp_division VARCHAR(50),
  emp_position VARCHAR(50),
  emp_desig VARCHAR(50),
  emp_empstatus VARCHAR(50),
  emp_sg VARCHAR(50),
  emp_address VARCHAR(50),
  emp_group VARCHAR(50),
  emp_sched VARCHAR(50),
  emp_activestatus VARCHAR(50),
  emp_activedate DATE NOT NULL
  )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_Employee created successfully";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>