<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if( isset($_POST['a_division']) && isset($_POST['a_position']) && isset($_POST['a_desig']) && isset($_POST['a_usern']) &&
		isset($_POST['a_status']) && isset($_POST['a_head']) && isset($_POST['a_class']) && isset($_POST['a_type'])){	

		$division = $user_fun->htmlvalidation($_POST['a_division']);
		$position = $user_fun->htmlvalidation($_POST['a_position']);
		$designation = $user_fun->htmlvalidation($_POST['a_desig']);
		$usern = $user_fun->htmlvalidation($_POST['a_usern']);
		$actstatus = $user_fun->htmlvalidation($_POST['a_status']);
		$class = $user_fun->htmlvalidation($_POST['a_class']);
		$type = $user_fun->htmlvalidation($_POST['a_type']);
		$head = $user_fun->htmlvalidation($_POST['a_head']);
		// $pw = md5($user_fun->htmlvalidation($_POST['a_pw']));

		$update_id = $user_fun->htmlvalidation($_POST['dataval']);

		if((preg_match('/^[ ]*$/', $usern)) || (preg_match('/^[ ]*$/', $class)) || (preg_match('/^[ ]*$/', $type)) || 
			(preg_match('/^[ ]*$/', $actstatus))){
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";	
		}
		else{

			$condition['acct_id'] = $update_id;
			$field_val['acct_un'] = $usern;
			$field_val['acct_division'] = $division;
			$field_val['acct_position'] = $position;
			$field_val['acct_desig'] = $designation;
			$field_val['acct_status'] = $actstatus;	
			$field_val['acct_class'] = $class;	
			$field_val['acct_type'] = $type;	
			$field_val['acct_head'] = $head;	
			// $field_val['acct_pw'] = $pw;	

			$update = $user_fun->update("tbl_account", $field_val, $condition);

			if($update){
				$json['status'] = 101;
				$json['msg'] = "Data Successfully Updated";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Data Not Updated";
			}	

		}

	}
	else{

		$json['status'] = 108;
		$json['msg'] = "Invalid Values Passed";

	}

}
else{

	$json['status'] = 109;
	$json['msg'] = "Invalid Method Found";

}


echo json_encode($json);

?>