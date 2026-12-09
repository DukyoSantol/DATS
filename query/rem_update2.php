<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['e_doc']) && isset($_POST['e_dater']) && isset($_POST['e_sender']) && 
	isset($_POST['e_addr']) && isset($_POST['e_subj']) && isset($_POST['e_endby']) && isset($_POST['e_divb']) && 
    isset($_POST['e_endto']) && isset($_POST['e_transto']) && isset($_POST['e_remarks'])){

		$e_doc = $user_fun->htmlvalidation($_POST['e_doc']);
		$e_dater = $user_fun->htmlvalidation($_POST['e_dater']);
		$e_sender = $user_fun->htmlvalidation($_POST['e_sender']);
		$e_addr = $user_fun->htmlvalidation($_POST['e_addr']);
		$e_subj = $user_fun->htmlvalidation($_POST['e_subj']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$dateTrans =  $date_now->format('Y-m-d H:i:s');

		$e_endby = $user_fun->htmlvalidation($_POST['e_endby']);
		$e_endto = $user_fun->htmlvalidation($_POST['e_endto']);
		$e_divb = $user_fun->htmlvalidation($_POST['e_divb']);
		$e_transto = $user_fun->htmlvalidation($_POST['e_transto']);
		$e_remarks = $user_fun->htmlvalidation($_POST['e_remarks']);

		$update_id = $user_fun->htmlvalidation($_POST['datavalid']);
		$update_time = $user_fun->htmlvalidation($_POST['datavaltime']);
		$e_attach = $user_fun->htmlvalidation($_POST['e_attach']);

		if((preg_match('/^[ ]*$/', $e_endto)) || (preg_match('/^[ ]*$/', $e_divb)) || (preg_match('/^[ ]*$/', $e_transto)) || 
			(preg_match('/^[ ]*$/', $e_remarks))){
		
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";		
		}
		else{
			
			//INDIVIDUAL ENDORSEMENT DURATION TIME	
			$i_datetime_received = new DateTime($update_time);
			$i_datetime_transmit = new DateTime($dateTrans);

			$i_duration = $i_datetime_received->diff($i_datetime_transmit);
			$i_total_minutes = ($i_duration->days * 24 * 60) + ($i_duration->h * 60) + $i_duration->i;
			$i_mins = $i_total_minutes % 60;
			$i_hours = floor($i_total_minutes / 60);
			$i_day =  intval($i_hours / 24);
			$i_hrs = $i_hours % 24;
			$i_totaltime = "".$i_day."D".$i_hrs."H".$i_mins."M";

			//TOTAL DURATION TIME	
			$datetime_received = new DateTime($e_dater);
			$datetime_transmit = new DateTime($dateTrans);

			$duration = $datetime_received->diff($datetime_transmit);
			$total_minutes = ($duration->days * 24 * 60) + ($duration->h * 60) + $duration->i;
			$mins = $total_minutes % 60;
			$hours = floor($total_minutes / 60);
			$day =  intval($hours / 24);
			$hrs = $hours % 24;
			$totaltime = "".$day."D".$hrs."H".$mins."M";

			$e_status = "Processing";

			$condition['inc_id'] = $update_id;

			//UPDATE THE INCOMING ENDORSEMENT
			$field_val['inc_byname'] = $e_endby;
			$field_val['inc_transdiv'] = $e_endto;
			$field_val['inc_toname'] = $e_transto;
			$field_val['inc_tocomments'] = $e_remarks;
			$field_val['inc_toremarks'] = $e_divb;
			$field_val['inc_headremarks'] = $e_remarks;
			$field_val['inc_time'] = $dateTrans;
			$field_val['inc_hrs'] = $totaltime;
			$field_val['inc_status'] = $e_status;

			$update = $user_fun->update("tbl_incoming", $field_val, $condition);
			if($update){
				$json['status'] = 101;
				$json['msg'] = "Successfully Updated in Incoming Table!";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Data Not Recorded!";
			}

			//ADD TO TRANSACTION
            $field_valb['trans_docno'] = $e_doc;
			$field_valb['trans_date'] = $e_dater;
			$field_valb['trans_sender'] = $e_sender;
			$field_valb['trans_addressee'] = $e_addr;
			$field_valb['trans_subject'] = $e_subj;
			$field_valb['trans_byname'] = $e_endby;
			$field_valb['trans_todate'] = $dateTrans;
			$field_valb['trans_todiv'] = $e_divb;
			$field_valb['trans_toname'] = $e_transto;
			$field_valb['trans_toremarks'] = $e_remarks;
			$field_valb['trans_time'] = $i_totaltime;
			$field_valb['trans_hrs'] = $totaltime;
			$field_valb['trans_attach'] = $e_attach;
			$field_valb['trans_status'] = $e_status;

            $insertb = $user_fun->insert("tbl_transact", $field_valb);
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