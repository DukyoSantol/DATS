<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['e_doc']) && isset($_POST['e_dater']) && 
	isset($_POST['e_create']) && isset($_POST['e_creatediv']) && 
	isset($_POST['e_addr']) && isset($_POST['e_subj']) && isset($_POST['e_endby']) && 
    isset($_POST['e_endto']) && isset($_POST['e_transto']) && isset($_POST['e_remarks'])){

		$e_doc = $user_fun->htmlvalidation($_POST['e_doc']);
		$e_dater = $user_fun->htmlvalidation($_POST['e_dater']);
		$e_create = $user_fun->htmlvalidation($_POST['e_create']);
		$e_creatediv = $user_fun->htmlvalidation($_POST['e_creatediv']);
		$e_addr = $user_fun->htmlvalidation($_POST['e_addr']);
		$e_subj = $user_fun->htmlvalidation($_POST['e_subj']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$dateTrans =  $date_now->format('Y-m-d H:i:s');

		$e_endby = $user_fun->htmlvalidation($_POST['e_endby']);
		$e_endto = $user_fun->htmlvalidation($_POST['e_endto']);
		$e_transto = $user_fun->htmlvalidation($_POST['e_transto']);
		$e_remarks = $user_fun->htmlvalidation($_POST['e_remarks']);

		$update_id = $user_fun->htmlvalidation($_POST['datavalid']);
		$update_time = $user_fun->htmlvalidation($_POST['datavaltime']);
		$e_attach = $user_fun->htmlvalidation($_POST['e_attach']);

		if((preg_match('/^[ ]*$/', $e_endto)) || (preg_match('/^[ ]*$/', $e_transto)) || 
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

			$condition['int_id'] = $update_id;

			//UPDATE THE INCOMING ENDORSEMENT
			$field_val['int_byname'] = $e_endby;
			$field_val['int_transdiv'] = $e_endto;
			$field_val['int_toname'] = $e_transto;
			$field_val['int_tocomments'] = $e_remarks;
			$field_val['int_time'] = $dateTrans;
			$field_val['int_hrs'] = $totaltime;

			if (stripos($e_remarks, "For Release") !== false){
				$e_status = "Acted";
			} else{
				$e_status = "Processing";
			}
			
			$field_val['int_status'] = $e_status;

			$update = $user_fun->update("tbl_internal", $field_val, $condition);
			if($update){
				$json['status'] = 101;
				$json['msg'] = "Successfully Updated in Internal Table!";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Data Not Recorded!";
			}

			//ADD TO TRANSACTION
            $field_valb['hist_docno'] = $e_doc;
			$field_valb['hist_date'] = $e_dater;
			$field_valb['hist_creatediv'] = $e_creatediv;
			$field_valb['hist_createby'] = $e_create;
			$field_valb['hist_addressee'] = $e_addr;
			$field_valb['hist_subject'] = $e_subj;
			$field_valb['hist_byname'] = $e_endby;
			$field_valb['hist_todate'] = $dateTrans;
			$field_valb['hist_todiv'] = $e_endto;
			$field_valb['hist_toname'] = $e_transto;
			$field_valb['hist_toremarks'] = $e_remarks;
			$field_valb['hist_time'] = $i_totaltime;
			$field_valb['hist_hrs'] = $totaltime;
			$field_valb['hist_attach'] = $e_attach;
			$field_valb['hist_status'] = $e_status;

            $insertb = $user_fun->insert("tbl_history", $field_valb);
			if($insertb){
				$json['status'] = 101;
				$json['msg'] = "Successfully Inserted in History Table!";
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