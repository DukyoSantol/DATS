<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkid']) && $_GET['checkid'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkid']);

		$condition0['inc_id'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_incoming", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			// $json['ref'] = $select_pre['id'];
			$json['attach'] = $select_pre['inc_attach'];
			$json['att'] = $select_pre['inc_docno'];

			$json['idocno'] = $select_pre['inc_docno'];
			$json['idate'] = $select_pre['inc_date'];
			$json['isender'] = $select_pre['inc_sender'];
			$json['isubject'] = $select_pre['inc_subject'];
			$json['iaddressee'] = $select_pre['inc_addressee'];
			$json['ibyname'] = $select_pre['inc_byname'];
			$json['itodate'] = $select_pre['inc_todate'];
			$json['itodiv'] = $select_pre['inc_todiv'];
			$json['itoname'] = $select_pre['inc_toname'];
			$json['itoremarks'] = $select_pre['inc_toremarks'];
			$json['itime'] = $select_pre['inc_time'];
			$json['ihrs'] = $select_pre['inc_hrs'];
			$json['iattach'] = $select_pre['inc_attach'];
			$json['istatus'] = $select_pre['inc_status'];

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