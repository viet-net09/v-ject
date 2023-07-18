<?php

	include_once('layouts/header.php');

	$cart = [];
	if(isset($_SESSION['cart'])) {
		$cart = $_SESSION['cart'];
	}
?>
<!-- body -->
<link rel="stylesheet" href="css/styles.css">
<div class="container py-5 h-100">

    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12">
        <div class="card card-registration card-registration-2" style="border-radius: 15px;">
          <div class="card-body p-0">
          <form  method="post" onsubmit="return completeCheckout();">

            <div class="row g-0">
              <div class="col-md-6">
                <div class="p-5" >
                <div class="form-group">
				  <input required="true" type="text" class="form-control" id="usr" name="fullname" placeholder="Nhập họ * tên">
				</div>
				<div class="form-group">
				  <input required="true" type="email" class="form-control" id="email" name="email" placeholder="Nhập email">
				</div>
				<div class="form-group">
				  <input required="true" type="tel" class="form-control" id="phone"name="phone" placeholder="Nhập sdt">
				</div>
				<div class="form-group">
				  <input type="text" class="form-control" id="address" name="address" placeholder="Nhập địa chỉ">
				</div>
                <div class="form-group">
                  <textarea class="form-group"  name="note" cols="40" rows="3" placeholder="Nhập nội dung"></textarea>
				</div>
                </div>
            </div>
            
                    
              <div class="col-md-6">
                <div class="p-5" >

	<table>
    <tr>
        <th>STT</th>
        <th>Thumbnail</th>
        <th>Tiêu đề</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Tổng tiền</th>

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
            <td>
			'.$item['num'].'
            </td>
            <td>'.number_format($item['discount']*$item['num']).' Đ</td>
         
        </tr>';
  }
?>
</table>
<a href="checkout.php">
<button type="button" class="btn btn-dark btn-block btn-lg"
    data-mdb-ripple-color="dark" style=" font-size:26px;" onclick="completeCheckout()">Thanh toán</button>
</a>
        
                
              </div>
            </div>
            </form> 
          </div>
        </div>
      </div>
    </div>

</div>

<script type="text/javascript">

function completeCheckout() {
    $.post('api/ajax_request.php',{
        'action' : 'checkout',
        'fullname': $('[name=fullname]').val(),
        'email': $('[name=email]').val(),
        'phone_number': $('[name=phone]').val(),
        'address': $('[name=address]').val(),
        'note': $('[name=note]').val(),
    }, function() {
			window.open('complete.php','_self');
		})
    return false;
}
</script>
<?php
	include_once('layouts/footer.php');
?>