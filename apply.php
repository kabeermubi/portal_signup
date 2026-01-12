<?php
session_start();
require_once('../stud/includes/db_connect.php');
$sql = "SELECT programmetypeid, name, progtypecode FROM tblprogrammetype";
$stmt = $pdo->prepare($sql);
$stmt->execute();

$prog  = "<select class='form-control' name='programmetypeid' id='pType'>";
$prog .= "<option value=''>- Select Program Type -</option>";

if ($stmt->rowCount() > 0) {
	while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
		$prog .= "<option value='{$row['programmetypeid']}'>{$row['name']}  - {$row['progtypecode']}</option>";
	}
} else {
	$prog .= "<option value=''>No Record Found</option>";
}
$prog .= "</select>";
?>
<!DOCTYPE html>
<html lang="en">
<head>

	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Adamawa State College of Technology, Innovation & Entrepreneurship Studies | Gulak</title>
	<!-- SweetAlert2 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

	<!-- SweetAlert2 JS -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
	<!-- Bootstrap -->
	<link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
	<!-- Font Awesome -->
	<link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	<!-- NProgress -->
	<script src="../vendors/jquery/dist/jquery.min.js"></script>
</head>
<body>
<div class="container">
			<div class="row">
				<div class="col-md-8 col-sm-12 col-xs-12">
					<div class="x_panel">
						<div class="x_title">
							<h2>Signup</h2>
								<?php echo $prog;	?>
								<br/>
							<div class="clearfix"></div>
						</div>
						<div class="x_content" id="page-component">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		 $('#pType').change(function() { 
			 var id = $(this).children("option:selected").val();
			 fetch(`fetchDept.php?prog=${id}`)
			     .then(res => res.text())
			     .then(html => {
			         document.querySelector('#page-component').innerHTML = html;
			  });
		 })
	</script>
</body>
</html>

