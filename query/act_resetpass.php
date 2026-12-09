<?php

include_once('config.php');
$user_fun = new Userfunction();

$json = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){

	if( isset($_POST['u_oldpw']) && isset($_POST['u_newpw']) && 
	isset($_POST['u_conpw']) && isset($_POST['u_oldpwb']) && isset($_POST['datapw'])){	

		$u_oldpw = $user_fun->htmlvalidation($_POST['u_oldpw']);
		$u_oldpwb = $user_fun->htmlvalidation($_POST['u_oldpwb']);
		$u_newpw = $user_fun->htmlvalidation($_POST['u_newpw']);
		$u_conpw = $user_fun->htmlvalidation($_POST['u_conpw']);
		$update_id = $user_fun->htmlvalidation($_POST['datapw']);

        // $old_pw = md5($u_oldpw); 
        $old_pw = md5($u_oldpw); 
        $finalpw = md5($u_conpw); 
		$newpw = strlen($u_newpw);

		if((preg_match('/^[ ]*$/', $u_oldpw))){
			$json['status'] = 201;
			$json['msg'] = "Please Input your Existing Password!";	

		}elseif ($old_pw != $u_oldpwb){
            $json['status'] = 202;
            $json['msg'] = "Incorrect Existing Password!";
    
        }elseif (preg_match('/^[ ]*$/', $u_newpw)){
			$json['status'] = 203;
			$json['msg'] = "Please Input your New Password!";	
	
		}elseif ($newpw < 8){
            $json['status'] = 204;
            $json['msg'] = "New Password requires atleast Eight(8) Characters!";
    
        }elseif($u_newpw != $u_conpw) {
            $json['status'] = 205;
            $json['msg'] = "Confirmed Password not matched!";	
            
         }else{
			$condition['acct_id'] = $update_id;
			$field_val['acct_pw'] = $finalpw;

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

		$json['status'] = 103;
		$json['msg'] = "Invalid Values Passed";

	}

}
else{

	$json['status'] = 104;
	$json['msg'] = "Invalid Method Found";

}


echo json_encode($json);

?>