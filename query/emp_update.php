<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkid']) && $_GET['checkid'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkid']);

		$condition0['id'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_employee", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			$json['ref'] = $select_pre['id'];
			$json['hired'] = $select_pre['emp_datehired'];
			$json['id'] = $select_pre['emp_id'];
			$json['lname'] = $select_pre['emp_lname'];
			$json['fname'] = $select_pre['emp_fname'];
			$json['mname'] = $select_pre['emp_mname'];
			$json['sex'] = $select_pre['emp_sex'];
			$json['civil'] = $select_pre['emp_civstatus'];
			$json['bdate'] = $select_pre['emp_bdate'];
			$json['division'] = $select_pre['emp_division'];
			$json['position'] = $select_pre['emp_position'];
			$json['desig'] = $select_pre['emp_desig'];
			$json['empstatus'] = $select_pre['emp_empstatus'];
			$json['sg'] = $select_pre['emp_sg'];
			$json['address'] = $select_pre['emp_address'];
			$json['group'] = $select_pre['emp_group'];
			$json['sched'] = $select_pre['emp_sched'];
			$json['activestatus'] = $select_pre['emp_activestatus'];
			$json['passw'] = "#OneMGBXI";
			$json['msg'] = "Success";

		}
		else{

			$json['status'] = 1;
			$json['id'] = "NULL";
			$json['lname'] = "NULL";
			$json['fname'] = "NULL";
			$json['mname'] = "NULL";
			$json['sex'] = "NULL";
			$json['msg'] = "Fail";

		}

	}
	else{
			$json['status'] = 2;
			$json['id'] = "NULL";
			$json['lname'] = "NULL";
			$json['fname'] = "NULL";
			$json['mname'] = "NULL";
			$json['sex'] = "NULL";
			$json['msg'] = "Invalid Values Passed";
	}
}
else{
			$json['status'] = 3;
			$json['id'] = "NULL";
			$json['lname'] = "NULL";
			$json['fname'] = "NULL";
			$json['mname'] = "NULL";
			$json['sex'] = "NULL";
			$json['msg'] = "Invalid Method Found";
}


echo json_encode($json);

?>