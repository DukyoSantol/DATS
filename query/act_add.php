<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['a_empno']) && isset($_POST['a_fname']) && isset($_POST['a_lname']) && isset($_POST['a_division']) &&
		isset($_POST['a_position']) && isset($_POST['a_desig']) && isset($_POST['a_status']) &&
		isset($_POST['a_class']) && isset($_POST['a_type']) && isset($_POST['a_un']) && isset($_POST['a_usern']) && isset($_POST['a_pw'])){	

        $empno = $user_fun->htmlvalidation($_POST['a_empno']);
		$lname = $user_fun->htmlvalidation($_POST['a_lname']);
		$fname = $user_fun->htmlvalidation($_POST['a_fname']);
		$name = "".$lname."_".$fname."";
		// $mname = $user_fun->htmlvalidation($_POST['a_mname']);
		$division = $user_fun->htmlvalidation($_POST['a_division']);
		$position = $user_fun->htmlvalidation($_POST['a_position']);
		$designation = $user_fun->htmlvalidation($_POST['a_desig']);
		$actstatus = $user_fun->htmlvalidation($_POST['a_status']);
		$type = $user_fun->htmlvalidation($_POST['a_type']);
		$class = $user_fun->htmlvalidation($_POST['a_class']);
		$un = $user_fun->htmlvalidation($_POST['a_un']);
		$usern = $user_fun->htmlvalidation($_POST['a_usern']);
		$pw = md5($user_fun->htmlvalidation($_POST['a_pw']));
		$pwf = $user_fun->htmlvalidation($_POST['a_pw']);


		// FILTER BLANK INPUT
		if((preg_match('/^[ ]*$/', $class)) || (preg_match('/^[ ]*$/', $type)) || 
			(preg_match('/^[ ]*$/', $actstatus)) || (preg_match('/^[ ]*$/', $usern)) || (preg_match('/^[ ]*$/', $pwf))){

				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";

		}
		else{

			$field_val['acct_empno'] = $empno;
			$field_val['acct_name'] = $name;
			$field_val['acct_division'] = $division;
			$field_val['acct_position'] = $position;
			$field_val['acct_desig'] = $designation;
			$field_val['acct_status'] = $actstatus;	
			$field_val['acct_class'] = $class;	
			$field_val['acct_type'] = $type;	
			$field_val['acct_un'] = $usern;	
			$field_val['acct_pw'] = $pw;	

			$insert = $user_fun->insert("tbl_account", $field_val);

			if($insert){
				$json['status'] = 101;
				$json['msg'] = "Data Successfully Inserted!";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Data Not Inserted!";
			}

		}

	}
	else{

		$json['status'] = 104;
		$json['msg'] = "Invalid Values Passed!";
	}

}
else{

	$json['status'] = 105;
	$json['msg'] = "Invalid Method Found!";
}


echo json_encode($json);

?>