<?php

include_once('config.php');
include_once('function.php');

$user_fun = new Userfunction();

$doc = $doc_no_with_date = getlastID();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['i_doc']) && 
		isset($_POST['i_recby']) &&  
		isset($_POST['i_sender']) && 
		isset($_POST['i_addr']) && 
		isset($_POST['i_subj']) && 
		isset($_POST['i_endto']) && 
		isset($_POST['i_heads']) && 
		isset($_POST['i_remarks'])){	

        $doctemp = $user_fun->htmlvalidation($_POST['i_doc']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$dateRec =  $date_now->format('Y-m-d H:i:s');

		$recby = $user_fun->htmlvalidation($_POST['i_recby']);
		$sender = $user_fun->htmlvalidation($_POST['i_sender']);
		$addr = $user_fun->htmlvalidation($_POST['i_addr']);
		$subj = $user_fun->htmlvalidation($_POST['i_subj']);

		$dateEnd =  $date_now->format('Y-m-d H:i:s');

		$endto = $user_fun->htmlvalidation($_POST['i_endto']);
		$heads = $user_fun->htmlvalidation($_POST['i_heads']);
		$remarks = $user_fun->htmlvalidation($_POST['i_remarks']);

		



		// FILTER BLANK INPUT
		if((preg_match('/^[ ]*$/', $sender)) || (preg_match('/^[ ]*$/', $subj)) || (preg_match('/^[ ]*$/', $heads)) || (preg_match('/^[ ]*$/', $remarks)) ){

				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";

		}
		else{

			if (checkIncDocNo($doc)) {
				
				$json['status'] = 401;
				$json['msg'] = "Duplicated Submission".$doc."";
			} else {

				$field_val['inc_docno'] = $doc;
				$field_val['inc_date'] = $dateRec;
				$field_val['inc_byname'] = $recby;
				$field_val['inc_sender'] = $sender;
				$field_val['inc_addressee'] = $addr;
				$field_val['inc_subject'] = $subj;
				$field_val['inc_todate'] = $dateEnd;	
				$field_val['inc_todiv'] = $endto;		
				$field_val['inc_tohead'] = $heads;	
				$field_val['inc_transdiv'] = $endto;			
				$field_val['inc_toname'] = $heads;	
				$field_val['inc_tocomments'] = $remarks;		
				$field_val['inc_time'] = $dateEnd;	
				$field_val['inc_hrs'] = "0D0H0M";	
				$field_val['inc_status'] = "Processing";	

				$insert = $user_fun->insert("tbl_incoming", $field_val);
				if($insert){
					$json['status'] = 101;
					$json['msg'] = "Incoming Successfully Recorded!";
				}
				else{
					$json['status'] = 102;
					$json['msg'] = "Data Not Recorded!";
				}

				$field_valb['trans_docno'] = $doc;
				$field_valb['trans_date'] = $dateRec;
				$field_valb['trans_byname'] = $recby;
				$field_valb['trans_sender'] = $sender;
				$field_valb['trans_addressee'] = $addr;
				$field_valb['trans_subject'] = $subj;
				$field_valb['trans_todate'] = $dateEnd;	
				$field_valb['trans_todiv'] = $endto;	
				$field_valb['trans_toname'] = $heads;					
				$field_valb['trans_time'] = "0D0H0M";	
				$field_valb['trans_hrs'] = "0D0H0M";	
				$field_valb['trans_toremarks'] = $remarks;	
				$field_valb['trans_status'] = "Processing";	

				$insertb = $user_fun->insert("tbl_transact", $field_valb);

				if($insertb){
					$json['status'] = 101;
					$json['msg'] = "Transact Successfully Recorded!";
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