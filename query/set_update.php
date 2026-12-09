<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkid']) && $_GET['checkid'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkid']);

		$condition0['id'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_settings", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			$json['edit'] = $select_pre['set_edit'];
			$json['cancel'] = $select_pre['set_cancel'];
			$json['upload'] = $select_pre['set_upload'];
			$json['remarks'] = $select_pre['set_remarks'];
			$json['msg'] = "Success";

		}
		else{

			$json['status'] = 1;
			$json['msg'] = "Fail";

		}

	}
	else{
			$json['status'] = 2;
			$json['msg'] = "Invalid Values Passed";
	}
}
else{
			$json['status'] = 3;
			$json['msg'] = "Invalid Method Found";
}


echo json_encode($json);

?>