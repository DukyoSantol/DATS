<?php

include_once('config.php');
include_once('function.php');
$user_fun = new Userfunction();
$counter = 1;

$getEditValue = getEdit();
$getCancelValue = getCancel();
$getUploadValue = getUpload();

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

	$match_field['rel_docno'] = $searchVal;
	$match_field['rel_incdocno'] = $searchVal;
	$match_field['rel_reldate'] = $searchVal;
	$match_field['rel_incclient'] = $searchVal;
	$match_field['rel_incsubject'] = $searchVal;
	$match_field['rel_relname'] = $searchVal;
	$match_field['rel_todiv'] = $searchVal;
	$match_field['rel_toname'] = $searchVal;
	$match_field['rel_signby'] = $searchVal;
	$match_field['rel_attach'] = $searchVal;
	$match_field['rel_status'] = $searchVal;

	$select = $user_fun->searchRel("tbl_release", $match_field, "OR", $f_div, $f_name, $searchOrder, $searchSort, $searchLim);

}
else{
	$orderr = "rel_id";
	$sortt = "DESC";
	$select = $user_fun->select("tbl_release", $orderr, $sortt);

}


?>

				<table class="table table-striped" style="vertical-align: middle; text-align: center;">
				  <thead class="thead-dark">
                    <tr>
						<th scope="col"></th>
						<th scope="col">#</th>
						<th scope="col">REF NO</th>
						<th scope="col">DATE RELEASED</th>
					  	<th scope="col">CLIENT</th>
						<th scope="col">SUBJECT</th>
						<th colspan="2">ENDORSED TO</th>
						<th scope="col">REMARKS</th>
						<th scope="col">STATUS</th>
						<!-- <th scope="col">SIGN BY</th> -->
						<th scope="col">ATTACHMENT </th>
						<th colspan="2">ACTION </th>
					</tr>
				  </thead>
				  <tbody>
				  	<?php if($select){ foreach($select as $se_data){ ?>
					<tr>
						<th>
						  <?php
								$date_canA = $se_data['rel_reldate'];
								$time_canSec = strtotime($date_canA);
								$time_canB = time();
								// $time_canlock = 3 * 24 * 60 * 60;
								$time_canlock = $getCancelValue * 24 * 60 * 60;

								if ($time_canB < ($time_canSec + $time_canlock) && $se_data['rel_status'] != "Cancelled") { ?>
								<button type="button"  class="btn btn-light canceldoc" data-dataid="<?php echo $se_data['rel_id']; ?>"  data-data_attach="<?php echo $se_data['rel_attach']; ?>"  data-toggle="modal" data-target="#cancelRelModal" title="Cancel Document"><i class="fa fa-times-circle"></i></button>	
						<?php } ?>

						</th>
						<th scope="row"><?php echo $counter; $counter++; ?></th>

						<td>
						  <?php
								$date_editA = $se_data['rel_reldate'];
								$time_editSec = strtotime($date_editA);
								$time_editB = time();
								// $time_editlock = 3 * 24 * 60 * 60;
								$time_editlock = $getEditValue * 24 * 60 * 60;

								if ($time_editB < ($time_editSec + $time_editlock)) { ?>
						 			<a href="#" class="btn btn-link" data-dataid="<?php echo $se_data['rel_id']; ?>" data-data_attach="<?php echo $se_data['rel_attach']; ?>" data-toggle="modal" data-target="#editRelModal"><?php echo $se_data['rel_docno']; ?></a>	

								<?php } else { ?>

									<?php echo $se_data['rel_docno']; ?>

								<?php } ?>
						</td>
						
						<!-- <td><?php echo $se_data['rel_docno']; ?></td> -->
					  	<td><?php echo $se_data['rel_reldate']; ?></td>
						<td><?php echo $se_data['rel_incclient']; ?></td>
						<td><?php echo $se_data['rel_incsubject']; ?></td>
						<td><?php echo $se_data['rel_todiv']; ?></td>
						<td><?php echo $se_data['rel_toname']; ?></td>
						<!-- <td><?php echo $se_data['rel_signby']; ?></td> -->
						<td><?php echo $se_data['rel_remarks']; ?></td>

						<td>
						<?php 
							if ($se_data['rel_status'] == "Cancelled"){
						?>
							<i class="fa fa-warning fa-lg"></i>
						<?php } ?>	

						<?php echo $se_data['rel_status']; ?></td>

						<td style="white-space: nowrap;">
							<button type="button" class="btn btn-success viewqr" data-dataid="<?php echo $se_data['rel_docno']; ?>" data-toggle="modal" data-target="#adjustQRModal" title="Print QR Code"><i class="fa fa-lg fa-qrcode"></i></button>
						
						<?php 
							if ($se_data['rel_attach'] == ""){
						?>
							<button type="button"  class="btn btn-outline-dark viewpdf" data-data_attach="<?php echo $se_data['rel_attach']; ?>" data-toggle="modal" title="No Attachment Yet"><i class="fa fa-file-pdf-o"></i></button>		
						
						<?php } else{ ?>	
							<button type="button"  class="btn btn-info viewpdf" data-data_attach="<?php echo $se_data['rel_attach']; ?>" data-toggle="modal" title="View Attachment"><i class="fa fa-file-pdf-o"></i></button>	
						
						<?php } ?>

							<button type="button" class="btn btn-secondary viewdats" data-dataid="<?php echo $se_data['rel_docno']; ?>" data-toggle="modal" title="View Transmittal"><i class="fa fa-list"></i></button>
						</td>

						<td>
						<?php
								$date_A = $se_data['rel_reldate'];
								$time_sec = strtotime($date_A);
								$time_B = time();
								// $time_lock = 3 * 24 * 60 * 60;
								$time_lock = $getUploadValue * 24 * 60 * 60;

								if ($time_B < ($time_sec + $time_lock)) { ?>
									<button type="button" class="btn btn-warning uploadfile" data-dataid="<?php echo $se_data['rel_id']; ?>" data-data_attach="<?php echo $se_data['rel_attach']; ?>" data-toggle="modal" data-target="#fileRelModal" title="Attach the Document"><i class="fa fa-download"></i></button>
									
							<?php } else { ?>
								<button type="button" class="btn btn-outline-warning uploadfile" disabled=yes data-dataid="<?php echo $se_data['rel_id']; ?>" data-data_attach="<?php echo $se_data['rel_attach']; ?>" data-toggle="modal" data-target="#fileRelModal" title="Attach the Document"><i class="fa fa-download"></i></button>
															
							<?php } ?>

									
						</td>
					</tr>
					<?php }
					
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; } ?>
				  </tbody>
				</table>	