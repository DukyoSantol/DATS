<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['n_lname']) && isset($_POST['n_fname']) && isset($_POST['n_mname']) && 
		isset($_POST['n_sex']) && isset($_POST['n_civil']) && isset($_POST['n_bdate']) &&
		isset($_POST['n_address']) && isset($_POST['n_id']) && isset($_POST['n_datehired']) &&
		isset($_POST['n_empstatus']) && isset($_POST['n_division']) && isset($_POST['n_position']) &&
		isset($_POST['n_designation']) && isset($_POST['n_sg']) && isset($_POST['n_actstatus']) &&
		isset($_POST['n_sched']) && isset($_POST['n_group'])){	

		$lname = $user_fun->htmlvalidation($_POST['n_lname']);
		$fname = $user_fun->htmlvalidation($_POST['n_fname']);
		$mname = $user_fun->htmlvalidation($_POST['n_mname']);
		$sex = $user_fun->htmlvalidation($_POST['n_sex']);
		$civil = $user_fun->htmlvalidation($_POST['n_civil']);
		$bdate = $user_fun->htmlvalidation($_POST['n_bdate']);
		$address = $user_fun->htmlvalidation($_POST['n_address']);
		$e_id = $user_fun->htmlvalidation($_POST['n_id']);
		$datehired = $user_fun->htmlvalidation($_POST['n_datehired']);
		$empstatus = $user_fun->htmlvalidation($_POST['n_empstatus']);
		$division = $user_fun->htmlvalidation($_POST['n_division']);
		$position = $user_fun->htmlvalidation($_POST['n_position']);
		$designation = $user_fun->htmlvalidation($_POST['n_designation']);
		$sg = $user_fun->htmlvalidation($_POST['n_sg']);
		$actstatus = $user_fun->htmlvalidation($_POST['n_actstatus']);
		$sched = $user_fun->htmlvalidation($_POST['n_sched']);
		$group = $user_fun->htmlvalidation($_POST['n_group']);


		// FILTER BLANK INPUT
		if((preg_match('/^[ ]*$/', $lname)) || (preg_match('/^[ ]*$/', $fname)) || 
			(preg_match('/^[ ]*$/', $mname)) || (preg_match('/^[ ]*$/', $sex)) || 
			(preg_match('/^[ ]*$/', $empstatus)) || (preg_match('/^[ ]*$/', $division)) ||
			(preg_match('/^[ ]*$/', $position))){
			// if($lname=="" || $fname=="" || $mname=="" || $sex=="" || 
			// $empstatus=="" || $division=="" || $designation=""){	

				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";

		}
		else{

			$field_val['emp_lname'] = $lname;
			$field_val['emp_fname'] = $fname;
			$field_val['emp_mname'] = $mname;
			$field_val['emp_sex'] = $sex;
			$field_val['emp_civstatus'] = $civil;
			$field_val['emp_bdate'] = $bdate;
			$field_val['emp_address'] = $address;
			$field_val['emp_id'] = $e_id;
			$field_val['emp_datehired'] = $datehired;
			$field_val['emp_empstatus'] = $empstatus;
			$field_val['emp_division'] = $division;
			$field_val['emp_position'] = $position;
			$field_val['emp_desig'] = $designation;
			$field_val['emp_sg'] = $sg;	
			$field_val['emp_activestatus'] = $actstatus;	
			$field_val['emp_sched'] = $sched;	
			$field_val['emp_group'] = $group;	

			$insert = $user_fun->insert("tbl_employee", $field_val);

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