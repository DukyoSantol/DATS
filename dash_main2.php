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

date_default_timezone_set('Asia/Manila'); 
$dFilter = date('Y-m-d', time());
$dashFilter = "".$dFilter."";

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
			<a href="dash_main.php"><i class="fa fa-fw fa-dashboard active"></i><span class="active"> Dashboard</span></a>
			<a href="inc_main.php"><i class="fa fa-fw fa-envelope-open "></i> External</a>
				<ul class="subnav">
					<li><a href="rem_main.php"><i class="fa fa-fw fa-address-book "></i> Remarks</a></li>
					<li><a href="inc_main.php"><i class="fa fa-fw fa-download"></i> Incoming</a></li>
					<li><a href="trans_main.php"><i class="fa fa-fw fa-history"></i> History</a></li>
					<li><a href="out_main.php"><i class="fa fa-fw fa-upload"></i> Outgoing</a></li>
				</ul>
			<a href="#report"><i class="fa fa-fw fa-envelope"></i> Internal</a>

			<?php
				if($user_class == "Admin"){
					echo'<a href="emp_main.php"><i class="fa fa-fw fa-users"></i> Employee</a>';
					echo'<a href="user_main.php"><i class="fa fa-fw fa-users "></i> Users</a>';
				}		
			?>
			
			<a href="report_main.php"><i class="fa fa-fw fa-file"></i> Reports</a>
			<a href="act_main.php"><i class="fa fa-fw fa-key "></i> Account</span></a>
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
				<div class="container-fluid m-1">
					<div class="container-fluid">
						<h2 class="text-secondary">DASHBOARD</h2>

						<!-- HEADER -->
							<div class="row m-3 text-center bg-primary">
							</div>

						<!-- ADD AND SEARCH BUTTON	 -->
						<div  class="row">
								<!-- <input type="text" id="searchDash" class="form-control" value="<?php  echo $dashFilter ?>" title="Change the Date to view Details"> -->
							<div class="col-2 mt-2">
								<label><b>FROM :</b></label>
									<input type="date" id="dash_from" class="form-control border-danger" value="<?php  echo $dashFilter ?>">
							</div>
							<div class="col-2 mt-2">
								<label><b>TO :</b></label>
									<input type="date" id="dash_to" class="form-control border-danger" value="<?php  echo $dashFilter ?>" >
							</div>
							<div class="col">
								<label><b></b></label>
								<button id="filter_dash" class="btn btn-success btn-lg mt-4" title="Export data to PDF" >Filter</button>	
							</div>
						</div>

						<!-- TABLE  -->
						<div class="mt-2" >
							<div class="row mt-2" >
								<div class="col p-4 " >
									<div class="text-light bg-info p-5 card" style="height: 350px;">
										<div class="row mt-2" >
											<div class="col " >
												<strong><h2 class="text-light d-flex" >Received</h2></strong>
												<strong><h2><span class="text-light d-flex" style="font-size:40px;color:white" id="rec_doc">0</span></h2></strong>
												<hr>
												<p><span class="text-light" id="ord_rec"></span> ORD</P>
												<p><span class="text-light" id="fad_rec"></span> FAD</P>
												<p><span class="text-light" id="mmd_rec"></span> MMD</P>
												<p><span class="text-light" id="msesdd_rec"></span> MSESDD</P>
												<p><span class="text-light" id="gd_rec"></span> GD</P>
												<p><span class="text-light" id="others_rec"></span> OTHERS</P>
											</div>
											<div class="col " >
												<img src="image/inc.png" class="rounded mx-auto d-block img-fluid p-3" alt="...">
											</div>
										</div>		
									</div>
								</div>
								
								<div class="col p-4 ">
									<div class="text-light bg-danger p-5 card" style="height: 350px;">
										<div class="row mt-2" >
											<div class="col " >
												<strong><h2 class="text-light d-flex">Released</h2></strong>
												<strong><h2><span class="text-light d-flex" style="font-size:40px;color:white" id="rel_doc">0</span></h2></strong>
												<hr>
												<p><span class="text-light" id="ord_rel"></span> ORD</P>
												<p><span class="text-light" id="fad_rel"></span> FAD</P>
												<p><span class="text-light" id="mmd_rel"></span> MMD</P>
												<p><span class="text-light" id="msesdd_rel"></span> MSESDD</P>
												<p><span class="text-light" id="gd_rel"></span> GD</P>
												<p><span class="text-light" id="others_rel"></span> OTHERS</P>
											</div>
											<div class="col " >
												<img src="image/out.png" class="rounded mx-auto d-block img-fluid p-3" alt="...">
											</div>
										</div>	
									</div>

								</div>

							</div>
							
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
					
					dash_from = $('#dash_from').val();
						dash_to = $('#dash_to').val();

					
						$('#rec_doc').load('query/dash_select.php', {recDash:dash_from, recDashto:dash_to });
						$('#rel_doc').load('query/dash_select.php', {relDash:dash_from, relDashto:dash_to });

					$('#filter_dash').on("click", function (){
						dash_from = $('#dash_from').val();
						dash_to = $('#dash_to').val();
						
						// searchDash=$('#searchDash').val();

						$('#rec_doc').load('query/dash_select.php', {recDash:dash_from, recDashto:dash_to });
						$('#rel_doc').load('query/dash_select.php', {relDash:dash_from, relDashto:dash_to });
						// $('#pen_doc').load('query/dash_select.php', {penDash:dash_from});

						$('#ord_rec').load('query/dash_select.php', {idDash:dash_from, idDashto:dash_to, tblDash:$tblRec, divDash:"ORD"});
						$('#fad_rec').load('query/dash_select.php', {idDash:dash_from, idDashto:dash_to, tblDash:$tblRec, divDash:"FAD"});
						$('#mmd_rec').load('query/dash_select.php', {idDash:dash_from, idDashto:dash_to, tblDash:$tblRec, divDash:"MMD"});
						$('#msesdd_rec').load('query/dash_select.php', {idDash:dash_from, idDashto:dash_to, tblDash:$tblRec, divDash:"MSESDD"});
						$('#gd_rec').load('query/dash_select.php', {idDash:dash_from, idDashto:dash_to, tblDash:$tblRec, divDash:"GD"});
						$('#others_rec').load('query/dash_select.php', {idDash:dash_from, idDashto:dash_to, tblDash:$tblRec, divDash:"OTHERS" });
						
						$('#ord_rel').load('query/dash_select.php', {rel_idDash:dash_from, relidDashto:dash_to, rel_tblDash:$tblRel, rel_divDash:"ORD"});
						$('#fad_rel').load('query/dash_select.php', {rel_idDash:dash_from, relidDashto:dash_to, rel_tblDash:$tblRel, rel_divDash:"FAD"});
						$('#mmd_rel').load('query/dash_select.php', {rel_idDash:dash_from, relidDashto:dash_to, rel_tblDash:$tblRel, rel_divDash:"MMD"});
						$('#msesdd_rel').load('query/dash_select.php', {rel_idDash:dash_from, relidDashto:dash_to, rel_tblDash:$tblRel, rel_divDash:"MSESDD"});
						$('#gd_rel').load('query/dash_select.php', {rel_idDash:dash_from, relidDashto:dash_to, rel_tblDash:$tblRel, rel_divDash:"GD"});
						$('#others_rel').load('query/dash_select.php', {rel_idDash:dash_from, relidDashto:dash_to, rel_tblDash:$tblRel, rel_divDash:"OTHERS" });

						// window.open('export_pdf.php?p_div='+f_div+'&p_name='+f_name+'&p_sort='+search_sort+'&p_cli='+search_client+'&p_sub='+search_subject+'&s_doc='+search_doc+'&s_datefrom='+search_datefrom+'&s_dateto='+search_dateto);
					});

			});	


		</script>	


</body>


</html>








