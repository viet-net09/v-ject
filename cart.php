<?php

	include_once('layouts/header.php');

	$cart = [];
	if(isset($_SESSION['cart'])) {
		$cart = $_SESSION['cart'];
	}
?>
<!-- body -->
<link rel="stylesheet" href="css/styles.css">
<div class="container">
	<div class="row">
	<table>
    <tr>
        <th>STT</th>
        <th>Thumbnail</th>
        <th>Tiêu đề</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Tổng tiền</th>
        <th></th>
    </tr>
<?php 
	if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
  }
  $index = 0;
  foreach($_SESSION['cart'] as $item){
    echo'<tr>
            <td>'.(++$index).'</td>
            <td><img src="'.$item['thumbnail'].'" style="height:80px"></td>
            <td>'.$item['title'].'</td>
            <td> <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($item['price']).'Đ</p></span>
			<p style="color: red; font-weight: bold;">'.number_format($item['discount']).'Đ</p></td>
            <td style="display: flex;">
            <button class="btn btn-light" style="border: solid 1px; border-radius: 0px;"  onclick="addMoreCart('.$item['id'].',-1)">-</button>
			<input aria-label="quantity" type="number" id="num_'.$item['id'].'" name="num" class="form-control"  value="'.$item['num'].'" min="1" style="max-width: 60px;border: solid 1px; border-radius: 0px" onchange="fixCartNum()">
            <button class="btn btn-light" style="border: solid 1px; border-radius: 0px;" onclick="addMoreCart('.$item['id'].',1)">+</button>			
            </td>
            <td>'.number_format($item['discount']*$item['num']).' Đ</td>
            <td><button class="btn-danger" onclick="updateCart('.$item['id'].',0)">Xóa</button></td>
        </tr>';
  }
?>
</table>
<a href="checkout.php">
<button type="button" class="btn btn-dark btn-block btn-lg"
    data-mdb-ripple-color="dark" style=" font-size:26px;">Register</button>
    </a>
</div>
</div>
</div>
<script type="text/javascript">
	function deleteCart(id) {
		$.post('api/api-product.php', {
			'action': 'delete',
			'id': id
		}, function(data) {
			location.reload()
		})
	}
	function fixCartNum(id) {
    $('#num_'+id).val(Math.abs($('#num_'+id).val()))
    updateCart(id,   $('#num_'+id).val())
}
function addMoreCart(id, delta) {
    num = parseInt($('#num_'+id).val())
    num += delta
    if(num<1) num = 1;
    $('#num_'+id).val(num)
    
    updateCart(id,num)
}
function updateCart(productId, num) {
    $.post('api/ajax_request.php', {
			'action': 'update_cart',
			'id': productId,
            'num': num
		}, function(data) {
			location.reload()
		})
    
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>