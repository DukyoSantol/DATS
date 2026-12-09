<?php

include_once('config.php');
$user_fun = new Userfunction();
$counter = 1;

if(isset($_POST['search_Filt']) && 
	isset($_POST['searchVal']) && 
	isset($_POST['searchOrder']) && 
	isset($_POST['searchSort'])){

	$search_Filt = $user_fun->htmlvalidation($_POST['search_Filt']);
	$searchVal = $user_fun->htmlvalidation($_POST['searchVal']);
	$searchOrder = $user_fun->htmlvalidation($_POST['searchOrder']);
	$searchSort = $user_fun->htmlvalidation($_POST['searchSort']);

	$match_field['id'] = $searchVal;
	$match_field['emp_ref'] = $searchVal;
	$match_field['emp_lname'] = $searchVal;
	$match_field['emp_fname'] = $searchVal;
	$match_field['emp_mname'] = $searchVal;
	$match_field['emp_sex'] = $searchVal;
	$match_field['emp_civstatus'] = $searchVal;
	$match_field['emp_division'] = $searchVal;
	$match_field['emp_position'] = $searchVal;
	$match_field['emp_desig'] = $searchVal;
	$match_field['emp_empstatus'] = $searchVal;
	$match_field['emp_sg'] = $searchVal;
	$match_field['emp_address'] = $searchVal;
	$match_field['emp_group'] = $searchVal;
	$match_field['emp_activestatus'] = $searchVal;

	$select = $user_fun->searchEmp("tbl_employee", $match_field, "OR", $search_Filt, $searchOrder, $searchSort);

}
else{
	$orderr = "id";
	$sortt = "DESC";
	$select = $user_fun->select("tbl_employee", $orderr, $sortt);

}


?>

				<table class="table table-striped" style="vertical-align: middle; text-align: center;">
				  <thead class="thead-dark">
					<tr>
					  	<th scope="col">#</th>
					  	<!-- <th scope="col">ID</th> -->
					  	<th colspan="3">EMPLOYEE NAME</th>
						<th scope="col">DIVISION</th>
					  	<th scope="col">POSITION</th>
						<th scope="col">DESIGNATION</th>
						<th scope="col">EMPLOYMENT</th>
						<th scope="col">STATUS</th>
						<th scope="col">Action</th>
					</tr>
				  </thead>
				  <tbody>
				  	<?php if($select){ foreach($select as $se_data){ ?>
					<tr>
					  <th scope="row"><?php echo $counter; $counter++; ?></th>
					  	<!-- <td><?php echo $se_data['id']; ?></td> -->
					  	<td><?php echo $se_data['emp_lname']; ?></td>
					  	<td><?php echo $se_data['emp_fname']; ?></td>
						<td><?php echo $se_data['emp_mname']; ?></td>
						<td><?php echo $se_data['emp_division']; ?></td>
						<td><?php echo $se_data['emp_position']; ?></td>
						<td><?php echo $se_data['emp_desig']; ?></td>
						<td><?php echo $se_data['emp_empstatus']; ?></td>
						<td><?php echo $se_data['emp_activestatus']; ?></td>
						<td style="white-space: nowrap;">
							<button type="button" class="btn btn-info editdata" data-dataid="<?php echo $se_data['id']; ?>" data-toggle="modal" data-target="#editEmpModal" title="Update Employee's Details"><i class="fa fa-edit"></i></button>
							<!-- <button type="button" class="btn btn-danger deletedata" data-dataid="<?php echo $se_data['id']; ?>" data-toggle="modal" data-target="#deleteEmpModal" disabled=yes><i class="fa fa-trash" ></i></button> -->
							<button type="button" class="btn btn-warning acctdata" data-dataid="<?php echo $se_data['id']; ?>" data-toggle="modal" data-target="#addAcctModal" title="Add Employee's Account"><i class="fa fa-user"></i></button>
						</td>
					</tr>
					<?php }
					
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; } ?>
				  </tbody>
				</table>	