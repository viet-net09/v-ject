<?php
$baseUrl ='../';
    $title = 'Thêm/Sửa tài khoản người dùng';
    require_once ('../layouts/header.php');

	$id = $msg = $fullname = $email = $phone_number = $address = $role_id ='';
	require_once ('form_update.php');

	$id = getGet('id');
if($id != '' && $id > 0 ) {
	$sql = "SELECT * FROM users WHERE id = '$id'";
	$userItem = executeResult($sql, true);
	if($userItem != null) {
		$$fullname = $userItem['fullname'];
        $email = $userItem['email'];
        $phone_number = $userItem['phone_number'];
        $address = $userItem['address'];
        $role_id = $userItem['role_id'];
        
	}else{
		$id = 0;
	}
}else{
	$id = 0;
}
	$sql = "SELECT * FROM role";
	$roleItems = executeResult($sql);

?>
<link rel="stylesheet" href="../CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <a href="./index.php"><h4>Thêm/Sửa tài khoản người dùng</h4></a>
    <div class="warpper">
	<div class="from-box">
		<div class="container">
			<div class="panel panel-primary" style="width: 480px; margin: 0px auto; margin-top: 50px;">
				<div class="panel-heading">
					<h5  class="text-center" style="color: red;" ><?= $msg ?></h5>
				</div>
				<div class="panel-body">
					<form method="post" onsubmit="return validateFrom();">
						<div class="form-group">
							<label for="usr">Họ và tên</label>
							<input required="true" type="text" class="form-control" id="usr" name="fullname" value="<?=$fullname?>">
							<input type="text" name="id" value="<?=$id?>" hidden="true">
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
							<input <?=($id > 0?'':'required="true"')?> type="password" class="form-control" id="pwd" name="password" minlength="8">
						</div>
						<div class="form-group">
							<label for="confirmation_pwd">Nhập lại mật khẩu</label>
							<input <?=($id > 0?'':'required="true"')?> type="password" class="form-control" id="confirmation_pwd">
						</div>

						<button type="submit" class="btn btn-success">Cập nhập</button>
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