<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if(isset($_POST['c_doc']) &&
        isset($_POST['c_dater']) &&
	    isset($_POST['c_refdoc']) &&
        isset($_POST['c_refdate']) &&
	    isset($_POST['c_addr']) &&
        isset($_POST['c_subj']) &&
        isset($_POST['c_canby']) &&
        isset($_POST['c_oldpw']) &&
        isset($_POST['c_oldpwb']) &&
        isset($_POST['c_remarks'])){

		$c_doc = $user_fun->htmlvalidation($_POST['c_doc']);
		$c_dater = $user_fun->htmlvalidation($_POST['c_dater']);
		$c_refdoc = $user_fun->htmlvalidation($_POST['c_refdoc']);
		$c_refdate = $user_fun->htmlvalidation($_POST['c_refdate']);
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

			//UPDATE THE RELEASE DOCUMENT
			$condition['rel_id'] = $update_id;

            $c_status = "Cancelled";
            $c_endto = "";
            $c_transto = "";
            
			$field_val['rel_relname'] = $c_canby;
			$field_val['rel_todiv'] = $c_endto;
			$field_val['rel_toname'] = $c_transto;
			$field_val['rel_remarks'] = ''.$c_status.'-'.$c_remarks.'';
			$field_val['rel_status'] = $c_status;

			$update = $user_fun->update("tbl_release", $field_val, $condition);
			if($update){
				$json['status'] = 101;
				$json['msg'] = "Successfully Updated in Release Table!";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Data Not Recorded!";
			}


			if($c_refdoc !=""){
				//UPDATE THE INCOMING DOCUMENT
				$conditiona['inc_docno'] = $c_refdoc;

				$c_statusa = "Processing";
				
				$field_vala['inc_tocomments'] = ' [ '.$c_doc.' ] Released Cancelled- '.$c_remarks.'';
				$field_vala['inc_status'] = $c_statusa;

				$updatea = $user_fun->update("tbl_incoming", $field_vala, $conditiona);
				if($updatea){
					$json['status'] = 101;
					$json['msg'] = "Successfully Updated in Incoming Table!";
				}
				else{
					$json['status'] = 102;
					$json['msg'] = "Data Not Recorded!";
				}
			}	


            if($c_refdoc != "" && $c_refdate != ""){

                //ADD TO TRANSACTION
                $field_valb['trans_docno'] = $c_refdoc;
                $field_valb['trans_date'] = $c_refdate;
                $field_valb['trans_sender'] = $c_addr;
                $field_valb['trans_subject'] = $c_subj;
                $field_valb['trans_byname'] = $c_canby;
                $field_valb['trans_todate'] = $dateTrans;
                $field_valb['trans_toremarks'] = ' [ '.$c_doc.' ] Released Cancelled- '.$c_remarks.'';
                $field_valb['trans_hrs'] = $totaltime;
                $field_valb['trans_status'] = $c_status;
                $field_valb['trans_attach'] = $c_attach;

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