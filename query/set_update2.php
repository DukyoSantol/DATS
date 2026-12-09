<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if( isset($_POST['lim_cancel']) && isset($_POST['lim_upload']) && isset($_POST['lim_edit'])){	

		$cancel = $user_fun->htmlvalidation($_POST['lim_cancel']);
		$upload = $user_fun->htmlvalidation($_POST['lim_upload']);
		$edit = $user_fun->htmlvalidation($_POST['lim_edit']);

		$update_id = $user_fun->htmlvalidation($_POST['lim_val']);

		if((preg_match('/^[ ]*$/', $cancel)) || (preg_match('/^[ ]*$/', $upload)) || (preg_match('/^[ ]*$/', $edit))){
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";	
		}
		else{

			$condition['id'] = $update_id;
			$field_val['set_cancel'] = $cancel;
			$field_val['set_upload'] = $upload;
			$field_val['set_edit'] = $edit;

			$update = $user_fun->update("tbl_settings", $field_val, $condition);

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