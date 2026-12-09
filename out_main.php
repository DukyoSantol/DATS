<?php  
include_once('query/conf.php');
include 'query/function.php';

session_start();
$user_id = $_SESSION['admin_name'];
$user_div = $_SESSION['admin_division'];
$user_post = $_SESSION['admin_position'];
$user_type = $_SESSION['admin_type'];
$user_ref = $_SESSION['admin_id'];
$user_pw = $_SESSION['admin_pw'];
$user_class = $_SESSION['admin_class'];

if(!isset($_SESSION['admin_name'])){
   header('location:index.php');
}

if($user_type != "Admin"){
   header('location:inc_user.php');
}

date_default_timezone_set('Asia/Manila');
$dates = date('Y-m-d');
$date = date('Y-m-d H:i:s', time());

$doc = $doc_no_with_date = getlastID();
$docrelease = $doc_no_with_date = getReleaselastID()


 ?>  

<!DOCTYPE html>
<html>

<!--HEAD --> 
<head>

  	<meta charset="utf-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>MGB-XI</title>

	<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" rel="stylesheet" type="text/css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="css/m_emp.css">

</head>

<body class="hold-transition sidebar-mini">



     	<!--SIDEBAR -->   
		<div class="sidebar">
			<a href="https://Region11.mgb.gov.ph"><img src="image/mgbxi_logo.png" class="rounded mx-auto d-block img-fluid p-3" alt="..."></a>
			<a href="dash_main.php"><i class="fa fa-fw fa-dashboard"></i> Dashboard</a>
			<a href="inc_main.php"><i class="fa fa-fw fa-envelope-open active"></i><span class="active"> External</span></a>
				<ul class="subnav">
					<li><a href="rem_main.php"><i class="fa fa-fw fa-address-book "></i> Remarks</a></li>
					<li><a href="inc_main.php"><i class="fa fa-fw fa-download"></i> Incoming</a></li>
					<li><a href="trans_main.php"><i class="fa fa-fw fa-history"></i> History</a></li>
					<li><a href="out_main.php"><span class="active"><i class="fa fa-fw fa-upload"></i> Outgoing</span></a></li>
				</ul>
			<a href="int_main.php"><i class="fa fa-fw fa-envelope"></i> Internal</a>
                <ul class="subnav">
					<li><a href="int_main.php"><i class="fa fa-fw fa-file-text "></i> My Docs</a></li>
					<li><a href="task_main.php"><i class="fa fa-fw fa-thumb-tack"></i> My Tasks</a></li>
					<li><a href="hist_main.php"><i class="fa fa-fw fa-history"></i> History</a></li>
				</ul>

			<?php
				if($user_class == "Admin"){
					echo'<a href="emp_main.php"><i class="fa fa-fw fa-users"></i> Employee</a>';
					echo'<a href="user_main.php"><i class="fa fa-fw fa-users "></i> Users</a>';
				}		
			?>

			<a href="report_main.php"><i class="fa fa-fw fa-file"></i> Reports</a>
			<a href="act_main.php"><i class="fa fa-fw fa-key "></i> Account</span></a>
			<a href="https://forms.gle/aysHPtQfUYJRFnX6A" target="_blank"><i class="fa fa-fw fa-commenting-o "></i> Feedback</a>
			<a href="logout.php"><i class="fa fa-fw fa-sign-out "></i> Sign Out</span></a>
		</div>

		<!--HEADER CONTAINER-->
		<div class="container-fluid heads" style="height: 56px">
		 	<div class="row">
			 	<div class="col-6 mt-3">
					<body onload=display_ct();>
					<strong><span class="text-light " id='ct' ></span></strong>
				</div>
				<div class="col ">
				</div>
				<div class="col-5 mt-1">
					<div class="float-right">
						<span class="text-light mr-1 mt-1" style="font-size:20px">Hi! <i> <?php echo $user_id ?>, <?php echo $user_div ?>  </i> </span>
						<a href="act_main.php" class="btn">
							<img src="image/user.png" title="Account" style="width:40px; height: 40px;">
						</a>
					</div>
				</div>
			</div>				
		</div>


		<!--CONTAINER 2-->
		<div class="main p-1">
				<div class="container-fluid">
					<div class="container-fluid">
						<h2 class="text-secondary">RELEASED DOCUMENTS</h2>

						<!-- HEADER -->
							<div class="row m-3 text-center">
							</div>

						<!-- ADD AND SEARCH BUTTON	 -->
						<div  class="row">
						<div class="col-2">
								<button type="button" class="btn btn-lg btn-primary" data-toggle="modal" data-target="#releaseDocModal" title="Release Document" ><i class="fa fa-plus"></i></button>
							</div>
							<div class="col-1 mt-2">
									<select class="custom-select" name="f_div" id="f_div">
										<option value="">All</option>
										<option value="ORD">ORD</option>
										<option value="FAD">FAD</option>
										<option value="MMD">MMD</option>
										<option value="MSESDD">MSESDD</option>
										<option value="GD">GD</option>
										<option value="EMBEDDED">EMBEDDED</option>
										<option value="OTHERS">OTHERS</option>
									</select>
							</div>
							<div class="col-2 mt-2">
									<input type="hidden" name="f_names" id="f_names" value="<?php echo $user_id ?>">
									<input type="hidden" name="f_class" id="f_class" value="<?php echo $user_class ?>">

									<select class="custom-select" name="f_name" id="f_name">
									</select>
							</div>
							<div class="col-3 pt-2">
								<input type="text" id="search" class="form-control" placeholder="Search Now" autofocus>
							</div>
							<div class="col-2 mt-2">
									<select class="custom-select" name="n_order" id="id_order">
										<option value="rel_reldate">Date</option>
										<option value="rel_docno">Doc No</option>
										<option value="rel_incclient">Sender</option>
										<option value="rel_incsubject">Subject</option>
										<option value="rel_todiv">Division</option>
										<option value="rel_toname">Personnel</option>
										<option value="rel_signby">Signed by</option>
									</select>
							</div>
							<div class="col-1 mt-2">
									<select class="custom-select" name="n_sort" id="id_sort">
										<option value="DESC">DESC</option>
										<option value="ASC">ASC</option>
									</select>
							</div>
							<div class="col-1 mt-2">
									<select class="custom-select" name="n_lim" id="n_lim">
										<!-- <option value="10">10</option> -->
										<option value="25">25</option>
										<option value="50">50</option>
										<option value="100">100</option>
										<option value="250">250</option>
										<option value="500">500</option>
										<!-- <option value="1000">1000</option> -->
									</select>
							</div>
						</div>

						<!-- TABLE  -->
							<div class="row mt-2" id="tbl_rel">


							
						
							</div>

					</div>
				</div>
		</div>




		<html>

		<!-- RELEASE DOCUMENT MODAL -->
		<div class="modal fade" id="releaseDocModal" tabindex="-1" role="dialog" aria-labelledby="releaseDocModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="releaseDocModalTitle">RELEASE DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="releaseDoc">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="rel_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='r_ct' ></span><h4></strong>
									</div>
								</div>

								
								<div class="row">
									<div class="form-group col">
										<label><b>RELEASE DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $docrelease ?>">
										<input type="hidden" name="r_reldoc" id="r_reldoc" value="<?php echo $docrelease ?>">
									</div>
									<div class="form-group col">
										<label><b>RELEASE DATE:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $dates ?>">
									</div>
								</div>	


								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" class="form-control border-danger" name="r_addr" id="r_addr" class="form-control ">
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>SUBJECT:</b></label>
										<select class="custom-select " name="r_temp" id="r_temp">
										</select>
									</div>
								</div>	

								<div class="row">
									<div class="form-group col">
										<input type="text" class="form-control border-danger" name="r_subj" id="r_subj" class="form-control ">
									</div>
								</div>

								<hr>

								<div class="row">	
									<div class="form-group col">
										<label><b>RELEASED BY:</b></label>
										<input type="text"  class="form-control " disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="r_relby" id="r_relby" value="<?php echo $user_id ?>">
									</div>

									<div class="form-group col ">
										<label><b>SIGNED BY:</b></label>
										<select class="custom-select border-danger " name="r_signby" id="r_signby">
										</select>
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>ENDORSE TO:</b></label>
										<select class="custom-select border-danger " name="r_endto" id="r_endto">
										<option value="ORD">ORD</option>
										<option value="FAD">FAD</option>
										<option value="MMD">MMD</option>
										<option value="MSESDD">MSESDD</option>
										<option value="GD">GD</option>
										<option value="EMBEDDED">EMBEDDED</option>
										<option value="OTHERS">OTHERS</option>
										</select>
									</div>
									<div class="form-group col">
										<label><b>TRANSMITTED TO:</b></label>
										<select class="custom-select  border-danger" name="r_transto" id="r_transto">	
										</select>
										
									</div>
								</div>

								<div class="form-group">
								</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="rel_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary">RELEASE</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	



		<!-- EDIT RELEASE MODAL -->
		<div class="modal fade" id="editRelModal" tabindex="-1" role="dialog" aria-labelledby="editRelModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="editRelModalTitle">EDIT RELEASED DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="editRel">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="edit_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='r_editct' ></span><h4></strong>
									</div>
								</div>

								
								<div class="row">
									<div class="form-group col">
										<label><b>RELEASE DOCUMENT NO:</b></label>
										<input type="text" name="edit_doca" id="edit_doca"  class="form-control" disabled="yes" >
										<input type="hidden" name="edit_doc" id="edit_doc" >
									</div>
									<div class="form-group col">
										<label><b>RELEASE DATE:</b></label>
										<input type="text" name="edit_datera" id="edit_datera" class="form-control" disabled="yes" >
										<input type="hidden" name="edit_dater" id="edit_dater" >
									</div>
								</div>	


								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" class="form-control border-danger" name="edit_addr" id="edit_addr" class="form-control ">
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>SUBJECT:</b></label>
										<input type="text" class="form-control border-danger" name="edit_subj" id="edit_subj" class="form-control ">
									</div>
								</div>

								<hr>

								<div class="row">	
									<div class="form-group col">
										<label><b>RELEASED BY:</b></label>
										<input type="text"  class="form-control " disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="edit_relby" id="edit_relby" value="<?php echo $user_id ?>">
									</div>
									
									<div class="form-group col ">
										<label><b>CONFIRM PASSWORD: </b></label>
										<input type="password" name="edit_oldpw" id="edit_oldpw"  class="form-control border-danger" >
										<input type="hidden" name="edit_oldpwb" id="edit_oldpwb" value="<?php echo $user_pw ?>" >
									</div>

									<div class="form-group col ">
										<label><b>SIGNED BY:</b></label>
										<select class="custom-select border-danger " name="edit_signby" id="edit_signby">
										</select>
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>ENDORSE TO:</b></label>
										<select class="custom-select border-danger " name="edit_endto" id="edit_endto">
										<option value="ORD">ORD</option>
										<option value="FAD">FAD</option>
										<option value="MMD">MMD</option>
										<option value="MSESDD">MSESDD</option>
										<option value="GD">GD</option>
										<option value="EMBEDDED">EMBEDDED</option>
										<option value="OTHERS">OTHERS</option>
										</select>
									</div>
									<div class="form-group col">
										<label><b>TRANSMITTED TO:</b></label>
										<select class="custom-select  border-danger" name="edit_transto" id="edit_transto">	
										</select>
										
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="edit_id" id="edit_id">
								</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="edit_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary">EDIT</button>
						</div>
					</form>	
				</div>
			</div>
		</div>
		
		
		<!-- FILE UPLOAD MODAL -->
		<div class="modal fade" id="fileRelModal" tabindex="-1" role="dialog" aria-labelledby="fileRelModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-S" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="fileRelModalTitle">ATTACH DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="fileRel" >
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="file_msg"></span></strong>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>DOCUMENT NO:</b></label>
									<input type="text" name="u_att" id="u_att" class="form-control border-danger" disabled=yes >
									<input type="hidden" name="u_attDoc" id="u_attDoc" class="form-control border-danger" >
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>ATTACH FILE:</b></label>
										<input type="file" class="form-control" name="u_attfile" id="u_attfile" accept=".pdf" required>
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="datavalfile" id="datavalfile">
								</div>

						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="file_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary" id="sub_attach">ATTACH</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	


		<!-- ADJUST QR MODAL -->
		<div class="modal fade" id="adjustQRModal" tabindex="-1" role="dialog" aria-labelledby="adjustQRModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-s" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="adjustQRModalTitle">ADJUST QR CODE</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="adjustQR">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="qr_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>LEFT-MARGIN:</b></label>
										<input type="number"  class="form-control" name="qr_height" id="qr_height" value="175">
									</div>
									<div class="form-group col-6">
										<label><b>TOP-MARGIN:</b></label>
										<input type="number"  class="form-control" name="qr_width" id="qr_width" value="38">
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="datavalrel" id="rel_id">
									<input type="hidden" name="r_attach" id="r_attach">
									<input type="hidden" name="dataval_rtime" id="dataval_rtime">
								</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="qr_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary">ADJUST</button>
						</div>
					</form>	
				</div>
			</div>
		</div>		
	
		<!--CANCEL RELEASE  MODAL -->
		<div class="modal fade" id="cancelRelModal" tabindex="-1" role="dialog" aria-labelledby="cancelRelModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="cancelRelModalTitle">CANCEL DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="canDoc">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="cancel_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='c_recdate' ></span><h4></strong>
									</div>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" name="c_doca" id="c_doca" disabled="yes" >
										<input type="hidden" name="c_doc" id="c_doc" >
									</div>
									<div class="form-group col-6">
										<label><b>DATE RELEASED:</b></label>
										<input type="text"  class="form-control" name="c_datera" id="c_datera" disabled="yes" >
										<input type="hidden" name="c_dater" id="c_dater" >
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>REFERENCE:</b></label>
										<input type="text" name="c_ref" id="c_ref" class="form-control " disabled="yes">
										<input type="hidden" name="c_refdoc" id="c_refdoc" >
										<input type="hidden" name="c_refdate" id="c_refdate" >
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" name="c_addra" id="c_addra" class="form-control " disabled="yes">
										<input type="hidden" name="c_addr" id="c_addr" >
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>SUBJECT:</b></label>
										<input type="text" name="c_subja" id="c_subja" class="form-control " disabled="yes">
										<input type="hidden" name="c_subj" id="c_subj" >
									</div>
								</div>

								<hr>
								
								<div class="row">	
									<div class="form-group col">
										<label><b>CANCELLED BY:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="c_canby" id="c_canby" value="<?php echo $user_id ?>">
									</div>
									<div class="form-group col ">
										<label><b>CONFIRM PASSWORD: </b></label>
										<input type="password" name="c_oldpw" id="c_oldpw"  class="form-control border-danger" >
										<input type="hidden" name="c_oldpwb" id="c_oldpwb" value="<?php echo $user_pw ?>" >
									</div>
								</div>
					
								<div class="row">
									<div class="form-group col">
										<label><b>REMARKS:</b></label>	
										<input type="text"  class="form-control border-danger" name="c_remarks" id="c_remarks" >
									</div>	
								</div>	

								<div class="form-group">
									<input type="hidden" name="c_id" id="c_id">
									<input type="hidden" name="c_itime" id="c_itime">
									<input type="hidden" name="c_attach" id="c_attach">
								</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="can_close">Close</button>
							<button type="submit" class="btn btn-primary">Submit</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	
	
	
		<script src="https://code.jquery.com/jquery-3.3.1.min.js" type="text/javascript"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" type="text/javascript"></script>


		<script type="text/javascript">

					function display_c(){
						var refresh=1000; // Refresh rate in milli seconds
						mytime=setTimeout('display_ct()',refresh)
					}

					function display_ct() {
						var x = new Date()
						document.getElementById('ct').innerHTML = x;
						document.getElementById('r_ct').innerHTML = x;
						document.getElementById('c_recdate').innerHTML = x;
						document.getElementById('r_editct').innerHTML = x;
						display_c();
					}

					function idle_timer(){
						//Milliseconds 60000 = 1 Minute
						var timeoutDuration = 3600000;
						var startTime = new Date().getTime();

						document.addEventListener('mousemove', resetTimer);
						document.addEventListener('keydown', resetTimer);

						function resetTimer() {
						startTime = new Date().getTime();
						}

						setInterval(function() {
						var currentTime = new Date().getTime();
						var elapsedTime = currentTime - startTime;
						
						if (elapsedTime > timeoutDuration) {
							window.location.href = 'logout.php';
						}
						}, 1000);
					}


			$(document).ready(function(){
				
					idle_timer();	

					// SHOW RELEASE TABLE		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

					$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});


					// SHOW FILTER DROPDOWN DIVISION PERSONNEL
						f_div = $('#f_div').val();
						f_names = $('#f_names').val();
						f_class = $('#f_class').val();
							$.ajax({
							type: 'POST',
							url: 'query/select_names.php', 
							data: { f_div: f_div, f_names: f_names, f_class: f_class},
							success: function(data) {
								$('#f_name').html(data);
							}
						});

					// SHOW RELEASE DROPDOWN DIVISION PERSONNEL
						r_endtodiv = $('#r_endto').val();
						r_endtoclass = "";
							$.ajax({
							type: 'POST',
							url: 'query/select_division.php', 
							data: { e_endtodiv: r_endtodiv, e_endtoclass: r_endtoclass},
							success: function(data) {
								$('#r_transto').html(data);
							}
					});	

					// SHOW DROPDOWN HEADS
						r_signby = $('#r_signby').val();
							$.ajax({
							type: 'POST',
							url: 'query/select_heads.php', 
							data: { r_signby: r_signby },
							success: function(data) {
								$('#r_signby').html(data);
							}
					});	
					
					// SHOW EDIT RELEASE DROPDOWN DIVISION PERSONNEL
					r_endtodiv = $('#edit_endto').val();
						r_endtoclass = "";
							$.ajax({
							type: 'POST',
							url: 'query/select_division.php', 
							data: { e_endtodiv: r_endtodiv, e_endtoclass: r_endtoclass},
							success: function(data) {
								$('#edit_transto').html(data);
							}
					});	

					// SHOW EDIT DROPDOWN HEADS
						r_signby = $('#edit_signby').val();
							$.ajax({
							type: 'POST',
							url: 'query/select_heads.php', 
							data: { r_signby: r_signby },
							success: function(data) {
								$('#edit_signby').html(data);
							}
					});	
					
					// SHOW DROPDOWN TEMP
						r_temp = $('#r_temp').val();
							$.ajax({
							type: 'POST',
							url: 'query/select_temp.php', 
							data: { r_temp: r_temp },
							success: function(data) {
								$('#r_temp').html(data);
							}
					});					

					// FILTER NAME RELEASE TABLE	
					$('#f_name').on("click", function (){		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();
						
						$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					
					});	

					// FILTER DIV RELEASE TABLE	
					$('#f_div').on("click", function (){		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						f_names = $('#f_names').val();
						f_class = $('#f_class').val();
							$.ajax({
							type: 'POST',
							url: 'query/select_names.php', 
							data: { f_div: f_div, f_names: f_names, f_class: f_class},
							success: function(data) {
								$('#f_name').html(data);
							}
						});

						$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH RELEASE TABLE	
					$('#search').keyup(function (){		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH ORDER RELEASE TABLE	
					$('#id_order').on("click", function (){		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH SORT RELEASE TABLE	
					$('#id_sort').on("click", function (){		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH LIM TRANSACTION TABLE	
					$('#n_lim').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SELECT RELEASE DIVISION PERSONNEL	
					$('#r_endto').on("click", function (){
						r_endtodiv = $('#r_endto').val();
						r_endtoclass = "";
							$.ajax({
							type: 'POST',
							url: 'query/select_division.php', 
							data: { e_endtodiv: r_endtodiv, e_endtoclass: r_endtoclass},
							success: function(data) {
								$('#r_transto').html(data);
							}
							});
					});


					// SELECT EDIT RELEASE DIVISION PERSONNEL	
					$('#edit_endto').on("click", function (){
						r_endtodiv = $('#edit_endto').val();
						r_endtoclass = "";
							$.ajax({
							type: 'POST',
							url: 'query/select_division.php', 
							data: { e_endtodiv: r_endtodiv, e_endtoclass: r_endtoclass},
							success: function(data) {
								$('#edit_transto').html(data);
							}
							});
					});

					// REMARKS TEMP 	
					$('#r_temp').on("click", function (){
						sub_val=$('#r_temp').val();
						$('#r_subj').val(sub_val);
					});						
					

					// SELECT REL TO ATTACH FILE
					$(document).on("click", "button.uploadfile", function(){
							$('#file_msg').text("");
							var check_id = $(this).data('dataid');
							var check_att = $(this).data('data_attach');

							if(check_att !=""){
								alert('IMPORTANT: There is already a document uploaded!');
							}
							$.getJSON("query/rel_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){
									// document.getElementById("sub_attach").disabled = true;
									$('#u_att').val(json.reldocno);
									$('#u_attDoc').val(json.reldocno);
									$('#datavalfile').val(check_id);
									console.log(json.msg);
									console.log(check_id);
									
								}
								else{
									console.log(json.msg);
									console.log("Failed");
								}
							});
					});


					// INSERT - ADD RELEASE
						$('#releaseDoc').on("submit", function(e){
						e.preventDefault();
						$.ajax({

							type:'POST',
							url:'query/rel_add2.php',
							data:$(this).serialize(),
							success:function(vardata){

								var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_rel').load('query/rel_select.php');
										$('#releaseDoc').trigger('reset');
										$('#rel_cancel').trigger('click');

										alert('Released Document successfully Recorded!');
										location.reload();
									}
									else if(json.status == 102 || json.status == 103 || json.status == 104 || json.status == 105 || json.status == 401){
										$('#rel_msg').text(json.msg);
										console.log(json.msg);
									}else{
										console.log(json.msg);
									}
							}
						});
					});

					// SELECT REL TO EDIT DOC
					$(document).on("click", ".btn-link", function(){
							$('#edit_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/rel_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){

									$('#edit_doca').val(json.reldocno);
									$('#edit_doc').val(json.reldocno);
									$('#edit_datera').val(json.reldate);
									$('#edit_dater').val(json.reldate);
									$('#edit_addr').val(json.incclient);
									$('#edit_subj').val(json.incsubject);
									$('#edit_id').val(check_id);

									console.log(json.msg);
									console.log(check_id);
										
								}
								else{
									console.log(json.msg);
									console.log("Falied");
								}
							});
					});

					//SUBMIT EDIT 
					$('#editRel').on("submit", function(e){
							e.preventDefault();

							$.ajax({
								type:'POST',
								url:'query/rel_update2.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_rel').load('query/rel_select.php');
										$('#editRel').trigger('reset');
										$('#edit_cancel').trigger('click');
										location.reload();
										alert("Released Document has been Edited!");

									}
									else if(json.status == 102 || json.status == 103 || json.status == 104 || json.status == 108 || json.status == 109){
										$('#edit_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});

					// ATTACH FILE REL
					$('#fileRel').on('submit', function(e) {
						e.preventDefault();
						var form=document.getElementById('fileRel');
						var fdata=new FormData(form); 
						$.ajax({
							type: "POST",
							url: 'upload_pdf_rel.php',
							data: fdata,
							contentType: false,
							cache: false,
							processData:false,
							success: function(result)
							{ 
								if(result =>1)
								{
									alert('Document Uploaded');
									$('#tbl_rel').load('query/rel_select.php');
									$('#fileRel').trigger('reset');
									$('#file_cancel').trigger('click');
									
									location.reload();
								}else{
									alert('Attachment Failed!');
								}
							}
						});
					});

					// SELECT REL TO CANCEL
					$(document).on("click", "button.canceldoc", function(){
							$('#cancel_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/rel_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){

									$('#c_doca').val(json.reldocno);
									$('#c_doc').val(json.reldocno);
									$('#c_datera').val(json.reldate);
									$('#c_dater').val(json.reldate);
									$('#c_ref').val(json.incref);
									$('#c_refdoc').val(json.incdocno);
									$('#c_refdate').val(json.incdate);
									$('#c_addra').val(json.incclient);
									$('#c_addr').val(json.incclient);
									$('#c_subja').val(json.incsubject);
									$('#c_subj').val(json.incsubject);
									$('#c_attach').val(json.attach);
									$('#c_id').val(check_id);

									console.log(json.msg);
									console.log(check_id);
										
								}
								else{
									console.log(json.msg);
									console.log("Failed");
								}
							});
					});

					//SUBMIT CANCEL
					$('#canDoc').on("submit", function(e){
							e.preventDefault();

							$.ajax({
								type:'POST',
								url:'query/cancel_addrel.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_rel').load('query/rel_select.php');
										$('#canDoc').trigger('reset');
										$('#can_close').trigger('click');
										location.reload();
										alert("Released Document has been Cancelled!");

									}
									else if(json.status == 102 || json.status == 103 || json.status == 104 || json.status == 108 || json.status == 109){
										$('#cancel_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});

                    // ADJUST THE QR CODE HEIGHT AND WIDTH
					$('#adjustQR').on('submit', function(e) {
						e.preventDefault();
                        qr_height=$('#qr_height').val();
                        qr_width=$('#qr_width').val();

						window.open('view_qrcode.php?dats_Val='+pdf_Dats+'&qr_h='+qr_height+'&qr_w='+qr_width);


					});

					// SELECT INC TO VIEW PDF
					$(document).on("click", "button.viewpdf", function(){
						pdf_Doc= this.dataset.data_attach;
						pdf_type= "Released";

						if(pdf_Doc !=""){
						window.open('view_pdf.php?pdf_Val='+pdf_Doc+'&pdf_type='+pdf_type);
						}else{
									alert('No attachment found!\nPlease attach document!');
						}
						
					});

					
					// SELECT REL TO VIEW QR
					$(document).on("click", "button.viewqr", function(){
						pdf_Dats= this.dataset.dataid;
						
					});
					

					// SELECT INC TO VIEW DATS
					$(document).on("click", "button.viewdats", function(){
						pdf_Dats= this.dataset.dataid;

						window.open('view_datsRel.php?dats_Val='+pdf_Dats);
						
					});

					



			});	


		</script>	


</body>


</html>








