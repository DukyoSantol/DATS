<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['edit_doc']) &&
        isset($_POST['edit_dater']) &&
	    isset($_POST['edit_addr']) &&
        isset($_POST['edit_subj']) &&
        isset($_POST['edit_relby']) &&
        isset($_POST['edit_oldpw']) &&
        isset($_POST['edit_oldpwb']) &&
        isset($_POST['edit_signby']) &&
        isset($_POST['edit_endto']) &&
        isset($_POST['edit_transto'])){

		$edit_doc = $user_fun->htmlvalidation($_POST['edit_doc']);
		$edit_dater = $user_fun->htmlvalidation($_POST['edit_dater']);
		$edit_addr = $user_fun->htmlvalidation($_POST['edit_addr']);
		$edit_subj = $user_fun->htmlvalidation($_POST['edit_subj']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$dateTrans =  $date_now->format('Y-m-d H:i:s');

		$edit_relby = $user_fun->htmlvalidation($_POST['edit_relby']);
		$edit_oldpw = $user_fun->htmlvalidation($_POST['edit_oldpw']);
		$edit_oldpwb = $user_fun->htmlvalidation($_POST['edit_oldpwb']);
        
		$edit_signby = $user_fun->htmlvalidation($_POST['edit_signby']);
		$edit_endto = $user_fun->htmlvalidation($_POST['edit_endto']);
		$edit_transto = $user_fun->htmlvalidation($_POST['edit_transto']);

		$update_id = $user_fun->htmlvalidation($_POST['edit_id']);

        $edit_oldpw = md5($edit_oldpw); 

		if((preg_match('/^[ ]*$/', $edit_addr)) || 
            (preg_match('/^[ ]*$/', $edit_subj)) ||
            (preg_match('/^[ ]*$/', $edit_oldpw)) ||
            (preg_match('/^[ ]*$/', $edit_signby)) ||
            (preg_match('/^[ ]*$/', $edit_endto)) ||
			(preg_match('/^[ ]*$/', $edit_transto))){
		
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";		
		}elseif($edit_oldpw != $edit_oldpwb){
                $json['status'] = 104;
                $json['msg'] = "Incorrect Password!";		
        }else{


			//UPDATE THE RELEASE DOCUMENT
			$condition['rel_id'] = $update_id;
            
			$field_val['rel_incclient'] = $edit_addr;
			$field_val['rel_incsubject'] = $edit_subj;
			$field_val['rel_relname'] = $edit_relby;
			$field_val['rel_signby'] = $edit_signby;
			$field_val['rel_todiv'] = $edit_endto;
			$field_val['rel_toname'] = $edit_transto;

			$update = $user_fun->update("tbl_release", $field_val, $condition);
			if($update){
				$json['status'] = 101;
				$json['msg'] = "Successfully Updated in Release Table!";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Data Not Recorded!";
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