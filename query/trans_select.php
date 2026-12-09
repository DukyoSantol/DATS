<?php

include_once('config.php');
$user_fun = new Userfunction();
$counter = 1;

if(isset($_POST['f_div']) && 
	isset($_POST['f_name']) &&
	isset($_POST['searchVal']) && 
	isset($_POST['searchOrder']) && 
	isset($_POST['searchSort']) &&
	isset($_POST['searchLim'])){

	$f_div = $user_fun->htmlvalidation($_POST['f_div']);
	$f_name = $user_fun->htmlvalidation($_POST['f_name']);
	$searchVal = $user_fun->htmlvalidation($_POST['searchVal']);
	$searchOrder = $user_fun->htmlvalidation($_POST['searchOrder']);
	$searchSort = $user_fun->htmlvalidation($_POST['searchSort']);
	$searchLim = $user_fun->htmlvalidation($_POST['searchLim']);


	$match_field['trans_docno'] = $searchVal;
	$match_field['trans_date'] = $searchVal;
	$match_field['trans_sender'] = $searchVal;
	$match_field['trans_subject'] = $searchVal;
	$match_field['trans_byname'] = $searchVal;
	$match_field['trans_toremarks'] = $searchVal;
	$match_field['trans_toname'] = $searchVal;
	$match_field['trans_status'] = $searchVal;

	$select = $user_fun->searchTrans("tbl_transact", $match_field, "OR", $f_div, $f_name, $searchOrder, $searchSort, $searchLim);

}
else{
	$orderr = "trans_id";
	$sortt = "DESC";
	$select = $user_fun->select("tbl_transact", $orderr, $sortt);

}


?>

				<table class="table table-striped" style="vertical-align: middle; text-align: center;">
				  <thead class="thead-dark">
					<tr>
					  	<th scope="col">#</th>
					  	<!-- <th scope="col"></th> -->
					  	<th scope="col">DOC NO</th>
						<th scope="col">DATE</th>
					  	<th scope="col">SENDER</th>
						<th scope="col">SUBJECT</th>
						<th colspan='2'>ENDORSED TO</th>
						<th scope="col">REMARKS</th>
						<th scope="col">STATUS</th>
						<th scope="col">ATTACHMENT</th>
					</tr>
				  </thead>
				  <tbody>
				  	<?php if($select){ foreach($select as $se_data){ ?>
					<tr>
					  <th scope="row"><?php echo $counter; $counter++; ?></th>
					  <!-- <td>
							<?php 
									if ($se_data['trans_status'] == "Released"){
								?>
									<i class="fa fa-flag fa-lg text-danger"></i>
								<?php
									}elseif ($se_data['trans_status'] == "Cancelled"){
								?>
									<i class="fa fa-warning fa-lg text-warning"></i>
								<?php
									}elseif ($se_data['trans_status'] == "Completed"){
								?>
									<i class="fa fa-check-circle fa-lg text-success"></i>
								<?php
									}
								?>
						</td> -->
					  	<td><?php echo $se_data['trans_docno']; ?></td>
					  	<td><?php echo $se_data['trans_todate']; ?></td>
						<td><?php echo $se_data['trans_sender']; ?></td>
						<td><?php echo $se_data['trans_subject']; ?></td>
						<td><?php echo $se_data['trans_todiv']; ?></td>
						<td><?php echo $se_data['trans_toname']; ?></td>
						<td><?php echo $se_data['trans_toremarks']; ?></td>
						<td>
							<?php 
									if ($se_data['trans_status'] == "Released"){
								?>
									<i class="fa fa-flag fa-lg text-danger"></i>
								<?php
									}elseif ($se_data['trans_status'] == "Cancelled"){
								?>
									<i class="fa fa-warning fa-lg text-warning"></i>
								<?php
									}elseif ($se_data['trans_status'] == "Completed"){
								?>
									<i class="fa fa-check-circle fa-lg text-success"></i>
								<?php
									}
								?><?php echo $se_data['trans_status']; ?>
						</td>

						<td style="white-space: nowrap;">
						<?php 
							if ($se_data['trans_attach'] == ""){
						?>
							<button type="button" class="btn btn-outline-dark viewpdf" data-data_attach="<?php echo $se_data['trans_attach']; ?>" data-toggle="modal" ><i class="fa fa-file-pdf-o" title="No Attachment Yet"></i></button>	
						
						<?php } else{ ?>	
							<button type="button" class="btn btn-info viewpdf" data-data_attach="<?php echo $se_data['trans_attach']; ?>" data-toggle="modal" ><i class="fa fa-file-pdf-o" title="View Attachment"></i></button>
						
						<?php } ?>
						<button type="button" class="btn btn-secondary viewdats" data-dataid="<?php echo $se_data['trans_docno']; ?>" data-toggle="modal" title="View Transmittal"><i class="fa fa-list"></i></button>
						</td>

					</tr>
					<?php }
					
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; } ?>
				  </tbody>
				</table>	