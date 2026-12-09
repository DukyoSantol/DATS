<?php
error_reporting(0);

include_once('config.php');
$user_fun = new Userfunction();
$counter = 1;

if(isset($_POST['searchVal']) && isset($_POST['searchOrder']) && isset($_POST['searchSort'])){

	$searchVal = $user_fun->htmlvalidation($_POST['searchVal']);
	$searchOrder = $user_fun->htmlvalidation($_POST['searchOrder']);
	$searchSort = $user_fun->htmlvalidation($_POST['searchSort']);

	$match_field['inc_docno'] = $searchVal;
	$match_field['inc_date'] = $searchVal;
	$match_field['inc_sender'] = $searchVal;
	$match_field['inc_subject'] = $searchVal;
	$match_field['inc_byname'] = $searchVal;
	$match_field['inc_todiv'] = $searchVal;
	$match_field['inc_toremarks'] = $searchVal;
	$match_field['inc_status'] = $searchVal;

	$select = $user_fun->search("tbl_incoming", $match_field, "OR", $searchOrder, $searchSort);

}
else{
	$orderr = "inc_id";
	$sortt = "DESC";
	$select = $user_fun->select("tbl_incoming", $orderr, $sortt);

}

                $output .= '
				<table class="table table-striped" style="vertical-align: middle; text-align: center;">
				  <thead class="thead-dark">
					<tr>
					  	<th scope="col">#</th>
					  	<th scope="col">DOC NO</th>
						<th scope="col">DATE</th>
					  	<th scope="col">SENDER</th>
						<th scope="col">SUBJECT</th>
						<th scope="col">ENDORSED TO</th>
						<th scope="col">REMARKS</th>
						<th scope="col">STATUS</th>
						<th scope="col">RECEIVED BY</th>
					</tr>
				  </thead>
				  <tbody>
                  ';
				  	if($select){ foreach($select as $se_data){ 

                $output .='
					<tr>
                        <td>'.$counter.'</td>
					  	<td>'.$se_data['inc_docno'].'</td>
					  	<td>'.$se_data['inc_date'].'</td>
					  	<td>'.$se_data['inc_sender'].'</td>
					  	<td>'.$se_data['inc_subject'].'</td>
					  	<td>'.$se_data['inc_todiv'].'</td>
					  	<td>'.$se_data['inc_toremarks'].'</td>
					  	<td>'.$se_data['inc_status'].'</td>
					  	<td>'.$se_data['inc_byname'].'</td>
					</tr>
                    ';
                    $counter++;
					} 
                    
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ 
                    echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; 
                } 


                $output .= '</table>';

                header("Content-Type: application/xls");
                header("Content-Disposition: attachment; filename=Received Documents.xls");
                echo $output ;
                

?>