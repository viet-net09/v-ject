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
			<div class="panel panel-primary">
				<div class="panel-body" style="width: auto; margin: 20px 30px; margin-top: 50px;">
					<form method="post">
						<div class="row">
							<div class="col-md-9 col-12" style="padding: 10px 10px;">
								<div class="form-group">
									<label for="usr">Tên sản phẩm</label>
									<input required="true" type="text" class="form-control" id="usr" name="title" value="<?=$title?>">
									<input type="text" name="id" value="<?=$id?>" hidden="true">
								</div>
								<div>
									<label for="address">Nội dung:</label>
									<textarea class="form-control" name="description" id="" cols="140" rows="10"><?=$description?></textarea>
								</div>
								<button class="btn btn-success">Lưu</button>
							</div>
							<div class="col-md-3 col-12">
								<div class="form-group">
									<label for="thumbnail">Thumbnail:</label>
									<input required="true" type="thumbnail" class="form-control" id="thumbnail" name="thumbnail" value="<?=$thumbnail?>"
									onchange="updateThumbnail()" >
								</div>
								<img  id="thumbnail_img" src="<?=$thumbnail?>" alt="" style="max-width: 200px; max-height: 200px; padding: 10px 10px;">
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
									<label for="price">Giá gốc:</label>
									<input required="true" type="number" class="form-control" id="price" name="price" value="<?=$price?>">
								</div>
								<div class="form-group">
									<label for="discount">Giảm giá:</label>
									<input required="true" type="number" class="form-control" id="discount" name="discount" value="<?=$discount?>">
								</div>
							</div>
						</div>
					</form>
				</div>
		</div>
	</div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    function updateThumbnail(id) {
		$('#thumbnail_img').attr('src',$('#thumbnail').val())
    }
</script>


<?php
    require_once ('../layouts/footer.php');
?>