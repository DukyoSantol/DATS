<?php

include_once('config.php');
$user_fun = new Userfunction();
$counter = 1;

if(isset($_POST['searchVal']) && isset($_POST['searchOrder']) && isset($_POST['searchSort'])){

	$searchVal = $user_fun->htmlvalidation($_POST['searchVal']);
	$searchOrder = $user_fun->htmlvalidation($_POST['searchOrder']);
	$searchSort = $user_fun->htmlvalidation($_POST['searchSort']);

	$match_field['acct_id'] = $searchVal;
	$match_field['acct_empno'] = $searchVal;
	$match_field['acct_name'] = $searchVal;
	$match_field['acct_division'] = $searchVal;
	$match_field['acct_position'] = $searchVal;
	$match_field['acct_desig'] = $searchVal;
	$match_field['acct_class'] = $searchVal;
	$match_field['acct_type'] = $searchVal;
	// $match_field['acct_pw'] = $searchVal;
	$match_field['acct_status'] = $searchVal;
	$match_field['acct_head'] = $searchVal;

	$select = $user_fun->search("tbl_account", $match_field, "OR", $searchOrder, $searchSort);

}
else{
	$orderr = "acct_name";
	$sortt = "DESC";
	$select = $user_fun->select("tbl_account", $orderr, $sortt);

}


?>

				<table class="table table-striped" style="vertical-align: middle; text-align: center;">
				  <thead class="thead-dark">
					<tr>
					  	<th scope="col">#</th>
					  	<th scope="col">EMPLOYEE NO</th>
					  	<th scope="col">USERNAME</th>
					  	<th scope="col">EMPLOYEE NAME</th>
						<th scope="col">DIVISION</th>
					  	<th scope="col">POSITION</th>
						<th scope="col">DESIGNATION</th>
						<th scope="col">CLASS</th>
						<th scope="col">TYPE</th>
						<!-- <th scope="col">KEY</th> -->
						<th scope="col">STATUS</th>
						<th scope="col">Action</th>
					</tr>
				  </thead>
				  <tbody>
				  	<?php if($select){ foreach($select as $se_data){ ?>
					<tr>
					  <th scope="row"><?php echo $counter; $counter++; ?></th>
					  	<td><?php echo $se_data['acct_empno']; ?></td>
					  	<td><?php echo $se_data['acct_un']; ?></td>
					  	<td><?php echo $se_data['acct_name']; ?></td>
						<td><?php echo $se_data['acct_division']; ?></td>
						<td><?php echo $se_data['acct_position']; ?></td>
						<td><?php echo $se_data['acct_desig']; ?></td>
						<td><?php echo $se_data['acct_class']; ?></td>
						<td><?php echo $se_data['acct_type']; ?></td>
						<!-- <td><?php echo $se_data['acct_pw']; ?></td> -->
						<td><?php echo $se_data['acct_status']; ?></td>
						<td>
							<button type="button" class="btn btn-info editdata" data-dataid="<?php echo $se_data['acct_id']; ?>" data-toggle="modal" data-target="#editAcctModal" title="Update Employee's Account"><i class="fa fa-edit"></i></button>
							<button type="button" class="btn btn-danger pwdata" data-dataid="<?php echo $se_data['acct_id']; ?>" data-toggle="modal" data-target="#editPwModal" title="Reset Employee's Password"><i class="fa fa-key"></i></button>
						</td>
					</tr>
					<?php }
					
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; } ?>
				  </tbody>
				</table>	