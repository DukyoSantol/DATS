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

	$match_field['inc_docno'] = $searchVal;
	$match_field['inc_date'] = $searchVal;
	$match_field['inc_sender'] = $searchVal;
	$match_field['inc_subject'] = $searchVal;
	$match_field['inc_byname'] = $searchVal;
	$match_field['inc_toname'] = $searchVal;
	$match_field['inc_toremarks'] = $searchVal;
	$match_field['inc_status'] = $searchVal;

	$select = $user_fun->searchInc("tbl_incoming", $match_field, "OR", $f_div, $f_name, $searchOrder, $searchSort, $searchLim);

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
					  	<th scope="col"></th>
					  	<th scope="col">#</th>
					  	<th scope="col">DOC NO</th>
						<th scope="col">DATE</th>
					  	<th scope="col">SENDER</th>
						<th scope="col">SUBJECT</th>
						<th colspan="2">TRANSMITTED TO</th>
						<th scope="col">REMARKS</th>
						<th scope="col">ATTACHMENT</th>
						<th scope="col">ACTION</th>
					</tr>
				  </thead>
				  <tbody>
				  	<?php if($select){ foreach($select as $se_data){ ?>
					<tr>
					  	<td>
						  <?php
								$date_canA = $se_data['inc_date'];
								$time_canSec = strtotime($date_canA);
								$time_canB = time();
								// $time_canlock = 3 * 24 * 60 * 60;
								$time_canlock = $getCancelValue * 24 * 60 * 60;

								if ($time_canB < ($time_canSec + $time_canlock) && $se_data['inc_status'] != "Cancelled") { ?>
						 			 <button type="button"  class="btn btn-light canceldoc" data-dataid="<?php echo $se_data['inc_id']; ?>"  data-data_attach="<?php echo $se_data['inc_attach']; ?>"  data-toggle="modal" data-target="#cancelDocModal" title="Cancel Document"><i class="fa fa-times-circle"></i></button>	
						  <?php } ?>

						</td>

					  	<th scope="row"><?php echo $counter; $counter++;?></th>
						
						<td>
						  <?php
								$date_editA = $se_data['inc_date'];
								$time_editSec = strtotime($date_editA);
								$time_editB = time();
								// $time_editlock = 3 * 24 * 60 * 60;
								$time_editlock = $getEditValue * 24 * 60 * 60;

								if ($time_editB < ($time_editSec + $time_editlock)) { ?>
						 			<a href="#" class="btn btn-link" data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#editIncModal"><?php echo $se_data['inc_docno']; ?></a>	

								<?php } else { ?>

									<?php echo $se_data['inc_docno']; ?>

								<?php } ?></td>

					  	<td><?php echo $se_data['inc_date']; ?></td>
						<td><?php echo $se_data['inc_sender']; ?></td>
						<td><?php echo $se_data['inc_subject']; ?></td>
						<td><?php echo $se_data['inc_transdiv']; ?></td>
						<td><?php echo $se_data['inc_toname']; ?></td>
						<td>
							<?php 
									if ($se_data['inc_status'] == "Released"){
								?>
									<i class="fa fa-flag fa-lg text-danger"></i>
								<?php
									}elseif ($se_data['inc_status'] == "Cancelled"){
								?>
									<i class="fa fa-warning fa-lg text-warning"></i>
								<?php
									}elseif ($se_data['inc_status'] == "Completed"){
								?>
									<i class="fa fa-check-circle fa-lg text-success"></i>
								<?php
									}
								?><?php echo $se_data['inc_tocomments']; ?>
						</td>

						<td>
						<?php 
							if ($se_data['inc_attach'] == ""){
						?>
							<button type="button"  class="btn btn-outline-dark viewpdf" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" title="No Attachment Yet"><i class="fa fa-file-pdf-o"></i></button>		
						
						<?php } else{ ?>	
							<button type="button"  class="btn btn-info viewpdf" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" title="View Attachment"><i class="fa fa-file-pdf-o"></i></button>
						
						<?php } ?>

							<button type="button" class="btn btn-secondary viewdats" data-dataid="<?php echo $se_data['inc_docno']; ?>" data-toggle="modal" title="View Transmittal"><i class="fa fa-list"></i></button>
						</td>
						
						<td style="white-space: nowrap;">

							<button  type="button"  class="btn btn-success enddata" data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#endIncModal" title="Endorse to Personnel"><i class="fa fa-users"></i></button>
							<?php
								$date_A = $se_data['inc_date'];
								$time_sec = strtotime($date_A);
								$time_B = time();
								// $time_lock = 3 * 24 * 60 * 60;
								$time_lock = $getUploadValue * 24 * 60 * 60;

								if ($time_B < ($time_sec + $time_lock)) { ?>

									<button  type="button" class="btn btn-warning editdata" data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#fileIncModal" title="Attach the Document"><i class="fa fa-download"></i></button>							
									
							<?php } else { ?>
								
								<button  type="button" class="btn btn-outline-warning editdata" disabled=yes data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#fileIncModal" title="Attach Button Locked"><i class="fa fa-download"></i></button>							
							<?php } ?>
								
							<?php if($se_data['inc_status'] == "Acted" || $se_data['inc_status'] == "Released"){ ?>
							
								<button  type="button" class="btn btn-danger releasedata" data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#releaseIncModal" title="Release the Document"><i class="fa fa-flag"></i></button>
						
							<?php }else{ ?>

								<button  type="button" class="btn btn-outline-danger releasedata" disabled=yes data-dataid="<?php echo $se_data['inc_id']; ?>" data-data_attach="<?php echo $se_data['inc_attach']; ?>" data-toggle="modal" data-target="#releaseIncModal" title="Release the Document"><i class="fa fa-flag"></i></button>
							<?php } ?>

						</td>
					</tr>
					<?php }
					
					echo "<tr><td colspan='12'>Nothing Follows</td></tr>";
				
				}else{ echo "<tr><td colspan='12'><h2>No Result Found</h2></td></tr>"; } ?>
				  </tbody>
				</table>	