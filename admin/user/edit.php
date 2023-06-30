<?php
$baseUrl ='../';
    $title = 'Thêm/Sửa tài khoản người dùng';
    require_once ('../layouts/header.php');

	$msg = $fullname = $email = $phone_number = $address = $role_id ='';
	require_once ('form_save.php');
	$sql = "SELECT * FROM role";
	$roleItems = executeResult($sql);

?>
<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <h4>Thêm/Sửa tài khoản người dùng</h4>
    <div class="warpper">
	<div class="from-box">
		<div class="container">
			<div class="panel panel-primary" style="width: 480px; margin: 0px auto; margin-top: 50px;">
				<div class="panel-heading">
					<h5  class="text-center" style="color: red;" ><?= $msg ?></h5>
				</div>
				<div class="panel-body">
					<form method="post" onsubmit="return validateFrom">
						<div class="form-group">
							<label for="usr">Họ và tên</label>
							<input required="true" type="text" class="form-control" id="usr" name="fullname" value="<?=$fullname?>">
						</div>
						<div class="form-group">
							<label for="usr">Role</label>
							<select class="form-control" id="role_id" name="role_id" required="true">
							<option value="">Chọn</option>
							<?php 
								foreach($roleItems as $role){
									if ($role['id'] == $role_id) {
									echo'<option selected value="'.$role['id'].'">'.$role['name'].'</option>';
									}else{
									echo'<option value="'.$role['id'].'">'.$role['name'].'</option>';
									}
								}
							?>
							</select>			
						</div>
						<div class="form-group">
							<label for="email">Email:</label>
							<input required="true" type="email" class="form-control" id="email" name="email" value="<?=$email?>">
						</div>
                        <div class="form-group">
							<label for="phone_number">SĐT:</label>
							<input required="true" type="tel" class="form-control" id="phone_number" name="phone_number" value="<?=$phone_number?>">
						</div>
                        <div class="form-group">
							<label for="address">Địa chỉ:</label>
							<input required="true" type="address" class="form-control" id="address" name="address" value="<?=$address ?>">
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
   </div>
</div>

<?php
    require_once ('../layouts/footer.php');
?>