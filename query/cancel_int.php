<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['c_doc']) &&
        isset($_POST['c_dater']) &&
        isset($_POST['c_creatediv']) && 
        isset($_POST['c_createby']) && 
	    isset($_POST['c_addr']) &&
        isset($_POST['c_subj']) &&
        isset($_POST['c_canby']) &&
        isset($_POST['c_oldpw']) &&
        isset($_POST['c_oldpwb']) &&
        isset($_POST['c_remarks'])){

		$c_doc = $user_fun->htmlvalidation($_POST['c_doc']);
		$c_dater = $user_fun->htmlvalidation($_POST['c_dater']);
		$c_createby = $user_fun->htmlvalidation($_POST['c_createby']);
		$c_creatediv = $user_fun->htmlvalidation($_POST['c_creatediv']);
		$c_addr = $user_fun->htmlvalidation($_POST['c_addr']);
		$c_subj = $user_fun->htmlvalidation($_POST['c_subj']);

        $manila_timezone = new DateTimeZone('Asia/Manila');
		$date_now = new DateTime('now', $manila_timezone);
		$dateTrans =  $date_now->format('Y-m-d H:i:s');

		$c_canby = $user_fun->htmlvalidation($_POST['c_canby']);
		$c_oldpw = $user_fun->htmlvalidation($_POST['c_oldpw']);
		$c_oldpwb = $user_fun->htmlvalidation($_POST['c_oldpwb']);
		$c_remarks = $user_fun->htmlvalidation($_POST['c_remarks']);

		$update_id = $user_fun->htmlvalidation($_POST['c_id']);
		$update_time = $user_fun->htmlvalidation($_POST['c_itime']);
		$c_attach = $user_fun->htmlvalidation($_POST['c_attach']);

        $c_oldpw = md5($c_oldpw); 

		if((preg_match('/^[ ]*$/', $c_oldpw)) || 
			(preg_match('/^[ ]*$/', $c_remarks))){
		
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";		
		}elseif($c_oldpw != $c_oldpwb){
                $json['status'] = 104;
                $json['msg'] = "Incorrect Password!";		
        }else{
			
			// //INDIVIDUAL CANCEL DURATION TIME	
			// $c_datetime_received = new DateTime($update_time);
			// $c_datetime_transmit = new DateTime($dateTrans);

			// $c_duration = $c_datetime_received->diff($c_datetime_transmit);
			// $c_total_minutes = ($c_duration->days * 24 * 60) + ($c_duration->h * 60) + $c_duration->i;
			// $c_mins = $c_total_minutes % 60;
			// $c_hours = floor($c_total_minutes / 60);
			// $c_day =  intval($c_hours / 24);
			// $c_hrs = $c_hours % 24;
			// $c_totaltime = "".$c_day."D".$c_hrs."H".$c_mins."M";

			//TOTAL DURATION TIME	
			$datetime_received = new DateTime($c_dater);
			$datetime_transmit = new DateTime($dateTrans);

			$duration = $datetime_received->diff($datetime_transmit);
			$total_minutes = ($duration->days * 24 * 60) + ($duration->h * 60) + $duration->i;
			$mins = $total_minutes % 60;
			$hours = floor($total_minutes / 60);
			$day =  intval($hours / 24);
			$hrs = $hours % 24;
			$totaltime = "".$day."D".$hrs."H".$mins."M";

			$condition['int_id'] = $update_id;

            $c_status = "Cancelled";
            $c_endto = "";
            $c_transto = "";
            
			//UPDATE THE INCOMING DOCUMENT
			$field_val['int_byname'] = $c_canby;
			$field_val['int_transdiv'] = $c_endto;
			$field_val['int_toname'] = $c_transto;
			$field_val['int_tocomments'] = ''.$c_status.'-'.$c_remarks.'';
			// $field_val['int_time'] = $dateTrans;
			$field_val['int_hrs'] = $totaltime;
			$field_val['int_status'] = $c_status;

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
            $field_valb['hist_docno'] = $c_doc;
			$field_valb['hist_date'] = $c_dater;
			$field_valb['hist_creatediv'] = $c_creatediv;
			$field_valb['hist_createby'] = $c_createby;
			$field_valb['hist_addressee'] = $c_addr;
			$field_valb['hist_subject'] = $c_subj;
			$field_valb['hist_byname'] = $c_canby;
			$field_valb['hist_todate'] = $dateTrans;
			$field_valb['hist_toremarks'] = ''.$c_status.'-'.$c_remarks.'';
			// $field_valb['hist_time'] = $c_totaltime;
			$field_valb['hist_hrs'] = $totaltime;
			$field_valb['hist_attach'] = $c_attach;
			$field_valb['hist_status'] = $c_status;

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