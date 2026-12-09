<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'GET'){
	if(isset($_GET['checkid']) && $_GET['checkid'] > 0){

		$update_ch_id = $user_fun->htmlvalidation($_GET['checkid']);

		$condition0['int_id'] = $update_ch_id;
		$select_pre = $user_fun->select_assoc("tbl_internal", $condition0);

		if($select_pre){
			
			$json['status'] = 0;
			// $json['ref'] = $select_pre['id'];
			$json['attach'] = $select_pre['int_attach'];
			$json['att'] = $select_pre['int_docno'];

			$json['idocno'] = $select_pre['int_docno'];
			$json['idate'] = $select_pre['int_date'];
			$json['icreatediv'] = $select_pre['int_creatediv'];
			$json['icreateby'] = $select_pre['int_createby'];
			$json['isubject'] = $select_pre['int_subject'];
			$json['iaddressee'] = $select_pre['int_addressee'];
			$json['ibyname'] = $select_pre['int_byname'];
			$json['itime'] = $select_pre['int_time'];
			$json['ihrs'] = $select_pre['int_hrs'];
			$json['iattach'] = $select_pre['int_attach'];
			$json['istatus'] = $select_pre['int_status'];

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