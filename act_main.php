<?php  
 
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
			<a href="dash_main.php"><i class="fa fa-fw fa-dashboard "></i> Dashboard </a>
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
					echo'<a href="emp_main.php"><i class="fa fa-fw fa-users"></i> Employee</a>';
					echo'<a href="user_main.php"><i class="fa fa-fw fa-users "></i> Users</a>';
				}		
			?>

			<a href="report_main.php"><i class="fa fa-fw fa-file"></i> Reports</a>
			<a href="act_main.php"><span class="active"><i class="fa fa-fw fa-key active"></i> Account</span></a>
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
						<h2 class="text-secondary">USER PROFILE</h2>

						<!-- HEADER -->
							<div class="row mt-3 text-center">
							</div>
					</div>

                    <div class="container ">  
					    <form method="POST"  >
                            <div class="modal-body">
                                    <div class="form-group">
                                        <input type="hidden" name="ref_id" id="ref_id" value="<?php echo $user_ref ?>">
										<img src="image/user.png" class="rounded mx-auto d-block img-fluid p-3" style="height: 150px" alt="...">
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>USER ID:</b></label>
                                            <input type="text" name="v_un" id="v_un"  class="form-control" disabled="yes">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>USERNAME:</b></label>
                                            <input type="text text-info" id="v_usern" class="form-control" disabled="yes">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>NAME:</b></label>
                                            <input type="text text-info" id="v_name" class="form-control" disabled="yes">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>DIVISION:</b></label>
                                            <input type="text" name="v_division" id="v_division" class="form-control" disabled="yes">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>POSITION:</b></label>
                                            <input type="text" name="v_position" id="v_position" class="form-control" disabled="yes">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>DESIGNATION:</b></label>
                                            <input type="text" name="v_desig" id="v_desig" class="form-control" disabled="yes">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col">
                                            <label><b>STATUS:</b></label>
                                            <input type="text" name="v_status" id="v_status" class="form-control" disabled="yes">
                                        </div>
                                    </div>
                            </div>

                            <div class="modal-footer">
                            <button type="button" class="btn btn-danger editdata" data-dataid="<?php echo $user_ref ?>" data-toggle="modal" data-target="#editPwModal" title="Update Employee's Account">Change Password</button>
                            </div>
                        </form>	
                    </div>   
				</div>
		</div>

		<!-- UPDATE ACCOUNT MODAL -->
		<div class="modal fade" id="editPwModal" tabindex="-1" role="dialog" aria-labelledby="editPwModalTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-m" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="editPwModalTitle">Update Password</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form method="POST" id="editpw">
						<div class="modal-body">
								<div class="form-group">
								<strong><span class="text-danger  error-msg" id="pw_alert"></span></strong>
								</div>
								<div class="row">
									<div class="form-group col ">
										<label><b>OLD PASSWORD: </b><strong><span class="text-success" id="pw_msg"></span></strong></label>
										<input type="password" name="u_oldpw" id="u_oldpw"  class="form-control border-success" >
										<input type="hidden" name="u_oldpwb" id="u_oldpwb" value="<?php echo $user_pw ?>" >
									</div>
								</div>

								<hr>

								<div class="row">
									<div class="form-group col "> 
										<div class="form-group">
										<strong><span class="text-success" id="pwnew_msg"></span></strong>
										</div>
										<label><b>NEW PASSWORD: </b></label>
										<input type="password" name="u_newpw" id="u_newpw"  class="form-control border-danger" >
									</div>
								</div>
								<div class="row">
									<div class="form-group col ">
										<label><b>CONFIRM PASSWORD: </b> <strong><span class="text-danger" id="pwcon_msg"></span></strong> </label>
										<input type="password" name="u_conpw" id="u_conpw"  class="form-control border-danger" >
									</div>
								</div>
				
								<div class="form-group">
									<input type="hidden" name="datapw" id="datapw" value="<?php echo $user_ref ?>" >
								</div>
						</div>

						<div class="modal-footer">
							<button type="button" class="btn btn-warning" data-dismiss="modal" id="pw_cancel">Cancel</button>
							<button type="submit" class="btn btn-primary">Update</button>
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

					// SELECT ACCOUNT TO UPDATE
							var check_id = $('#ref_id').val();
							$.getJSON("query/act_update.php", {checkid : check_id}, function(json){
								if(json.status == 0){
									$('#v_name').val(json.name);
									$('#v_division').val(json.division);
									$('#v_position').val(json.position);
									$('#v_desig').val(json.desig);
									$('#v_status').val(json.activestatus);
									$('#v_un').val(json.un);
									$('#v_usern').val(json.usern);
								}
								else{
									console.log(json.msg);
								}
							});

					//UPDATE ACCOUNT
					$('#editpw').on("submit", function(e){
							e.preventDefault();

							$.ajax({
								type:'POST',
								url:'query/act_resetpass.php',
								data:$(this).serialize(),
								success:function(vardata){
									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
										$('#pw_cancel').trigger('click');
										alert("Password Successfully Updated!");
										window.location.replace('logout.php');
									}
									else if(json.status == 102 || json.status == 102 || json.status == 103 || json.status == 104 || json.status == 201 || json.status == 202){
										$('#pw_alert').text(json.msg);
										$('#pwnew_msg').text("");
										console.log(json.msg);
										$('#editpw').trigger('reset');
									}
									else if(json.status == 203 || json.status == 204 || json.status == 205){
										$('#pwnew_msg').text(json.msg);
										$('#pw_alert').text("");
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








