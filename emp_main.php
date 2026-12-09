<?php  

session_start();
$user_id = $_SESSION['admin_name'];
$user_div = $_SESSION['admin_division'];
$user_post = $_SESSION['admin_position'];
$user_type = $_SESSION['admin_type'];
$user_class = $_SESSION['admin_class'];

if(!isset($_SESSION['admin_name'])){
   header('location:index.php');
}

if($user_type != "Admin"){
   header('location:inc_user.php');
}

if($user_type == "Admin" && $user_class != "Admin"){
	header('location:dash_main.php');
 }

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
			<a href="inc_main.php"><i class="fa fa-fw fa-envelope-open "></i> External</a>
				<ul class="subnav">
					<li><a href="rem_main.php"><i class="fa fa-fw fa-address-book "></i> Remarks</a></li>
					<li><a href="inc_main.php"><i class="fa fa-fw fa-download"></i> Incoming</a></li>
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
					echo'<a href="emp_main.php"><i class="fa fa-fw fa-users active"></i><span class="active"> Employee</span></a>';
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
						<h2 class="text-secondary">EMPLOYEE LIST</h2>

						<!-- HEADER -->
							<div class="row m-3 text-center">
							</div>

						<!-- ADD AND SEARCH BUTTON	 -->
						<div  class="row">
							<div class="col-3">
								<button type="button" class="btn btn-lg btn-primary" data-toggle="modal" data-target="#addEmpModal" title="Add an Employee" ><i class="fa fa-user-plus"></i></button>	
							</div>
							<div class="col-2 mt-2">
									<select class="custom-select" name="n_filt" id="id_filt">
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
							<div class="col-3 pt-2">
								<input type="text" id="search" class="form-control" placeholder="Search Now">
							</div>
							<div class="col-3 mt-2">
									<select class="custom-select" name="n_order" id="id_order">
										<option value="id">ID</option>
										<option value="emp_lname">Lastname</option>
										<option value="emp_division">Division</option>
										<option value="emp_position">Position</option>
										<option value="emp_desig">Designation</option>
										<option value="emp_empstatus">Employment</option>
										<option value="emp_activestatus">Status</option>
									</select>
							</div>
							<div class="col-1 mt-2">
									<select class="custom-select" name="n_sort" id="id_sort">
										<option value="DESC">DESC</option>
										<option value="ASC">ASC</option>
									</select>
							</div>
						</div>

						<!-- TABLE  -->
						<div class="row mt-2" id="tbl_emp">
						
						</div>

					</div>
				</div>
		</div>



		<!-- ADD EMPLOYEE MODAL -->	
		<div class="modal fade" id="addEmpModal" tabindex="-1" role="dialog" aria-labelledby="addEmpModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-xl modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="addEmpModalTitle">Add New Employee</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="add_emp">
						<div class="modal-body">

							<div class="form-group">
									<strong><span class="text-danger" id="sc_msg"></span></strong>
							</div>

							<div class="row">
								<div class="form-group col-4">
									<label><b>LASTNAME:</b></label>
									<input type="text" name="n_lname" class="form-control border-danger" placeholder="Lastname">
								</div>
								<div class="form-group col">
									<label><b>FIRSTNAME:</b></label>
									<input type="text" name="n_fname" class="form-control border-danger" placeholder="Firstname">
								</div>
								<div class="form-group col">
									<label><b>MIDDLENAME:</b></label>
									<input type="text" name="n_mname" class="form-control border-danger" placeholder="Middlename">
								</div>
							</div>

							<div class="row">
								<div class="form-group col-4">
									<label><b>SEX:</b></label>
									<select class="custom-select border-danger" name="n_sex" id="id_sex">
										<option value="" selected>Choose...</option>
										<option value="Male">Male</option>
										<option value="Female">Female</option>
									</select>
								</div>
								<div class="form-group col">
									<label><b>CIVIL STATUS:</b></label>
									<select class="custom-select" name="n_civil" id="i_civil">
										<option value="" selected>Choose...</option>
										<option value="Maried">Maried</option>
										<option value="Single">Single</option>
										<option value="Widowed">Widowed</option>
										<option value="Divorced">Divorced</option>
									</select>
								</div>
								<div class="form-group col">
									<label><b>BIRTHDATE:</b></label>
									<input type="date" name="n_bdate" class="form-control">
								</div>
							</div>

							<div class="row">
								<div class="form-group col">
									<label><b>ADDRESS:</b></label>
									<input type="text" name="n_address" class="form-control" placeholder="Address">
								</div>
							</div>	
							
							<hr>	

							<div class="row">
								<div class="form-group col-4">
									<label><b>ID NO:</b></label>
									<input type="text" name="n_id" class="form-control " placeholder="ID Number">
								</div>
								<div class="form-group col">
									<label><b>DATE HIRED:</b></label>
									<input type="date" name="n_datehired" class="form-control">
								</div>
								<div class="form-group col">
									<label><b>EMPLOYMENT STATUS:</b></label>
									<select class="custom-select border-danger" name="n_empstatus" id="i_empstatus">
										<option value="" selected>Choose...</option>
										<option value="Regular">Regular</option>
										<option value="CTI">CTI</option>
										<option value="COS">COS</option>
										<option value="Casual">Casual</option>
									</select>
								</div>
							</div>
							
							<div class="row">
								<div class="form-group col-2">
									<label><b>DIVISION:</b></label>
									<select class="custom-select border-danger" name="n_division" id="i_division">
										<option value="" selected>Choose...</option>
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
									<label><b>POSITION:</b></label>
									<input type="text" name="n_position" class="form-control border-danger" placeholder="Position">
								</div>
								<div class="form-group col">
									<label><b>DESIGNATION:</b></label>
									<input type="text" name="n_designation" class="form-control" placeholder="Designation">
								</div>
								<div class="form-group col-2">
									<label><b>SALARY GRADE:</b></label><select class="custom-select" name="n_sg" id="i_sg">
										<option value="" selected>Choose...</option>
										<option value="1">1</option>
										<option value="2">2</option>
										<option value="3">3</option>
										<option value="4">4</option>
										<option value="5">5</option>
										<option value="6">6</option>
										<option value="7">7</option>
										<option value="8">8</option>
										<option value="9">9</option>
										<option value="10">10</option>
										<option value="11">11</option>
										<option value="12">12</option>
										<option value="13">13</option>
										<option value="14">14</option>
										<option value="15">15</option>
										<option value="16">16</option>
										<option value="17">17</option>
										<option value="18">18</option>
										<option value="19">19</option>
										<option value="20">20</option>
										<option value="21">21</option>
										<option value="22">22</option>
										<option value="23">23</option>
										<option value="24">24</option>
										<option value="25">25</option>
										<option value="26">26</option>
									</select>
								</div>
							</div>
						
							<hr>	

							<div class="row">
								<div class="form-group col-4">
									<label><b>ACTIVITY STATUS:</b></label>
									<select class="custom-select" name="n_actstatus" id="i_actstatus">
										<option value="" selected>Choose...</option>
										<option value="Active">Active</option>
										<option value="Inactive">Inactive</option>
										<option value="Blocked">Blocked</option>
									</select>
								</div>
								<div class="form-group col">
									<label><b>SCHEDULE:</b></label>
									<select class="custom-select" name="n_sched" id="i_sched">
										<option value="" selected>Choose...</option>
										<option value="M-F 8-5PM">M-F 8-5PM</option>
									</select>
								</div>
								<div class="form-group col">
									<label><b>GROUP:</b></label>
									<select class="custom-select" name="n_group" id="i_group">
										<option value="" selected>Choose...</option>
										<option value="General">General</option>
									</select>
								</div>
							</div>


						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" id="close_click" data-dismiss="modal">Close</button>
							<button type="submit" class="btn btn-primary" >Add Employee</button>
						</div>
					</form>
				</div>
			</div>
		</div>	

		<!-- UPDATE EMPLOYEE MODAL -->
		<div class="modal fade" id="editEmpModal" tabindex="-1" role="dialog" aria-labelledby="updateEmpModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="updateEmpModalTitle">Update Employee</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="updata">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="up_msg"></span></strong>
								</div>

								<div class="row">
									<div class="form-group col-4">
										<label><b>LASTNAME:</b></label>
										<input type="text" name="u_nlname" id="u_lname" class="form-control border-danger" placeholder="Lastname">
									</div>
									<div class="form-group col">
										<label><b>FIRSTNAME:</b></label>
										<input type="text" name="u_nfname" id="u_fname" class="form-control border-danger" placeholder="Firstname">
									</div>
									<div class="form-group col">
										<label><b>MIDDLENAME:</b></label>
										<input type="text" name="u_nmname" id="u_mname" class="form-control border-danger" placeholder="Middlename">
									</div>
								</div>

								<div class="row">
									<div class="form-group col-4">
										<label><b>SEX:</b></label>
										<select class="custom-select border-danger" id="u_sex" name="u_nsex">
											<option value="" selected>Choose...</option>
											<option value="Male">Male</option>
											<option value="Female">Female</option>
										</select>
									</div>
									<div class="form-group col">
										<label><b>CIVIL STATUS:</b></label>
										<select class="custom-select" name="u_ncivil" id="u_civil">
											<option value="" selected>Choose...</option>
											<option value="Maried">Maried</option>
											<option value="Single">Single</option>
											<option value="Widowed">Widowed</option>
											<option value="Divorced">Divorced</option>
										</select>
									</div>
									<div class="form-group col">
										<label><b>BIRTHDATE:</b></label>
										<input type="date" name="u_nbdate" id="u_bdate"  class="form-control">
									</div>
								</div>

								<div class="row">
									<div class="form-group col">
										<label><b>ADDRESS:</b></label>
										<input type="text" name="u_naddress" id="u_address"  class="form-control" placeholder="Address">
									</div>
								</div>	
								
								<hr>	

								<div class="row">
									<div class="form-group col-4">
										<label><b>ID NO:</b></label>
										<input type="text" name="u_nid" id="u_id" class="form-control" placeholder="ID Number">
									</div>
									<div class="form-group col">
										<label><b>DATE HIRED:</b></label>
										<input type="date" name="u_ndatehired" id="u_datehired" class="form-control">
									</div>
									<div class="form-group col">
										<label><b>EMPLOYMENT STATUS:</b></label>
										<select class="custom-select border-danger" name="u_nempstatus" id="u_empstatus">
											<option value="" selected>Choose...</option>
											<option value="Regular">Regular</option>
											<option value="CTI">CTI</option>
											<option value="COS">COS</option>
											<option value="Casual">Casual</option>
										</select>
									</div>
								</div>
								
								<div class="row">
									<div class="form-group col-2">
										<label><b>DIVISION:</b></label>
										<select class="custom-select border-danger" name="u_ndivision" id="u_division">
											<option value="" selected>Choose...</option>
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
										<label><b>POSITION:</b></label>
										<input type="text" name="u_nposition" id="u_position" class="form-control border-danger" placeholder="Position">
									</div>
									<div class="form-group col">
										<label><b>DESIGNATION:</b></label>
										<input type="text" name="u_ndesignation" id="u_desig" class="form-control" placeholder="Designation">
									</div>
									<div class="form-group col-2">
										<label><b>SALARY GRADE:</b></label><select class="custom-select" name="u_nsg" id="u_sg">
											<option value="" selected>Choose...</option>
											<option value="1">1</option>
											<option value="2">2</option>
											<option value="3">3</option>
											<option value="4">4</option>
											<option value="5">5</option>
											<option value="6">6</option>
											<option value="7">7</option>
											<option value="8">8</option>
											<option value="9">9</option>
											<option value="10">10</option>
											<option value="11">11</option>
											<option value="12">12</option>
											<option value="13">13</option>
											<option value="14">14</option>
											<option value="15">15</option>
											<option value="16">16</option>
											<option value="17">17</option>
											<option value="18">18</option>
											<option value="19">19</option>
											<option value="20">20</option>
											<option value="21">21</option>
											<option value="22">22</option>
											<option value="23">23</option>
											<option value="24">24</option>
											<option value="25">25</option>
											<option value="26">26</option>
										</select>
									</div>
								</div>
							
								<hr>	

								<div class="row">
									<div class="form-group col-4">
										<label><b>ACTIVITY STATUS:</b></label>
										<select class="custom-select" name="u_nactstatus" id="u_actstatus">
											<option value="" selected>Choose...</option>
											<option value="Active">Active</option>
											<option value="Inactive">Inactive</option>
											<option value="Blocked">Blocked</option>
										</select>
									</div>
									<div class="form-group col">
										<label><b>SCHEDULE:</b></label>
										<select class="custom-select" name="u_nsched" id="u_sched">
											<option value="" selected>Choose...</option>
											<option value="M-F 8-5PM">M-F 8-5PM</option>
										</select>
									</div>
									<div class="form-group col">
										<label><b>GROUP:</b></label>
										<select class="custom-select" name="u_ngroup" id="u_group">
											<option value="" selected>Choose...</option>
											<option value="General">General</option>
										</select>
									</div>
								</div>
								<div class="form-group">
									<input type="hidden" name="dataval" id="upd_7">
								</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="up_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary">Update Record</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	
	
		<!-- ADD ACCOUNT MODAL -->
		<div class="modal fade" id="addAcctModal" tabindex="-1" role="dialog" aria-labelledby="addAcctModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="addAcctModalTitle">Add Account</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="actdata">
						<div class="modal-body">
								<div class="form-group">
										<strong><span class="text-danger" id="act_msg"></span></strong>
								</div>

								<div class="row">								
									<div class="form-group col-2">
										<label><b>EMP NO:</b></label>
										<input type="text" id="a_refb" class="form-control" disabled="yes">
										<input type="hidden" name="a_empno" id="a_ref" class="form-control" >
									</div>	
									<div class="form-group col-5">
										<label><b>LASTNAME:</b></label>
										<input type="text" name="a_lname" id="a_lname" class="form-control " >
									</div>
									<div class="form-group col-5">
										<label><b>FIRSTNAME:</b></label>
										<input type="text" name="a_fname" id="a_fname" class="form-control" >
									</div>
								</div>

								<div class="row">			
									<div class="form-group col-2">
										<label><b>DIVISION:</b></label>
										<input type="text" name="a_division" id="a_division" class="form-control" >
									</div>
									<div class="form-group col-5">
										<label><b>POSITION:</b></label>
										<input type="text" name="a_position" id="a_position" class="form-control" >
									</div>
									<div class="form-group col-5">
										<label><b>DESIGNATION:</b></label>
										<input type="text" name="a_desig" id="a_desig" class="form-control" >
									</div>
								</div>

								<hr>
								
								<div class="row">
									<div class="form-group col-2">
										<label><b>USER ID:</b></label>
										<input type="text" name="a_un" id="a_unb"  class="form-control" disabled="yes">
										<input type="hidden" name="a_un" id="a_un"  class="form-control" >
									</div>
									<div class="form-group col-5">
										<label><b>USER NAME:</b></label>
										<input type="text" name="a_usern" id="a_usern"  class="form-control border-danger" >
									</div>
									<div class="form-group col-5">
										<label><b>PASSWORD:</b></label>
										<input type="password" name="a_pw" id="a_pw"  class="form-control border-danger" >
									</div>
								</div>
								
								<div class="row">
									<div class="form-group col-4">
										<label><b>ACCOUNT CLASSIFICATION:</b></label>
										<select class="custom-select  border-danger" name="a_class" id="a_class">
											<option value="" selected>Choose...</option>
											<option value="RNRM">RNR-Main</option>
											<option value="RNRD">RNR-Div</option>
											<option value="Heads">Heads</option>
											<option value="Admin">Admin</option>
											<option value="User">User</option>
										</select>
									</div>
									<div class="form-group col-4">
										<label><b>ACTIVITY TYPE:</b></label>
										<select class="custom-select  border-danger" name="a_type" id="a_type">
											<option value="" selected>Choose...</option>
											<option value="User">User</option>
											<option value="Moderator">Moderator</option>
											<option value="Admin">Admin</option>
										</select>
									</div>
									<div class="form-group col-4">
										<label><b>ACTIVE STATUS:</b></label>
										<select class="custom-select border-danger" name="a_status" id="a_status">
											<option value="" selected>Choose...</option>
											<option value="Active">Active</option>
											<option value="Inactive">Inactive</option>
											<option value="Blocked">Blocked</option>
										</select>
									</div>
								</div>
						</div>

						<div class="modal-footer">
							<div class="form-group">
									<input type="hidden" name="dataval" id="checkIDAcct">
							</div>
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="act_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary" id="act_submit">Add Account</button>
						</div>
					</form>	
				</div>
			</div>
		</div>	
	
	
		<!-- DELETE EMPLOYEE MODAL -->	
		<div class="modal fade" id="deleteEmpModal" tabindex="-1" role="dialog" aria-labelledby="deleteEmpModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="deleteEmpModalTitle">Are You Sure To Delete This Record ?</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<p>If You Click On Delete Button Record Will Be Deleted. We Don't have Backup So Be Carefull.</p>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-warning" id="de_cancel" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-danger" id="deleterec">Delete Now</button>
				</div>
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

					// SHOW EMPLOYEE TABLE	
					search_filt=$('#id_filt').val();
					search_data=$('#search').val();
					search_order=$('#id_order').val();
					search_sort=$('#id_sort').val();

					$('#tbl_emp').load('query/emp_select.php', {search_Filt:search_filt, searchVal:search_data, searchOrder:search_order, searchSort:search_sort});

					// SEARCH EMPLOYEE TABLE	
					$('#search').keyup(function (){
					search_filt=$('#id_filt').val();
					search_data=$('#search').val();
					search_order=$('#id_order').val();
					search_sort=$('#id_sort').val();

					$('#tbl_emp').load('query/emp_select.php', {search_Filt:search_filt, searchVal:search_data, searchOrder:search_order, searchSort:search_sort});
					});	

					// FILTER INCOMING TABLE	
					$('#id_filt').on("click", function (){
						search_filt=$('#id_filt').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();

					$('#tbl_emp').load('query/emp_select.php',  {search_Filt:search_filt, searchVal:search_data, searchOrder:search_order, searchSort:search_sort});
					});	

					// ORDER EMPLOYEE TABLE	
					$('#id_order').on("click", function (){
					search_filt=$('#id_filt').val();
					search_data=$('#search').val();
					search_order=$('#id_order').val();
					search_sort=$('#id_sort').val();

					$('#tbl_emp').load('query/emp_select.php', {search_Filt:search_filt, searchVal:search_data, searchOrder:search_order, searchSort:search_sort});
					});	

					// SORT EMPLOYEE TABLE	
					$('#id_sort').on("click", function (){
					search_filt=$('#id_filt').val();
					search_data=$('#search').val();
					search_order=$('#id_order').val();
					search_sort=$('#id_sort').val();

					$('#tbl_emp').load('query/emp_select.php', {search_Filt:search_filt, searchVal:search_data, searchOrder:search_order, searchSort:search_sort});
					});	

					// INSERT - ADD EMPLOYEE
					$('#add_emp').on("submit", function(e){
						e.preventDefault();
						$.ajax({

							type:'POST',
							url:'query/emp_add.php',
							data:$(this).serialize(),
							success:function(vardata){

								var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_emp').load('query/emp_select.php');
										$('#add_emp').trigger('reset');
										$('#close_click').trigger('click');
										location.reload();
									}
									else if(json.status == 102){
										$('#sc_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 103){
										$('#sc_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 104){
										$('#sc_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 105){
										$('#sc_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
							}
						});
					});

					// SELECT EMPLOYEE TO UPDATE
					$(document).on("click", "button.editdata", function(){
							$('#sc_msg').text("");
							var check_id = $(this).data('dataid');
							$.getJSON("query/emp_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){
									$('#u_datehired').val(json.hired);
									$('#u_id').val(json.id);
									$('#u_lname').val(json.lname);
									$('#u_fname').val(json.fname);
									$('#u_mname').val(json.mname);
									$('#u_sex').val(json.sex);
									$('#u_civil').val(json.civil);
									$('#u_bdate').val(json.bdate);
									$('#u_division').val(json.division);
									$('#u_position').val(json.position);
									$('#u_desig').val(json.desig);
									$('#u_empstatus').val(json.empstatus);
									$('#u_sg').val(json.sg);
									$('#u_address').val(json.address);
									$('#u_group').val(json.group);
									$('#u_sched').val(json.sched);
									$('#u_actstatus').val(json.activestatus);
									$('#upd_7').val(check_id);
								}
								else{
									console.log(json.msg);
								}
							});
					});

					//UPDATE EMPLOYEE
					$('#updata').on("submit", function(e){
							e.preventDefault();

							$.ajax({

								type:'POST',
								url:'query/emp_update2.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_emp').load('query/emp_select.php');
										$('#add_emp').trigger('reset');
										$('#up_cancel').trigger('click');
										location.reload();
									}
									else if(json.status == 102){
										$('#up_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 103){
										$('#up_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 104){
										$('#up_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 105){
										$('#up_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});

					//DELETE EMPLOYEE
					var deleteid;
					$(document).on("click", "button.deletedata", function(){
							deleteid = $(this).data("dataid");
						});

						$('#deleterec').click(function (){
								$.ajax({
									type:'POST',
									url:'query/emps_delete.php',
									data:{delete_id : deleteid},
									success:function(data){
										var json = JSON.parse(data);
										if(json.status == 0){
											$('#tbl_emp').load('query/emp_select.php');
											$('#de_cancel').trigger("click");
											console.log(json.msg);
										}
										else{
											console.log(json.msg);
										}
									}
								});
					});

					// SELECT EMPLOYEE TO ADD ACCOUNT
					$(document).on("click", "button.acctdata", function(){
							$('#act_msg').text("");
							var check_id = $(this).data('dataid');

							$.getJSON("query/id_select.php", {checkActID : check_id}, function(json){
								if(json.status == 0){
									console.log(json.msg);
									console.log("Exist!");
									$('#act_msg').text('Employee Account is Already Exists! You may check or update it on Users Tab.');
									document.getElementById("act_submit").disabled = true;

								}
								else{
									console.log(json.msg);
									console.log("None");
									$('#act_msg').text('');
									document.getElementById("act_submit").disabled = false;
								}
							});


							$.getJSON("query/emp_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){
									$('#a_ref').val(json.ref);
									$('#a_refb').val(json.ref);
									$('#a_fname').val(json.fname);
									$('#a_lname').val(json.lname);
									$('#a_division').val(json.division);
									$('#a_position').val(json.position);
									$('#a_desig').val(json.desig);
									$('#a_status').val(json.activestatus);
									$('#a_un').val(json.ref);
									$('#a_unb').val(json.ref);
									$('#a_pw').val(json.passw);
								}
								else{
									console.log(json.msg);
								}
							});
					});

					//ADD ACCOUNT
					$('#actdata').on("submit", function(e){
							e.preventDefault();

							$.ajax({
								type:'POST',
								url:'query/act_add.php',
								data:$(this).serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#tbl_emp').load('query/emp_select.php');
										$('#act_cancel').trigger('click');
										location.reload();
									}
									else if(json.status == 102){
										$('#act_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 103){
										$('#act_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 104){
										$('#act_msg').text(json.msg);
										console.log(json.msg);
									}
									else if(json.status == 105){
										$('#act_msg').text(json.msg);
										console.log(json.msg);
									}
									else{
										console.log(json.msg);
									}
								}

							});
					});

						




			});	


		</script>	


</body>


</html>








