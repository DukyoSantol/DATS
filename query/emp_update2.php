<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['u_nlname']) && isset($_POST['u_nfname']) && isset($_POST['u_nmname']) && 
	isset($_POST['u_nsex']) && isset($_POST['u_ncivil']) && isset($_POST['u_nbdate']) &&
	isset($_POST['u_naddress']) && isset($_POST['u_nid']) && isset($_POST['u_ndatehired']) &&
	isset($_POST['u_nempstatus']) && isset($_POST['u_ndivision']) && isset($_POST['u_nposition']) &&
	isset($_POST['u_ndesignation']) && isset($_POST['u_nsg']) && isset($_POST['u_nactstatus']) &&
	isset($_POST['u_nsched']) && isset($_POST['u_ngroup'])){

		$lname = $user_fun->htmlvalidation($_POST['u_nlname']);
		$fname = $user_fun->htmlvalidation($_POST['u_nfname']);
		$mname = $user_fun->htmlvalidation($_POST['u_nmname']);
		$sex = $user_fun->htmlvalidation($_POST['u_nsex']);
		$civil = $user_fun->htmlvalidation($_POST['u_ncivil']);
		$bdate = $user_fun->htmlvalidation($_POST['u_nbdate']);
		$address = $user_fun->htmlvalidation($_POST['u_naddress']);
		$e_id = $user_fun->htmlvalidation($_POST['u_nid']);
		$datehired = $user_fun->htmlvalidation($_POST['u_ndatehired']);
		$empstatus = $user_fun->htmlvalidation($_POST['u_nempstatus']);
		$division = $user_fun->htmlvalidation($_POST['u_ndivision']);
		$position = $user_fun->htmlvalidation($_POST['u_nposition']);
		$designation = $user_fun->htmlvalidation($_POST['u_ndesignation']);
		$sg = $user_fun->htmlvalidation($_POST['u_nsg']);
		$actstatus = $user_fun->htmlvalidation($_POST['u_nactstatus']);
		$sched = $user_fun->htmlvalidation($_POST['u_nsched']);
		$group = $user_fun->htmlvalidation($_POST['u_ngroup']);

		$update_id = $user_fun->htmlvalidation($_POST['dataval']);

		if((preg_match('/^[ ]*$/', $lname)) || (preg_match('/^[ ]*$/', $fname)) || 
			(preg_match('/^[ ]*$/', $mname)) || (preg_match('/^[ ]*$/', $sex)) || 
			(preg_match('/^[ ]*$/', $empstatus)) || (preg_match('/^[ ]*$/', $division)) ||
			(preg_match('/^[ ]*$/', $position))){
		
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";		
		}
		else{

			$condition['id'] = $update_id;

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

			$update = $user_fun->update("tbl_employee", $field_val, $condition);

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