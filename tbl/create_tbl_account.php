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
  $sql = "CREATE TABLE tbl_account(
  acct_id INT(4)AUTO_INCREMENT PRIMARY KEY,
  acct_empno INT(4) zerofill,
  acct_name VARCHAR(50),
  acct_division VARCHAR(50),
  acct_position VARCHAR(50),
  acct_desig VARCHAR(50),
  acct_class VARCHAR(50),
  acct_type VARCHAR(50),
  acct_pw VARCHAR(50),
  acct_status VARCHAR(50)
  )";

  // use exec() because no results are returned
  $conn->exec($sql);
  echo "Table Table_Account created successfully ";

  $un = "1111";
  $name = "ICT_Admin";
  $type = "Admin";
  $pw = md5("ict11");
  $status = "Active";

  $insert = "INSERT INTO tbl_account(acct_empno, acct_name, acct_type, acct_pw, acct_status ) VALUES('$un','$name','$type','$pw','$status')";
  $conn->exec($insert); 
  echo "Account ICT Inserted successfully";  

} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>