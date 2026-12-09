<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if( isset($_POST['pw_id'])){	

		$update_id = $user_fun->htmlvalidation($_POST['pw_id']);

		if((preg_match('/^[ ]*$/', $update_id))){
		
				$json['status'] = 103;
				$json['msg'] = "Please complete the required fields (Red Boxes)!";	
		}
		else{

            // $pw = md5("123");
            $pw = md5("#OneMGBXI");
			$condition['acct_id'] = $update_id;

			$field_val['acct_pw'] = $pw;	

			$update = $user_fun->update("tbl_account", $field_val, $condition);

			if($update){
				$json['status'] = 101;
				$json['msg'] = "Password Successfully Updated";
			}
			else{
				$json['status'] = 102;
				$json['msg'] = "Password Not Updated";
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