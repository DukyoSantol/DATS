<?php

@include 'query/conf.php';

session_start();

if(isset($_SESSION['admin_name'])){
   if($_SESSION['admin_type'] == 'Admin') {
      header('location:dash_main.php');
   } else if($_SESSION['admin_type'] == 'User') {
      header('location:inc_user.php');
   }
   exit();
}

if(isset($_POST['submit'])){
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = md5($_POST['password']);

   $select = " SELECT * FROM tbl_account WHERE acct_un = '$email' && acct_pw = '$pass'  ";

   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){

      $row = mysqli_fetch_array($result);

      if($row['acct_status'] == 'Inactive'){
         $error[] = 'User Account is Deactivated!!';

      }elseif($row['acct_status'] == 'Blocked'){
         $error[] = 'User Account is Blocked!!';

      }elseif($row['acct_type'] == 'Admin' || $row['acct_type'] == 'User'){

         $_SESSION['admin_name'] = $row['acct_name'];
         $_SESSION['admin_division'] = $row['acct_division'];
         $_SESSION['admin_position'] = $row['acct_position'];
         $_SESSION['admin_id'] = $row['acct_id'];
         $_SESSION['admin_pw'] = $row['acct_pw'];
         $_SESSION['admin_type'] = $row['acct_type'];
         $_SESSION['admin_class'] = $row['acct_class'];
      
         if($row['acct_type'] == 'Admin') {
            header('location:dash_main.php');

         } else if($row['acct_type'] == 'User') {
            header('location:inc_user.php');
         }
      
      } else {
         $error[] = 'Invalid account type!';
      }
      
   }else{
      $error[] = 'Incorrect Username or Password!!';
   }

};
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MGBXI-DATS</title>

	<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <link rel="stylesheet" href="css/login.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
	   <a href="https://Region11.mgb.gov.ph"><img src="image/mgbxi_logo.png" style="height: 250px; "  alt="..."></a><br>
      <h5  title="Mines and Geosciences Bureau ">Regional Office No. 11</h5>
      <h3 class="text-secondary" title="Document Information Access and Management Over the Networked Database">DIAMOND</h3>
      <hr>
      
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="text" name="email" required placeholder="Username">
      <input type="password" name="password" required placeholder="Password">
      <input type="submit" name="submit" value="login now" class="form-btn">
   </form>

</div>

</body>
</html>