<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkid']) && $_GET['checkid'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkid']);

		$condition0['rel_id'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_release", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			$json['reldocno'] = $select_pre['rel_docno'];
			$json['incdocno'] = $select_pre['rel_incdocno'];
			$json['incdate'] = $select_pre['rel_incdate'];
			$json['incref'] = ''.$select_pre['rel_incdocno'].'  /  '.$select_pre['rel_incdate'];
			$json['incclient'] = $select_pre['rel_incclient'];
			$json['incsubject'] = $select_pre['rel_incsubject'];
			$json['relname'] = $select_pre['rel_relname'];
			$json['reldate'] = $select_pre['rel_reldate'];
			$json['todiv'] = $select_pre['rel_todiv'];
			$json['toname'] = $select_pre['rel_toname'];
			$json['signby'] = $select_pre['rel_signby'];
			$json['attach'] = $select_pre['rel_attach'];
			$json['relstatus'] = $select_pre['rel_status'];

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