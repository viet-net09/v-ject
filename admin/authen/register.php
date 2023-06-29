<?php
	require_once ('../../untils/untillity.php');
	require_once ('../../database/dbhelper.php');
	require_once ('./register_process.php');
?>
<!DOCTYPE html>
<html>
<head>
	<title>9th-food</title>
	<!-- Latest compiled and minified CSS -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

	<!-- Popper JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="../CSS/authen.css">
    <meta charset="utf-8">
    <link rel="icon" type="image/jpg" href="https://symbols.vn/wp-content/uploads/2021/12/Hinh-anh-Do-An-Chibi-doc-dao-nhat.jpg">
</head>
<body>
<div class="warpper">
	<div class="from-box">
		<div class="container">
			<div class="panel panel-primary" style="width: 480px; margin: 0px auto; margin-top: 50px;">
				<div class="panel-heading">
					<h2 class="text-center">Đăng kí</h2>
					<h5  class="text-center" style="color: red;" ><?= $msg ?></h5>
				</div>
				<div class="panel-body">
					<form method="post" onsubmit="return validateFrom">
						<div class="form-group">
							<label for="usr">Họ và tên</label>
							<input required="true" type="text" class="form-control" id="usr" name="fullname" value="<?=$fullname?>">
						</div>
						<div class="form-group">
							<label for="email">Email:</label>
							<input required="true" type="email" class="form-control" id="email" name="email" value="<?=$email?>">
						</div>
						<div class="form-group">
							<label for="pwd">Mật khẩu:</label>
							<input required="true" type="password" class="form-control" id="pwd" name="password" minlength="8">
						</div>
						<div class="form-group">
							<label for="confirmation_pwd">Nhập lại mật khẩu</label>
							<input required="true" type="password" class="form-control" id="confirmation_pwd">
						</div>
						<P>
							<a href="../authen/login.php">Đã có tài khoản</a>
						</P>
						<button type="submit" class="btn btn-success">Đăng kí</button>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(function () {
		$('form').submit(function validateFrom() {
			var pwd = $('#pwd').val()
			var confirmPwd = $('#confirmation_pwd').val()
			if(pwd != confirmPwd) {
				alert('Mat khau khong khop, vui long kiem tra lai!!!')
				return false
			}
			return true
		})
	})
</script>
</body>
</html>