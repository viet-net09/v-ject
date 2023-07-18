<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
<link rel="icon" type="image/jpg" href="https://f18-zpc.zdn.vn/1443436288021792312/68283d447e56ae08f747.jpg">
</head>
<body>


    <?php
    require_once ('./layouts/header.php');
    if (isset($_GET['search'])) {
        $searchKeyword = $_GET['search'];

  
        require_once('untils/untillity.php');
        require_once('database/dbhelper.php');

    $sql = "SELECT * FROM category";
    $menuItem = executeResult($sql);
    
    $menuItems = executeResult($sql);
    
    $sql = "SELECT * FROM products WHERE title LIKE '%$searchKeyword%'";
    $lastItem = executeResult($sql);
    $cart = [];
    if(isset($_SESSION['cart'])) {
        $cart = $_SESSION['cart'];
    }
    $count = 0;
    foreach ($cart as $item) {
        $count += $item['num'];
    }?>
            </header>

      
<!-- Section-->

<section class="py-5">
<center><h1>Kết quả tìm kiếm</h1></center>
<div class="container px-4 px-lg-5 mt-5">
    <div class="row">
    <?php
        foreach ($lastItem as $item) {
            echo ' 
            <div class="col-md-3 col-6">
            <div class="col mb-5">
                <div class="card h-100">
                    <a href="detail.php?id='.$item['id'].'"> <img style"max-height:160px;"class="card-img-top" src="'.$item['thumbnail'].'" class="card-img-top" alt="" "></a>
                    <div class="card-body p-4">
                    <div class="text-center">
                       
                        <a href="detail.php?id='.$item['id'].'"><p style = "font-weight: bold;"><h5 class="fw-bolder">'.$item['title'].'</h5></p></a>
                        <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($item['price']).'Đ</p></span>
                        <p style="color: red; font-weight: bold;">'.number_format($item['discount']).'Đ</p>
                    </div>
                    </div>
                </div>
            </div>
            </div>';
        }
        if ($lastItem == null) {
            echo "Sản phẩm không tồn tại";
        }


    }
    ?>
                </div>
        </div>
        
    
       

        </section>
<?php require_once('./layouts/footer.php')?>
</body>
</html>
