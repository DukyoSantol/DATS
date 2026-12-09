<?php

include_once('config.php');
include_once('function.php');

$user_fun = new Userfunction();

$r_reldoc = $doc_no_with_date = getReleaselastID();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['r_doc']) && 
		isset($_POST['r_date']) &&  
		isset($_POST['r_create']) && 
		isset($_POST['r_creatediv']) && 
		isset($_POST['r_subj']) && 
		isset($_POST['r_addr']) && 
		isset($_POST['r_reldoc']) && 
		isset($_POST['r_rdate']) && 
		isset($_POST['r_endto']) && 
		isset($_POST['r_transto']) && 
		isset($_POST['r_relby']) && 
		isset($_POST['r_signby'])){	

        $r_doc = $user_fun->htmlvalidation($_POST['r_doc']);
        $r_date = $user_fun->htmlvalidation($_POST['r_date']);
        $r_create = $user_fun->htmlvalidation($_POST['r_create']);
        $r_creatediv = $user_fun->htmlvalidation($_POST['r_creatediv']);
        $r_addr = $user_fun->htmlvalidation($_POST['r_addr']);
        $r_subj = $user_fun->htmlvalidation($_POST['r_subj']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$r_reldate =  $date_now->format('Y-m-d H:i:s');

		$r_reldoctemp = $user_fun->htmlvalidation($_POST['r_reldoc']);
		$r_relby = $user_fun->htmlvalidation($_POST['r_relby']);
		$r_endto = $user_fun->htmlvalidation($_POST['r_endto']);
		$r_transto = $user_fun->htmlvalidation($_POST['r_transto']);
		$r_signby = $user_fun->htmlvalidation($_POST['r_signby']);
		$r_attach = $user_fun->htmlvalidation($_POST['r_attach']);

		$update_id = $user_fun->htmlvalidation($_POST['datavalrel']);
		$update_time = $user_fun->htmlvalidation($_POST['dataval_rtime']);

		// FILTER BLANK INPUT
		if((preg_match('/^[ ]*$/', $r_transto)) || 
           (preg_match('/^[ ]*$/', $r_signby))){

				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";
		}
		else{

				if (checkRelDocNo($r_reldoc)) {
						
					$json['status'] = 401;
					$json['msg'] = "Duplicated Submission".$r_reldoc."";
				} else {

					//INDIVIDUAL ENDORSEMENT DURATION TIME	
					$i_datetime_received = new DateTime($update_time);
					$i_datetime_transmit = new DateTime($r_reldate);

					$i_duration = $i_datetime_received->diff($i_datetime_transmit);
					$i_total_minutes = ($i_duration->days * 24 * 60) + ($i_duration->h * 60) + $i_duration->i;
					$i_mins = $i_total_minutes % 60;
					$i_hours = floor($i_total_minutes / 60);
					$i_day =  intval($i_hours / 24);
					$i_hrs = $i_hours % 24;
					$i_totaltime = "".$i_day."D".$i_hrs."H".$i_mins."M";

					//TOTAL DURATION TIME	
					$datetime_received = new DateTime($r_date);
					$datetime_transmit = new DateTime($r_reldate);

					$duration = $datetime_received->diff($datetime_transmit);
					$total_minutes = ($duration->days * 24 * 60) + ($duration->h * 60) + $duration->i;
					$mins = $total_minutes % 60;
					$hours = floor($total_minutes / 60);
					$day =  intval($hours / 24);
					$hrs = $hours % 24;
					$totaltime = "".$day."D".$hrs."H".$mins."M";

					$condition['int_id'] = $update_id;

					//UPDATE THE INCOMING ENDORSEMENT
					$field_val['int_byname'] = $r_relby;
					$field_val['int_transdiv'] = $r_endto;
					$field_val['int_toname'] = $r_transto;
					$field_val['int_tocomments'] = "Released";
					$field_val['int_time'] = $r_reldate;
					$field_val['int_hrs'] = $totaltime;
					$field_val['int_status'] = "Released";

					$update = $user_fun->update("tbl_internal", $field_val, $condition);
					
					if($update){
						$json['status'] = 101;
						$json['msg'] = "Successfully Updated in Internal Table!";
					}
					else{
						$json['status'] = 102;
						$json['msg'] = "Data Not Recorded!";
					}

					//ADD RELEASE INCOMING DOCUMENT
					$field_vala['rel_incdocno'] = $r_doc;
					$field_vala['rel_incdate'] = $r_date;
					$field_vala['rel_incclient'] = $r_addr;
					$field_vala['rel_incsubject'] = $r_subj;

					$field_vala['rel_reldate'] = $r_reldate;
					$field_vala['rel_docno'] = $r_reldoc;	
					$field_vala['rel_relname'] = $r_relby;		
					$field_vala['rel_todiv'] = $r_endto;		
					$field_vala['rel_toname'] = $r_transto;		
					$field_vala['rel_signby'] = $r_signby;	
					$field_vala['rel_status'] = "Released";
					// $field_vala['rel_attach'] = ''.$r_doc.'.pdf';	

					$insert = $user_fun->insert("tbl_release", $field_vala);
					if($insert){
						$json['status'] = 101;
						$json['msg'] = "Successfully Inserted in Release Table!";
					}
					else{
						$json['status'] = 102;
						$json['msg'] = "Data Not Recorded!";
					}

					//ADD TRANSACTION INCOMING DOCUMENT
					$field_valb['hist_docno'] = $r_doc;
					$field_valb['hist_date'] = $r_date;
					$field_valb['hist_creatediv'] = $r_creatediv;
					$field_valb['hist_createby'] = $r_create;
					$field_valb['hist_addressee'] = $r_addr;
					$field_valb['hist_subject'] = $r_subj;
					$field_valb['hist_byname'] = $r_relby;
					$field_valb['hist_todate'] = $r_reldate;	
					$field_valb['hist_todiv'] = $r_endto;			
					$field_valb['hist_toname'] = $r_transto;
					$field_valb['hist_toremarks'] = "Released";
					$field_valb['hist_time'] = $i_totaltime;
					$field_valb['hist_hrs'] = $totaltime;
					$field_valb['hist_attach'] = $r_attach;
					$field_valb['hist_status'] = "Released";

					$insertb = $user_fun->insert("tbl_history", $field_valb);

					if($insertb){
						$json['status'] = 101;
						$json['msg'] = "Successfully Inserted in Transaction Table!";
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