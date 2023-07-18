<?php
session_start();
require_once ('../../untils/untillity.php');
require_once ('../../database/dbhelper.php');
require_once ('./login_process.php');
require_once ('./users.php');


	$user = getUserToken();
	if($user != null ) {
		header('Location: ../index.php ');
		die();
	}
	$admin = getAdminToken();
	if($admin != null){
		header('Location: ../home/index.php');
	}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đăng nhập</title>
	<link rel="stylesheet" href="CSS/authen.css">
	<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

	<!-- Popper JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../CSS/authen.css">
	<link rel="icon" type="image/jpg" href="https://f18-zpc.zdn.vn/1443436288021792312/68283d447e56ae08f747.jpg">
</head>
<body>
<div class="warpper">
<div class="from-box">
<div class="container">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h2 class="text-center">Đăng nhập</h2>
<?php

?>
			</div>
			<div class="panel-body">
				<form method="post">
					<div class="form-group">
					<h5  class="text-center" style="color: red;"><?= $msg?></h5>
					  <label for="email">Email</label>
					  <input required="true" type="email" class="form-control" id="email" name="email" value="<?=$email?>">
					</div>
					<div class="form-group">
					  <label for="pwd">Mật khẩu</label>
					  <input required="true" type="password" class="form-control" id="pwd" name="password">
					</div>
					<p>
						<a href="register.php">Đăng ký tài khoản mới</a>
					</p>
					<button type="submit" class="btn btn-success">Login</button>
				</form>
			</div>
		</div>
	</div>
</div>
</div>
</body>
</html>