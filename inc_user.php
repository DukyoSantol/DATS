<?php  
include_once('query/conf.php');
include 'query/function.php';
 
session_start();
$user_id = $_SESSION['admin_name'];
$user_div = $_SESSION['admin_division'];
$user_post = $_SESSION['admin_position'];
$user_ref = $_SESSION['admin_id'];
$user_type = $_SESSION['admin_type'];
$user_class = $_SESSION['admin_class'];

if(!isset($_SESSION['admin_name'])){
   header('location:index.php');
}

if($user_type == "Admin"){
	header('location:dash_main.php');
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
			<a href="inc_user.php"><i class="fa fa-fw fa-envelope-open active"></i><span class="active"> External</span></a>
				<ul class="subnav">
					<?php
						if($user_class == "RNRD"){
							echo'<li><a href="rem_user.php"><i class="fa fa-fw fa-address-book "></i> Remarks</a></li>';
						}		
					?>
					<li><a href="inc_user.php"><span class="active"><i class="fa fa-fw fa-download"></i> Incoming</span></a></li>
					<li><a href="trans_user.php"><i class="fa fa-fw fa-history"></i> History</a></li>
					<li><a href="out_user.php"><i class="fa fa-fw fa-upload"></i> Outgoing</a></li>
				</ul>

			<a href="int_user.php"><i class="fa fa-fw fa-envelope"></i> Internal</a>
                <ul class="subnav">
					<li><a href="int_user.php"><i class="fa fa-fw fa-file-text "></i> My Docs</a></li>
					<li><a href="task_user.php"><i class="fa fa-fw fa-thumb-tack"></i> My Tasks</a></li>
					<li><a href="hist_user.php"><i class="fa fa-fw fa-history"></i> History</a></li>
				</ul>

			<a href="report_user.php"><i class="fa fa-fw fa-file"></i> Reports</a>	
			<a href="act_user.php"><i class="fa fa-fw fa-key"></i> Account</a>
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
						<a href="act_user.php" class="btn">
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
							<div class="col-2 mt-2">
							</div>
							<div class="col-1 mt-2">
									<select class="custom-select" name="f_div" id="f_div">

									<?php	
										if($user_div == "ORD" && $user_class == "RNRD" || 
										$user_div == "MMD" && $user_class == "RNRD" || 
										$user_div == "MSESDD" && $user_class == "RNRD" ||
										$user_div == "GD" && $user_class == "RNRD"){
									?>
										<option value="<?php echo $user_div ?>"><?php echo $user_div ?></option>
										<option value="EMBEDDED">EMBEDDED</option>
									<?php
										}else{
									?>
									<option value="<?php echo $user_div ?>"><?php echo $user_div ?></option>
									<?php
										}
									?>

									</select>
							</div>
							<div class="col-2 mt-2">
									<input type="hidden" name="f_names" id="f_names" value="<?php echo $user_id ?>">
									<input type="hidden" name="f_class" id="f_class" value="<?php echo $user_class ?>">

									<?php	
										if($user_class != "RNRD"){
									?>

										<select class="custom-select" name="f_name" id="f_name">
											<option value="<?php echo $user_id ?>"><?php echo $user_id ?></option>
										</select>

									<?php
										}else{
									?>

										<select class="custom-select" name="f_name" id="f_name"></select>

									<?php
										}
									?>	
									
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
										<option value="inc_todiv">Division</option>
										<option value="inc_toname">Personnel</option>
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
										<option value="<?php echo $user_div ?>"><?php echo $user_div ?></option>
										<option value="ORD">ORD</option>
										<option value="FAD">FAD</option>
										<option value="MMD">MMD</option>
										<option value="MSESDD">MSESDD</option>
										<option value="GD">GD</option>
										<option value="EMBEDDED">EMBEDDED</option>
										<option value="OTHERS">OTHERS</option>
										<!-- <?php
											if ($user_class != "User"){
										?>
												<option value="ORD">ORD</option>
												<option value="FAD">FAD</option>
												<option value="MMD">MMD</option>
												<option value="MSESDD">MSESDD</option>
												<option value="GD">GD</option>
												<option value="EMBEDDED">EMBEDDED</option>
												<option value="OTHERS">OTHERS</option>
										<?php	} ?> -->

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
						document.getElementById('e_recdate').innerHTML = x;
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

					$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});

					// SHOW DIV PERSONNEL DROPDOWN DIVISION PERSONNEL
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
						

					// FILTER NAME INCOMING TABLE	
					$('#f_name').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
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

						$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH INCOMING TABLE	
					$('#search').keyup(function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});	

					// SEARCH ORDER INCOMING TABLE	
					$('#id_order').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});	

					// SEARCH SORT INCOMING TABLE	
					$('#id_sort').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});
					
					// SEARCH LIMIT INCOMING TABLE	
					$('#n_lim').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_inc').load('query/inc_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});	
					});
					

					// REMARKS ENDORSE DOC 	
					$('#e_remarka').on("click", function (){
						remarks_val=$('#e_remarka').val();
						$('#e_remarks').val(remarks_val);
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


					//COMPLETED ENDORSE
				 	$('#end_comp').click(function(e){
							e.preventDefault();

							if (confirm("\nAre you sure you want to complete the routing of this document? \nThis means that the document's routing will now end. \nIt will be recorded and removed from your Incoming Tab!")) {
            	
							$.ajax({

								type:'POST',
								url:'query/inc_complete.php',
								data:$('#endInc').serialize(),
								success:function(vardata){

									var json = JSON.parse(vardata);

									if(json.status == 101){
										console.log(json.msg);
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








