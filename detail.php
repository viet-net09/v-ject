<?php

    require_once('./layouts/header.php');

$productId = getGet('id');

$sql = "SELECT products.*, category.name AS category_name FROM products
LEFT JOIN category ON products.category_id = category.id WHERE products.id = $productId";
$product = executeResult($sql, true);

$category_id = $product['category_id'];
$sql = "SELECT products.*, category.name AS category_name FROM products
LEFT JOIN category ON products.category_id = category.id ORDER BY products.updated_at DESC limit 0,4";
$lastItem = executeResult($sql);

?>
<style>
    a{
    text-decoration: none;
    color: black;
}

.buttons_added {
    opacity:1;
    display:inline-block;
    display:-ms-inline-flexbox;
    display:inline-flex;
    white-space:nowrap;
    vertical-align:top;
}
.is-form {
    overflow:hidden;
    position:relative;
    background-color:#f9f9f9;
    height:2.2rem;
    width:1.9rem;
    padding:0;
    text-shadow:1px 1px 1px #fff;
    border:1px solid #ddd;
}
.is-form:focus,.input-text:focus {
    outline:none;
}
.is-form.minus {
    border-radius:4px 0 0 4px;
}
.is-form.plus {
    border-radius:0 4px 4px 0;
}
.input-qty {
    background-color:#fff;
    height:2.2rem;
    text-align:center;
    font-size:1rem;
    display:inline-block;
    vertical-align:top;
    margin:0;
    border-top:1px solid #ddd;
    border-bottom:1px solid #ddd;
    border-left:0;
    border-right:0;
    padding:0;
}
.input-qty::-webkit-outer-spin-button,.input-qty::-webkit-inner-spin-button {
    -webkit-appearance:none;
    margin:0;
}

</style>

<section class="py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="row gx-4 gx-lg-5 align-items-center">
                    <div class="col-md-6"><img class="card-img-top mb-5 mb-md-0" src="<?=$product['thumbnail']?>"  alt="..." /></div>
                    <div class="col-md-6">
                        <div class="small mb-1">            
                            <a href="index.php">Trang chủ</a>
                            <a href="category.php?id=<?=$product['category_id']?>">
                            >> <?=$product['category_name']?></a>
                            >>  <?=$product['title']?> </div>
                            <h2><?=$product['title']?></h2>
                        <div class="fs-5 mb-5">
                            <span class="text-decoration-line-through"><?=number_format($product['price'])?>VND</span>
                            <span>  <?=number_format($product['discount'])?> VND</span>
                        </div>
                        <p class="lead"><?=$product['description']?></p>
                        <div class="d-flex">
                            <button class="btn btn-light" style="border: solid 1px; border-radius: 0px;"  onclick="addMoreCart(-1)">-</button>
                            <input aria-label="quantity" type="number" name="num" class="form-control" step="1" value="1" min="1" style="max-width: 90px;border: solid 1px; border-radius: 0px" onchange="fixCartNum()">
                            <button class="btn btn-light" style="border: solid 1px; border-radius: 0px;" onclick="addMoreCart(1)">+</button>
                            <button class="btn btn-outline-dark flex-shrink-0" type="button" onclick="addMoreCartt(<?=$product['id']?>,$('[name=num]').val())">
                                <i class="bi-cart-fill me-1"></i>
                                Thêm vào giỏ hàng 
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5 bg-light">
            <div class="container px-4 px-lg-5 mt-5">
        <h2 class="fw-bolder mb-4">Sản phẩm liên quan</h2>
            <div class="row">
                    <?php 
                        foreach ($lastItem as $item) {
                            echo ' 
                            <div class="col-md-3 col-6">
                            <div class="col mb-5">
                                <div class="card h-100">
                                <a href="detail.php?id='.$item['id'].'"><img class="card-img-top" src="'.$item['thumbnail'].'" class="card-img-top" alt="" "></a>
                                <div class="card-body p-4">
                                <div class="text-center">
                                        <p style = "font-weight: bold;">'.$item['category_name'].'</p>
                                        <a href="detail.php?id='.$item['id'].'"><p style = "font-weight: bold;"><h5 class="fw-bolder">'.$item['title'].'</h5></p></a>
                                        <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($item['price']).'Đ</p></span>
                                        <p style="color: red; font-weight: bold;">'.number_format($item['discount']).'Đ</p>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            </div>';
                        }
                    ?>
            
            </div>
        </div>
    
        </div>
        </section>

        </section>
<?php require_once('./layouts/footer.php')?>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
    
        <script>//<![CDATA[

$('input.input-qty').each(function() {
  var $this = $(this),
    qty = $this.parent().find('.is-form'),
    min = Number($this.attr('min')),
    max = Number($this.attr('max'))
  if (min == 0) {
    var d = 0
  } else d = min
  $(qty).on('click', function() {
    if ($(this).hasClass('minus')) {
      if (d > min) d += -1
    } else if ($(this).hasClass('plus')) {
      var x = Number($this.val()) + 1
      if (x <= max) d += 1
    }
    $this.attr('value', d).val(d)
  })
})
function addMoreCart(delta) {
    num = parseInt($('[name=num]').val())
    num += delta
    if(num<1) num = 1;
    $('[name=num]').val(num)
    
}
function addMoreCartt(productId, num) {
    $.post('api/ajax_request.php', {
			'action': 'cart',
			'id': productId,
            'num': num
		}, function(data) {
			location.reload()
		})
    
}

function fixCartNum() {
    $('[name=num]').val(Math.abs($('[name=num]').val()))
}

//]]></script>

    </body>
</html>
