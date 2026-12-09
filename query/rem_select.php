<?php

include_once('config.php');
$user_fun = new Userfunction();
$counter = 1;

if(isset($_POST['f_div']) && 
	isset($_POST['searchVal']) && 
	isset($_POST['searchOrder']) && 
	isset($_POST['searchSort']) &&
	isset($_POST['searchLim'])){

	$f_div = $user_fun->htmlvalidation($_POST['f_div']);
	$searchVal = $user_fun->htmlvalidation($_POST['searchVal']);
	$searchOrder = $user_fun->htmlvalidation($_POST['searchOrder']);
	$searchSort = $user_fun->htmlvalidation($_POST['searchSort']);
	$searchLim = $user_fun->htmlvalidation($_POST['searchLim']);

	$match_field['inc_docno'] = $searchVal;
	$match_field['inc_date'] = $searchVal;
	$match_field['inc_sender'] = $searchVal;
	$match_field['inc_subject'] = $searchVal;
	$match_field['inc_toremarks'] = $searchVal;
	// $match_field['inc_byname'] = $searchVal;
	// $match_field['inc_toname'] = $searchVal;
	// $match_field['inc_toremarks'] = $searchVal;
	// $match_field['inc_status'] = $searchVal;
	

	$select = $user_fun->searchRem("tbl_incoming", $match_field, "OR", $f_div, $searchOrder, $searchSort, $searchLim);

}
else{
	$orderr = "inc_id";
	$sortt = "DESC";
	$select = $user_fun->select("tbl_incoming", $orderr, $sortt);

}


?>

				<table class="table table-striped" style="vertical-align: middle; text-align: center;">
				  <thead class="thead-dark">
					<tr>
					  	<th scope="col">#</th>
					  	<th scope="col"></th>
						<th scope="col">DOC NO</th>
						<th scope="col">DATE</th>
					  	<th scope="col">SENDER</th>
						<th scope="col">SUBJECT</th>
						<th colspan="2">ENDORSED TO</th>
						<th scope="col">ATTACHMENT</th>
						<th scope="col">ACTION</th>
					</tr>
				  </thead>
				  <tbody>
				  	<?php if($select){ foreach($select as $se_data){ ?>
					<tr>
					  <th scope="row"><?php echo $counter; $counter++; ?></th>
					  	<td>
							<?php 
								if ($se_data['inc_status'] == "Released"){
							?>
								<i class="fa fa-flag fa-lg"></i>
							<?php
								}
							?>
					  	</td>

					  	<td><?php echo $se_data['inc_docno']; ?></td>
					  	<td><?php echo $se_data['inc_date']; ?></td>
						<td><?php echo $se_data['inc_sender']; ?></td>
						<td><?php echo $se_data['inc_subject']; ?></td>
						<td><?php echo $se_data['inc_toremarks']; ?></td>
						<td><?php echo $se_data['inc_headremarks']; ?></td>
						<td>
							<button type="button"  class="btn btn-info viewpdf" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" title="View Attachment"><i class="fa fa-file-pdf-o"></i></button>
							<button type="button" class="btn btn-secondary viewdats" data-dataid="<?php echo $se_data['inc_docno']; ?>" data-toggle="modal" title="View Transmittal"><i class="fa fa-list"></i></button>
						</td>
						
						<td style="white-space: nowrap;">					
							<button type="button"  class="btn btn-success enddata" data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#endIncModal" title="Endorse to Personnel"><i class="fa fa-users"></i></button>
						</td>
					</tr>
					<?php }
					
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; } ?>
				  </tbody>
				</table>	