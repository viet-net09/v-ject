<?php
$baseUrl ='../';
    $title = 'Thêm/Sửa sản phẩm';
    require_once ('../layouts/header.php');

	$msg = $id = $thumbnail = $title = $price = $discount = $category_id = $description ='';
	require_once ('form_update.php');

	$id = getGet('id');
 
if($id != '' && $id > 0 ) {
	$sql = "SELECT * FROM products WHERE id = $id AND deleted = 0";
	$userItem = executeResult($sql, true);
	if($userItem != null) {
		$thumbnail = $userItem['thumbnail'];
        $title = $userItem['title'];
        $price = $userItem['price'];
        $discount = $userItem['discount'];
        $category_id = $userItem['category_id'];
        $description = $userItem['description'];
	}else{
		$id = 0;
	}
}else{
	$id = 0;
}
	$sql = "SELECT * FROM category";
	$categoryItems = executeResult($sql);

?>
<link rel="stylesheet" href="../CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <a href="./index.php"><h4>Thêm/Sửa tài khoản người dùng</h4></a>
    <h5  class="text-center" style="color: red;" ><?= $msg ?></h5>
    <div class="warpper">
	<div class="from-box">
		<div class="container">
			<div class="panel panel-primary" style="width: 480px; margin: 0px auto; margin-top: 50px;">
				<div class="panel-heading">
				</div>
				<div class="panel-body">
					<form method="post">
						<div class="form-group">
							<label for="usr">Tên sản phẩm</label>
							<input required="true" type="text" class="form-control" id="usr" name="title" value="<?=$title?>">
							<input type="text" name="id" value="<?=$id?>" hidden="true">
						</div>
						<div class="form-group">
							<label for="usr">Danh mục sản phẩm</label>
							<select class="form-control" id="category_id" name="category_id" required="true">
							<option value="">Chọn</option>
							<?php 
								foreach($categoryItems as $item){
									if ($item['id'] == $category_id) {
									echo'<option selected value="'.$item['id'].'">'.$item['name'].'</option>';
									}else{
									echo'<option value="'.$item['id'].'">'.$item['name'].'</option>';
									}
								}
							?>
							</select>			
						</div>
						<div class="form-group">
							<label for="thumbnail">Thumbnail:</label>
							<input required="true" type="thumbnail" class="form-control" id="thumbnail" name="thumbnail" value="<?=$thumbnail?>">
						</div>
                        <div class="form-group">
							<label for="price">Giá gốc:</label>
							<input required="true" type="number" class="form-control" id="price" name="price" value="<?=$price?>">
						</div>
                        <div class="form-group">
							<label for="discount">Giảm giá:</label>
							<input required="true" type="number" class="form-control" id="discount" name="discount" value="<?=$discount?>">
						</div>
                        <div class="form-group">
							<label for="address">Nội dung:</label>
							<textarea name="description" id="" cols="62" rows="5"><?=$description?></textarea>
						</div>
						<button type="submit" class="btn btn-success">Lưu</button>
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