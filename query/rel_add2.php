<?php

include_once('config.php');
include_once('function.php');

$user_fun = new Userfunction();

$r_reldoc = $doc_no_with_date = getReleaselastID();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

if(isset($_POST['r_reldoc']) && 
		isset($_POST['r_addr']) &&  
		isset($_POST['r_subj']) && 
		isset($_POST['r_relby']) && 
		isset($_POST['r_signby']) && 
		isset($_POST['r_endto']) && 
		isset($_POST['r_transto'])){	
            
		$r_reldoc = $user_fun->htmlvalidation($_POST['r_reldoc']);
        
        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$r_reldate =  $date_now->format('Y-m-d H:i:s');

        $r_addr = $user_fun->htmlvalidation($_POST['r_addr']);
        $r_subj = $user_fun->htmlvalidation($_POST['r_subj']);
		$r_transto = $user_fun->htmlvalidation($_POST['r_transto']);
		$r_signby = $user_fun->htmlvalidation($_POST['r_signby']);
		$r_relby = $user_fun->htmlvalidation($_POST['r_relby']);
		$r_endto = $user_fun->htmlvalidation($_POST['r_endto']);

		// FILTER BLANK INPUT
		if((preg_match('/^[ ]*$/', $r_addr)) || 
           (preg_match('/^[ ]*$/', $r_subj)) ||
           (preg_match('/^[ ]*$/', $r_signby)) ||
           (preg_match('/^[ ]*$/', $r_transto))){

				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";
		}
		else{

				if (checkRelDocNo($r_reldoc)) {
							
					$json['status'] = 401;
					$json['msg'] = "Duplicated Submission".$r_reldoc."";
				} else {

					//ADD RELEASE INCOMING DOCUMENT
					$field_val['rel_docno'] = $r_reldoc;	
					$field_val['rel_reldate'] = $r_reldate;
					$field_val['rel_incclient'] = $r_addr;
					$field_val['rel_incsubject'] = $r_subj;
					$field_val['rel_relname'] = $r_relby;		
					$field_val['rel_todiv'] = $r_endto;		
					$field_val['rel_toname'] = $r_transto;		
					$field_val['rel_signby'] = $r_signby;
					$field_val['rel_status'] = "Released";		

					$insert = $user_fun->insert("tbl_release", $field_val);
					if($insert){
						$json['status'] = 101;
						$json['msg'] = "Successfully Inserted in Release Table!";
					}
					else{
						$json['status'] = 102;
						$json['msg'] = "Data Not Recorded!";
					}
				}	
		}

	}
	else{

		$json['status'] = 104;
		$json['msg'] = "Invalid Values Passed!";
	}
	
}
else{

	$json['status'] = 105;
	$json['msg'] = "Invalid Method Found!";
}


echo json_encode($json);

?>