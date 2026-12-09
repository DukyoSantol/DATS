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
					<li><a href="inc_main.php"><span class="active"><i class="fa fa-fw fa-download"></i> Incoming</span></a></li>
					<li><a href="trans_main.php"><i class="fa fa-fw fa-history"></i> History</a></li>
					<li><a href="out_main.php"><i class="fa fa-fw fa-upload"></i> Outgoing</a></li>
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
						<h2 class="text-secondary">RECEIVED DOCUMENTS</h2>

						<!-- HEADER -->
							<div class="row m-3 text-center">
							</div>

						<!-- ADD AND SEARCH BUTTON	 -->
						<div  class="row">
							<div class="col-2">
								<button type="button" class="btn btn-lg btn-primary" data-toggle="modal" data-target="#addIncModal" title="Add Incoming Document" ><i class="fa fa-plus"></i></button>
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
										<option value="inc_date">Date</option>
										<option value="inc_docno">Doc No</option>
										<option value="inc_sender">Sender</option>
										<option value="inc_subject">Subject</option>
										<option value="inc_transdiv">Division</option>
										<option value="inc_toname">Name</option>
										<option value="inc_status">Status</option>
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
							<div class="row mt-2" id="tbl_inc">


							
						
							</div>

					</div>
				</div>
		</div>

		<html>




		<!-- ADD INCOMING MODAL -->
		<div class="modal fade" id="addIncModal" tabindex="-1" role="dialog" aria-labelledby="addIncModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="addIncModalTitle">RECEIVE DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="addInc">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="inc_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='i_recdate' ></span><h4></strong>
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $doc ?>">
										<input type="hidden" name="i_doc" id="i_doc" value="<?php echo $doc ?>">
									</div>
									<div class="form-group col">
										<label><b>RECEIVED BY:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="i_recby" id="i_recby" class="form-control"  value="<?php echo $user_id ?>">
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>SENDER:</b></label>
										<input type="text" name="i_sender" id="i_sender" class="form-control  border-danger">
									</div>
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" name="i_addr" id="i_addr" class="form-control ">
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>SUBJECT:</b></label>
										<select class="custom-select" name="i_temp" id="i_temp">
										</select>
									</div>
								</div>	

								<div class="row">
									<div class="form-group col">
										<input type="text" name="i_subj" id="i_subj" class="form-control border-danger">
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>ENDORSE TO:</b></label>
										<select class="custom-select " name="i_endto" id="i_endto">
										<option value="ORD">ORD</option>
										<option value="FAD">FAD</option>
										<option value="MMD">MMD</option>
										<option value="MSESDD">MSESDD</option>
										<option value="GD">GD</option>
										</select>
									</div>

									<div class="form-group col ">
										<label><b>ENDORSED TO:</b></label>
										<select class="custom-select border-danger " name="i_heads" id="i_heads">
										</select>
									</div>
								</div>
								
								<div class="row">
									<div class="form-group col">
										<label><b>REMARKS:</b></label>
										<select class="custom-select " name="i_remarka" id="i_remarka">
										<option value="For Director's Remarks">For Director's Remarks</option>
										<option value="For Remarks">For Remarks</option>
										<option value="For Approriate Action">For Approriate Action</option>
										<option value="For Compliance">For Compliance</option>
										<option value="Please Verify">Please Verify</option>
										<option value="For Review/Comments">For Review/Comments</option>
										<option value="For Your Information">For Your Information</option>
										<option value="For Reference / File">For Reference / File</option>
										<option value="For Dissemination">For Dissemination</option>
										<option value="Please Attend">Please Attend</option>
										</select>
									</div>
								</div>
								
								<div class="row">
									<div class="form-group col">	
										<input type="text"  class="form-control border-danger" name="i_remarks" id="i_remarks">
									</div>	
								</div>	
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="close_click">Cancel</button>
							<button type="submit" class="btn btn-primary">RECEIVE</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	


		<!-- END INCOMING MODAL -->
		<div class="modal fade" id="endIncModal" tabindex="-1" role="dialog" aria-labelledby="endIncModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="endIncModalTitle">ENDORSE DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="endInc">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="end_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='e_recdate' ></span><h4></strong>
									</div>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" name="e_doca" id="e_doca" disabled="yes" >
										<input type="hidden" name="e_doc" id="e_doc" >
									</div>
									<div class="form-group col-6">
										<label><b>DATE RECEIVED:</b></label>
										<input type="text"  class="form-control" name="e_datera" id="e_datera" disabled="yes" >
										<input type="hidden" name="e_dater" id="e_dater" >
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>SENDER:</b></label>
										<input type="text" name="e_sendera" id="e_sendera" class="form-control " disabled="yes">
										<input type="hidden" name="e_sender" id="e_sender" >
									</div>
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" name="e_addra" id="e_addra" class="form-control " disabled="yes">
										<input type="hidden" name="e_addr" id="e_addr" >
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>SUBJECT:</b></label>
										<input type="text" name="e_subja" id="e_subja" class="form-control " disabled="yes">
										<input type="hidden" name="e_subj" id="e_subj" >
									</div>
								</div>

								<hr>
								
								<div class="row">	
									<div class="form-group col">
										<label><b>TRANSMITTED BY:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="e_endby" id="e_endby" value="<?php echo $user_id ?>">
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>ENDORSE TO:</b></label>
										<select class="custom-select border-danger " name="e_endto" id="e_endto">
										<option value="ORD">ORD</option>
										<option value="FAD">FAD</option>
										<option value="MMD">MMD</option>
										<option value="MSESDD">MSESDD</option>
										<option value="GD">GD</option>
										<option value="EMBEDDED">EMBEDDED</option>
										<option value="OTHERS">OTHERS</option>
										</select>
										<input type="hidden" name="e_comp" id="e_comp" value="<?php echo $user_div ?>">
									</div>
									<div class="form-group col">
										<label><b>TRANSMITTED TO:</b></label>
										<select class="custom-select  border-danger" name="e_transto" id="e_transto">	
										</select>
										
									</div>
								</div>
								
								<div class="row">
									<div class="form-group col">
										<label><b>COMMENTS:</b></label>
										<select class="custom-select " name="e_remarka" id="e_remarka">
										<option value="For Appropriate Action">For Appropriate Action</option>
										<option value="For Compliance">For Compliance</option>
										<option value="Please Verify">Please Verify</option>
										<option value="For Review/Comments">For Review/Comments</option>
										<option value="For Your Information">For Your Information</option>
										<option value="For Reference / File">For Reference / File</option>
										<option value="For Dissemination">For Dissemination</option>
										<option value="For Evaluation">For Evaluation</option>
										<option value="Please Attend">Please Attend</option>
										<option value="Acted-For Release">Acted-For Release</option>
										<option value="Signed-For Release">Signed-For Release</option>
										<option value="Hold">Hold</option>
										</select>
									</div>
								</div>
					
								<div class="row">
									<div class="form-group col">	
										<input type="text"  class="form-control border-danger" name="e_remarks" id="e_remarks" >
									</div>	
								</div>	

								<div class="form-group">
									<input type="hidden" name="datavalid" id="datavalid">
									<input type="hidden" name="datavaltime" id="datavaltime">
									<input type="hidden" name="e_attach" id="e_attach">
								</div>
						</div>

						<div class="modal-footer">
							<div class="container">
								<div class="row">
									<div class="col">	
										<div class="float-left ">
											<button type="button" class="btn btn-success " data-dismiss="modal" id="end_comp">COMPLETED</button>
										</div>
										<div class="float-right">
											<button type="button" class="btn btn-warning" data-dismiss="modal" id="end_cancel">CANCEL</button>
											<button type="submit" class="btn btn-primary">ENDORSE</button>
										</div>
									</div>	
								</div>
							</div>	
						</div>
					</form>	
				</div>
			</div>
		</div>	

		<!-- RELEASE INCOMING MODAL -->
		<div class="modal fade" id="releaseIncModal" tabindex="-1" role="dialog" aria-labelledby="releaseIncModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="releaseIncModalTitle">RELEASE DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="releaseInc">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="rel_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='r_recdate' ></span><h4></strong>
									</div>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>RECEIVED DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" name="r_doca" id="r_doca" disabled="yes" >
										<input type="hidden" name="r_doc" id="r_doc" >
									</div>
									<div class="form-group col-6">
										<label><b>DATE RECEIVED:</b></label>
										<input type="text"  class="form-control" name="r_datea" id="r_datea" disabled="yes" >
										<input type="hidden" name="r_date" id="r_date" >
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>SENDER:</b></label>
										<input type="text" name="r_sendera" id="r_sendera" class="form-control " disabled="yes">
										<input type="hidden" name="r_sender" id="r_sender" >
									</div>
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" name="r_addra" id="r_addra" class="form-control " disabled="yes">
										<input type="hidden" name="r_addr" id="r_addr" >
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>SUBJECT:</b></label>
										<input type="text" name="r_subja" id="r_subja" class="form-control " disabled="yes">
										<input type="hidden" name="r_subj" id="r_subj" >
									</div>
								</div>

								<hr>
								
								
								<div class="row">
									<div class="form-group col">
										<label><b>RELEASE DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $docrelease ?>">
										<input type="hidden" name="r_reldoc" id="r_reldoc" value="<?php echo $docrelease ?>">
									</div>
									<div class="form-group col">
										<label><b>RELEASE DATE:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $dates ?>">
										<input type="hidden" name="r_rdate" id="r_rdate" value="<?php echo $dates ?>" >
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

								<div class="row">	
									<div class="form-group col">
										<label><b>RELEASED BY:</b></label>
										<input type="text"  class="form-control" disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="r_relby" id="r_relby" value="<?php echo $user_id ?>">
									</div>

									<div class="form-group col ">
										<label><b>SIGNED BY:</b></label>
										<select class="custom-select border-danger " name="r_signby" id="r_signby">
										</select>
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="datavalrel" id="rel_id">
									<input type="hidden" name="r_attach" id="r_attach">
									<input type="hidden" name="dataval_rtime" id="dataval_rtime">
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

		<!-- FILE INCOMING MODAL -->
		<div class="modal fade" id="fileIncModal" tabindex="-1" role="dialog" aria-labelledby="fileIncModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-S" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="fileIncModalTitle">ATTACH DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="fileInc" >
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
									<input type="hidden" name="dataval" id="upd_7">
								</div>

						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="up_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary" id="sub_attach">ATTACH</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	


		<!-- EDIT INCOMING MODAL -->
		<div class="modal fade" id="editIncModal" tabindex="-1" role="dialog" aria-labelledby="editIncModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="editIncModalTitle">EDIT INCOMING DOCUMENT</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="editInc">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="edit_msg"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DATE - TIME:</b></label><br>
										<body onload=display_rect();>
										<strong><h4><span class="text-info" id='edit_recdate' ></span><h4></strong>
									</div>
								</div>
								<div class="row">
									<div class="form-group col">
										<label><b>DOCUMENT NO:</b></label>
										<input type="text"  class="form-control" name="edit_doca" id="edit_doca" disabled="yes" >
										<input type="hidden" name="edit_doc" id="edit_doc" >
									</div>
									<div class="form-group col-6">
										<label><b>DATE RECEIVED:</b></label>
										<input type="text"  class="form-control" name="edit_datera" id="edit_datera" disabled="yes" >
										<input type="hidden" name="edit_dater" id="edit_dater" >
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>SENDER:</b></label>
										<input type="text" name="edit_sender" id="edit_sender" class="form-control border-danger"  >
									</div>
									<div class="form-group col">
										<label><b>ADDRESSEE:</b></label>
										<input type="text" name="edit_addr" id="edit_addr" class="form-control "  >
									</div>
								</div>

								<div class="row">
									<div class="form-group col ">
										<label><b>SUBJECT:</b></label>
										<select class="custom-select" name="edit_temp" id="edit_temp">
										</select>
									</div>
								</div>	

								<div class="row">
									<div class="form-group col">
										<label><b>SUBJECT:</b></label>
										<input type="text" name="edit_subj" id="edit_subj" class="form-control border-danger">
									</div>
								</div>

								<hr>
								
								<div class="row">	
									<div class="form-group col">
										<label><b>EDITED BY:</b></label>
										<input type="text"  class="form-control " disabled="yes" value="<?php echo $user_id ?>">
										<input type="hidden" name="edit_endby" id="edit_endby" value="<?php echo $user_id ?>">
									</div>
								</div>

								<div class="form-group">
									<input type="hidden" name="edit_id" id="edit_id">
									<input type="hidden" name="edit_valtime" id="edit_valtime">
									<input type="hidden" name="edit_attach" id="edit_attach">
								</div>
						</div>

						<div class="modal-footer">
							<div class="container">
								<div class="row">
									<div class="col">	
										<div class="float-right">
											<button type="button" class="btn btn-warning" data-dismiss="modal" id="edit_cancel">CANCEL</button>
											<button type="submit" class="btn btn-primary">EDIT</button>
										</div>
									</div>	
								</div>
							</div>	
						</div>
					</form>	
				</div>
			</div>
		</div>	



		<!--CANCEL INCOMING  MODAL -->
		<div class="modal fade" id="cancelDocModal" tabindex="-1" role="dialog" aria-labelledby="cancelDocModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="cancelDocModalTitle">CANCEL DOCUMENT</h5>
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
										<label><b>DATE RECEIVED:</b></label>
										<input type="text"  class="form-control" name="c_datera" id="c_datera" disabled="yes" >
										<input type="hidden" name="c_dater" id="c_dater" >
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col">
										<label><b>SENDER:</b></label>
										<input type="text" name="c_sendera" id="c_sendera" class="form-control " disabled="yes">
										<input type="hidden" name="c_sender" id="c_sender" >
									</div>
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
						document.getElementById('i_recdate').innerHTML = x;
						document.getElementById('e_recdate').innerHTML = x;
						document.getElementById('r_recdate').innerHTML = x;
						document.getElementById('c_recdate').innerHTML = x;
						document.getElementById('edit_recdate').innerHTML = x;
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

					// SHOW INCOMING TABLE	
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

					$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});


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


					// SHOW ENDROSEMENT DROPDOWN DIVISION PERSONNEL
					e_endtodiv = $('#e_endto').val();
					e_endtoclass = "";
						$.ajax({
						type: 'POST',
						url: 'query/select_division.php', 
						data: { e_endtodiv: e_endtodiv, e_endtoclass: e_endtoclass},
						success: function(data) {
							$('#e_transto').html(data);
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
						
					// SHOW INCOMING DROPDOWN DIVISION PERSONNEL
					i_endtodiv = $('#i_endto').val();
					i_endtoclass = "Heads";
						$.ajax({
						type: 'POST',
						url: 'query/select_division.php', 
						data: { e_endtodiv: i_endtodiv, e_endtoclass: i_endtoclass},
						success: function(data) {
							$('#i_heads').html(data);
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

					// SHOW DROPDOWN TEMP
					i_temp = $('#i_temp').val();
						$.ajax({
						type: 'POST',
						url: 'query/select_temp.php', 
						data: { i_temp: i_temp },
						success: function(data) {
							$('#i_temp').html(data);
							// $('#edit_subj').html(data);
						}
					});	
					
					// SHOW DROPDOWN EDIT TEMP
					edit_temp = $('#edit_temp').val();
						$.ajax({
						type: 'POST',
						url: 'query/select_temp.php', 
						data: { edit_temp: edit_temp },
						success: function(data) {
							$('#edit_temp').html(data);
						}
					});	

					// FILTER NAME INCOMING TABLE	
					$('#f_name').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();
						
						$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					
					});	

					// FILTER DIV INCOMING TABLE	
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

						$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});

					// SEARCH INCOMING TABLE	
					$('#search').keyup(function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});	

					// SEARCH ORDER INCOMING TABLE	
					$('#id_order').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});	

					// SEARCH SORT INCOMING TABLE	
					$('#id_sort').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});

					// SEARCH LIMIT INCOMING TABLE	
					$('#n_lim').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});

					// REMARKS INCOMING 	
					$('#i_remarka').on("click", function (){
						remarks_val=$('#i_remarka').val();
						$('#i_remarks').val(remarks_val);
					});	

					// REMARKS ENDORSE DOC 	
					$('#e_remarka').on("click", function (){
						remarks_val=$('#e_remarka').val();
						$('#e_remarks').val(remarks_val);
					});	

					// REMARKS TEMP 	
					$('#i_temp').on("click", function (){
						sub_val=$('#i_temp').val();
						$('#i_subj').val(sub_val);
					});		

					// REMARKS EDIT TEMP 	
					$('#edit_temp').on("click", function (){
						sub_val=$('#edit_temp').val();
						$('#edit_subj').val(sub_val);
					});	

					// SELECT ENDROSEMENT DIVISION PERSONNEL	
					$('#e_endto').on("click", function (){
						e_endtodiv = $('#e_endto').val();
						e_endtoclass = "";
							$.ajax({
							type: 'POST',
							url: 'query/select_division.php', 
							data: { e_endtodiv: e_endtodiv, e_endtoclass: e_endtoclass},
							success: function(data) {
								$('#e_transto').html(data);
							}
						});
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

					// SELECT INCOMING DIVISION PERSONNEL	
					$('#i_endto').on("click", function (){
						i_endtodiv = $('#i_endto').val();
						i_endtoclass = "Heads";
							$.ajax({
							type: 'POST',
							url: 'query/select_division.php', 
							data: { e_endtodiv: i_endtodiv, e_endtoclass: i_endtoclass},
							success: function(data) {
								$('#i_heads').html(data);
							}
						});	
					});


					// INSERT - ADD INCOMING
					$('#addInc').on("submit", function(e){
						e.preventDefault();
						$.ajax({

							type:'POST',
							url:'query/inc_add.php',
							data:$(this).serialize(),
							success:function(vardata){

								var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_inc').load('query/inc_select.php');
										$('#addInc').trigger('reset');
										$('#close_click').trigger('click');
										alert('Incoming Document successfully Recorded!');

										location.reload();
									}
									else if(json.status == 102 || json.status == 103 || json.status == 104 || json.status == 105 || json.status == 401){
										$('#inc_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
							}
						});
					});

					// SELECT INC TO ATTACH FILE
					$(document).on("click", "button.editdata", function(){
							$('#sc_msg').text("");
							var check_id = $(this).data('dataid');
							var check_att = $(this).data('data_attach');

							if(check_att !=""){
								alert('IMPORTANT: \nThere is already a document uploaded! \nDo you you want to replace the existing document?\nIt cannot be undone!!"');
							}

							$.getJSON("query/inc_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){
									$('#u_att').val(json.att);
									$('#u_attDoc').val(json.att);
									$('#upd_7').val(check_id);
									console.log(json.msg);
									console.log(check_id);
									
								}
								else{
									console.log(json.msg);
									console.log("Failed");
								}
							});
					});



					// ATTACH FILE INC
					$('#fileInc').on('submit', function(e) {
						e.preventDefault();
						var form=document.getElementById('fileInc');
						var fdata=new FormData(form); 
						$.ajax({
							type: "POST",
							url: 'upload_pdf.php',
							data: fdata,
							contentType: false,
							cache: false,
							processData:false,
							success: function(result)
							{ 
								if(result =>1)
								{
									alert('Document Uploaded');
									$('#tbl_inc').load('query/inc_select.php');
									$('#fileInc').trigger('reset');
									$('#up_cancel').trigger('click');
									
									location.reload();
								}else{
									alert('Attachment Failed!');
								}
							}
						});
					});


					// SELECT INC TO ENDORSE DOC
					$(document).on("click", "button.enddata", function(){
							$('#sc_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/inc_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){

									$('#e_doca').val(json.idocno);
									$('#e_doc').val(json.idocno);
									$('#e_datera').val(json.idate);
									$('#e_dater').val(json.idate);
									$('#e_sendera').val(json.isender);
									$('#e_sender').val(json.isender);
									$('#e_addra').val(json.iaddressee);
									$('#e_addr').val(json.iaddressee);
									$('#e_subja').val(json.isubject);
									$('#e_subj').val(json.isubject);
									$('#e_attach').val(json.iattach);
									$('#datavaltime').val(json.itime);
									$('#datavalid').val(check_id);

									console.log(json.msg);
									console.log(check_id);
										
								}
								else{
									console.log(json.msg);
									console.log("Falied");
								}
							});
					});

					// SELECT INC TO EDIT DOC
					$(document).on("click", ".btn-link", function(){
							$('#edit_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/inc_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){

									$('#edit_doca').val(json.idocno);
									$('#edit_doc').val(json.idocno);
									$('#edit_datera').val(json.idate);
									$('#edit_dater').val(json.idate);
									$('#edit_sendera').val(json.isender);
									$('#edit_sender').val(json.isender);
									$('#edit_addra').val(json.iaddressee);
									$('#edit_addr').val(json.iaddressee);
									$('#edit_subja').val(json.isubject);
									$('#edit_subj').val(json.isubject);
									$('#edit_attach').val(json.iattach);
									$('#edit_valtime').val(json.itime);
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

					// SELECT INC TO RELEASE DOC
					$(document).on("click", "button.releasedata", function(){
							$('#sc_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/inc_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){

									$('#r_doca').val(json.idocno);
									$('#r_doc').val(json.idocno);
									$('#r_datea').val(json.idate);
									$('#r_date').val(json.idate);
									$('#r_sendera').val(json.isender);
									$('#r_sender').val(json.isender);
									$('#r_subja').val(json.isubject);
									$('#r_subj').val(json.isubject);
									$('#r_addra').val(json.iaddressee);
									$('#r_addr').val(json.iaddressee);
									$('#dataval_rtime').val(json.itime);
									$('#r_attach').val(json.iattach);
									$('#rel_id').val(check_id);

									console.log(json.msg);
									console.log(check_id);
										
								}
								else{
									console.log(json.msg);
									console.log("Falied");
								}
							});
					});

					//RELEASE INCOMING
					$('#releaseInc').on("submit", function(e){
							e.preventDefault();

							$.ajax({
								type:'POST',
								url:'query/rel_add.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_inc').load('query/inc_select.php');
										$('#releaseInc').trigger('reset');
										$('#rel_cancel').trigger('click');
										location.reload();

									}
									else if(json.status == 102 || json.status == 103 || json.status == 104 || json.status == 105 || json.status == 401){
										$('#rel_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});
					
					//SUBMIT ENDORSE
					$('#endInc').on("submit", function(e){
							e.preventDefault();

							$.ajax({

								type:'POST',
								url:'query/inc_update2.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_inc').load('query/inc_select.php');
										$('#endInc').trigger('reset');
										$('#end_cancel').trigger('click');
										location.reload();

									}
									else if(json.status == 102){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 103){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 104){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 105){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});


					//SUBMIT EDIT 
					$('#editInc').on("submit", function(e){
							e.preventDefault();

							$.ajax({

								type:'POST',
								url:'query/inc_edit.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_inc').load('query/inc_select.php');
										$('#editInc').trigger('reset');
										$('#edit_cancel').trigger('click');
										location.reload();

									}
									else if(json.status == 102){
										$('#edit_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 103){
										$('#edit_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 104){
										$('#edit_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 105){
										$('#edit_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});

					// SELECT IMCOMING TO CANCEL
					$(document).on("click", "button.canceldoc", function(){
							$('#sc_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/inc_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){

									$('#c_doca').val(json.idocno);
									$('#c_doc').val(json.idocno);
									$('#c_datera').val(json.idate);
									$('#c_dater').val(json.idate);
									$('#c_sendera').val(json.isender);
									$('#c_sender').val(json.isender);
									$('#c_addra').val(json.iaddressee);
									$('#c_addr').val(json.iaddressee);
									$('#c_subja').val(json.isubject);
									$('#c_subj').val(json.isubject);
									$('#c_attach').val(json.iattach);
									$('#c_itime').val(json.itime);
									$('#c_id').val(check_id);

									console.log(json.msg);
									console.log(check_id);
										
								}
								else{
									console.log(json.msg);
									console.log("Falied");
								}
							});
					});


					//SUBMIT CANCEL
					$('#canDoc').on("submit", function(e){
							e.preventDefault();

							$.ajax({
								type:'POST',
								url:'query/cancel_add.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_inc').load('query/inc_select.php');
										$('#canDoc').trigger('reset');
										$('#can_close').trigger('click');
										location.reload();
										alert("Received Document has been Cancelled!");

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

					//COMPLETED ENDORSE
					$('#end_comp').click(function(e){
							e.preventDefault();

						if (confirm("IMPORTANT: \nAre you sure you want to complete the routing of this document? \nThis means that the document's routing will now end. \nIt will be recorded and removed from your Incoming Tab!")) {
            	
							$.ajax({

								type:'POST',
								url:'query/inc_complete.php',
								data:$('#endInc').serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_inc').load('query/inc_select_user.php');
										$('#endInc').trigger('reset');
										$('#end_cancel').trigger('click');
										location.reload();

									}
									else if(json.status == 102){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 103){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 104){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 105){
										$('#end_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});

						}	
					});

					// SELECT INC TO EXPORT EXCEL
					$('#export_excel').on("click", function (){
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();

						window.open('query/export_excel.php', {search_Filt:search_filt, searchVal:search_data, searchOrder:search_order, searchSort:search_sort});
					});


					// SELECT INC TO VIEW PDF
					$(document).on("click", "button.viewpdf", function(){
						pdf_Doc= this.dataset.data_attach;
						pdf_type= "Received";

						if(pdf_Doc !=""){
							window.open('view_pdf.php?pdf_Val='+pdf_Doc+'&pdf_type='+pdf_type);
						}else{
							alert('No attachment found!\nPlease attach document!');
						}

					});

					// SELECT INC TO VIEW DATS
					$(document).on("click", "button.viewdats", function(){
						pdf_Dats= this.dataset.dataid;

						window.open('view_dats.php?dats_Val='+pdf_Dats);
						
					});
					



			});	


		</script>	


</body>


</html>








