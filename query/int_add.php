<?php

include_once('config.php');
include_once('function.php');

$user_fun = new Userfunction();

$doc = $doc_no_with_date = getInternallastID();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['i_doc']) && 
		isset($_POST['i_recby']) &&
		isset($_POST['i_recdiv']) &&
		isset($_POST['i_addr']) && 
		isset($_POST['i_subj']) && 
		isset($_POST['i_endto']) && 
		isset($_POST['i_divper']) && 
		isset($_POST['i_remarks'])){	

        $doctemp = $user_fun->htmlvalidation($_POST['i_doc']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$dateRec =  $date_now->format('Y-m-d H:i:s');

		$recby = $user_fun->htmlvalidation($_POST['i_recby']);
		$recdiv = $user_fun->htmlvalidation($_POST['i_recdiv']);
		$addr = $user_fun->htmlvalidation($_POST['i_addr']);
		$subj = $user_fun->htmlvalidation($_POST['i_subj']);

		$dateEnd =  $date_now->format('Y-m-d H:i:s');

		$endto = $user_fun->htmlvalidation($_POST['i_endto']);
		$divper = $user_fun->htmlvalidation($_POST['i_divper']);
		$remarks = $user_fun->htmlvalidation($_POST['i_remarks']);

		



		// FILTER BLANK INPUT
		if((preg_match('/^[ ]*$/', $subj)) || (preg_match('/^[ ]*$/', $divper)) || (preg_match('/^[ ]*$/', $remarks)) ){

				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";

		}
		else{

			if (checkIntDocNo($doc)) {
				
				$json['status'] = 401;
				$json['msg'] = "Duplicated Submission".$doc."";
			} else {

				$field_val['int_docno'] = $doc;
				$field_val['int_date'] = $dateRec;
				$field_val['int_creatediv'] = $recdiv;
				$field_val['int_createby'] = $recby;
				$field_val['int_byname'] = $recby;
				$field_val['int_addressee'] = $addr;
				$field_val['int_subject'] = $subj;
				$field_val['int_transdiv'] = $endto;			
				$field_val['int_toname'] = $divper;	
				$field_val['int_tocomments'] = $remarks;		
				$field_val['int_time'] = $dateEnd;	
				$field_val['int_hrs'] = "0D0H0M";	
				$field_val['int_status'] = "Processing";	

				$insert = $user_fun->insert("tbl_internal", $field_val);
				if($insert){
					$json['status'] = 101;
					$json['msg'] = "Internal Document Successfully Recorded!";
				}
				else{
					$json['status'] = 102;
					$json['msg'] = "Data Not Recorded!";
				}

				$field_valb['hist_docno'] = $doc;
				$field_valb['hist_date'] = $dateRec;
				$field_valb['hist_creatediv'] = $recdiv;
				$field_valb['hist_createby'] = $recby;
				$field_valb['hist_byname'] = $recby;
				$field_valb['hist_addressee'] = $addr;
				$field_valb['hist_subject'] = $subj;
				$field_valb['hist_todate'] = $dateEnd;	
				$field_valb['hist_todiv'] = $endto;	
				$field_valb['hist_toname'] = $divper;					
				$field_valb['hist_time'] = "0D0H0M";	
				$field_valb['hist_hrs'] = "0D0H0M";	
				$field_valb['hist_toremarks'] = $remarks;	
				$field_valb['hist_status'] = "Processing";	

				$insertb = $user_fun->insert("tbl_history", $field_valb);

				if($insertb){
					$json['status'] = 101;
					$json['msg'] = "History Successfully Recorded!";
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