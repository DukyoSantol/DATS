<?php

include_once('config.php');
$user_fun = new Userfunction();
$counter = 0;

if(isset($_POST['recDash'])){
	// if(isset($_POST['recDash']) && isset($_POST['recDashto'])){

	$recDash = $user_fun->htmlvalidation($_POST['recDash']);
	// $recDashto = $user_fun->htmlvalidation($_POST['recDashto']);

	$match_field['inc_date'] = $recDash;

	$select = $user_fun->searchDash("tbl_incoming", $match_field, "OR");
	
	if($select){ foreach($select as $se_data){ 
	$counter++; 

	}
		echo $counter; 
			}
			else{ 
					echo "0"; 
				}

}elseif(isset($_POST['relDash'])){

	$relDash = $user_fun->htmlvalidation($_POST['relDash']);

	$match_field['rel_reldate'] = $relDash;

	$select = $user_fun->searchDash("tbl_release", $match_field, "OR");
	
	if($select){ foreach($select as $se_data){ 
	$counter++; 

	}
		echo $counter; 
			}
			else{ 
					echo "0"; 
				}

}elseif(isset($_POST['idDash']) && isset($_POST['tblDash']) && isset($_POST['divDash'])){

	$idDash = $user_fun->htmlvalidation($_POST['idDash']);
	$tblDash = $user_fun->htmlvalidation($_POST['tblDash']);
	$divDash = $user_fun->htmlvalidation($_POST['divDash']);

	$match_field['inc_date'] = $idDash;

	$select = $user_fun->searchDashDiv( $tblDash, $match_field, "OR", $divDash);
	
	if($select){ foreach($select as $se_data){ 
	$counter++; 

	}
		echo $counter; 
			}
			else{ 
					echo "0"; 
				}

}elseif(isset($_POST['rel_idDash']) && isset($_POST['rel_tblDash']) && isset($_POST['rel_divDash'])){

	$rel_idDash = $user_fun->htmlvalidation($_POST['rel_idDash']);
	$rel_tblDash = $user_fun->htmlvalidation($_POST['rel_tblDash']);
	$rel_divDash = $user_fun->htmlvalidation($_POST['rel_divDash']);

	$match_field['rel_reldate'] = $rel_idDash;


	$select = $user_fun->searchDashDivRel( $rel_tblDash, $match_field, "OR", $rel_divDash);
	
	if($select){ foreach($select as $se_data){ 
	$counter++; 

	}
		echo $counter; 
			}
			else{ 
					echo "0"; 
				}

}
