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
					<li><a href="inc_user.php"><i class="fa fa-fw fa-download"></i> Incoming</a></li>
					<li><a href="trans_user.php"><i class="fa fa-fw fa-history"></i> History</a></li>
					<li><a href="out_user.php"><span class="active"><i class="fa fa-fw fa-upload"></i> Outgoing</span></a></li>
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
						<h2 class="text-secondary">RELEASED DOCUMENTS</h2>

						<!-- HEADER -->
							<div class="row m-3 text-center">
							</div>

						<!-- ADD AND SEARCH BUTTON	 -->
						<div  class="row">
							<div class="col-2">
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
									<!-- <input type="hidden" name="f_class" id="f_class" value="<?php echo $user_class ?>"> -->
									<input type="hidden" name="f_class" id="f_class" value="RNRD">

									<!-- <?php	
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
									?>	 -->
										<select class="custom-select" name="f_name" id="f_name"></select>
									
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
										<option value="rel_signby">Personnel</option>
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
										<option value="10">10</option>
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
										<label><b>HEIGHT:</b></label>
										<input type="number"  class="form-control" name="qr_height" id="qr_height" value="175">
									</div>
									<div class="form-group col-6">
										<label><b>WIDTH:</b></label>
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

	<html>

	

	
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

					// SHOW REL TABLE		
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});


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

					// FILTER NAME REL TABLE	
						$('#f_name').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();
						
						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					
					});	

					// FILTER DIV REL TABLE	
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
						
						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH REL TABLE	
					$('#search').keyup(function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH ORDER REL TABLE	
					$('#id_order').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});

					// SEARCH SORT REL TABLE	
					$('#id_sort').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});
					
					// SEARCH LIM TRANSACTION TABLE	
					$('#n_lim').on("click", function (){
						f_div = $('#f_div').val();
						f_name = $('#f_name').val();
						search_data=$('#search').val();
						search_order=$('#id_order').val();
						search_sort=$('#id_sort').val();
						search_lim=$('#n_lim').val();

						$('#tbl_rel').load('query/rel_select_user.php', {f_div:f_div, f_name:f_name, searchVal:search_data, searchOrder:search_order, searchSort:search_sort, searchLim:search_lim});
					});
					

                    // ADJUST THE QR CODE HEIGHT AND WIDTH
					$('#adjustQR').on('submit', function(e) {
						e.preventDefault();
                        qr_height=$('#qr_height').val();
                        qr_width=$('#qr_width').val();

						window.open('view_qrcode.php?dats_Val='+pdf_Dats+'&qr_h='+qr_height+'&qr_w='+qr_width);


					});


					// SELECT REL TO VIEW PDF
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
					

					// SELECT REL TO VIEW DATS
					$(document).on("click", "button.viewdats", function(){
						pdf_Dats= this.dataset.dataid;

						window.open('view_datsRel.php?dats_Val='+pdf_Dats);
						
					});

					



			});	


		</script>	


</body>


</html>








