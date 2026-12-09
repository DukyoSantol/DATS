<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkActID']) && $_GET['checkActID'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkActID']);

		$condition0['acct_empno'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_account", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			$json['empno'] = $select_pre['acct_empno'];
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