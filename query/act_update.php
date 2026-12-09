<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkid']) && $_GET['checkid'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkid']);

		$condition0['acct_id'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_account", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			$json['empno'] = $select_pre['acct_empno'];
			$json['name'] = $select_pre['acct_name'];
			$json['division'] = $select_pre['acct_division'];
			$json['position'] = $select_pre['acct_position'];
			$json['desig'] = $select_pre['acct_desig'];
			$json['class'] = $select_pre['acct_class'];
			$json['type'] = $select_pre['acct_type'];
			$json['un'] = $select_pre['acct_empno'];
			$json['usern'] = $select_pre['acct_un'];
			// $json['pw'] = "#OneMGBXI";
			// $json['pw'] = md5($select_pre['acct_pw']);
			$json['activestatus'] = $select_pre['acct_status'];
			$json['head'] = $select_pre['acct_head'];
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