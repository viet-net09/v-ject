<?php
//
    session_start();
    require_once('untils/untillity.php');
    require_once('database/dbhelper.php');
    $baseUrl = './'; 

//đăng nhập
$user = getUserToken();
if($user == null){
    header('Location:'.$baseUrl.' ./admin/authen/login.php');
    die();
}
$sql = "SELECT * FROM category";
$menuItem = executeResult($sql);

$menuItems = executeResult($sql);

$sql = "SELECT products.*, category.name AS category_name FROM products
LEFT JOIN category ON products.category_id = category.id ORDER BY products.updated_at DESC limit 0,12";
$lastItem = executeResult($sql);
$cart = [];
if(isset($_SESSION['cart'])) {
	$cart = $_SESSION['cart'];
}
$count = 0;
foreach ($cart as $item) {
	$count += $item['num'];
}


?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>The Stepmber</title>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">

	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

	<!-- Popper JS -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

	<!-- Latest compiled JavaScript -->
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
        <!-- Favicon-->
      
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css " rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link rel="stylesheet" href="./admin/CSS/admin.css";>
        <link rel="icon" type="image/jpg" href="https://f18-zpc.zdn.vn/1443436288021792312/68283d447e56ae08f747.jpg">
    <body>
        
        <!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="index.php">The September</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                       

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Người dùng</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li class="nav-item"><a class="dropdown-item" aria-current="page" href="index.php">Trang chủ</a></li>

                                <li><hr class="dropdown-divider" /></li>
                                <li class=""><a class="dropdown-item" href="<?=$baseUrl?>admin/authen/logout.php">Đăng xuất</a></li>
                                <li><a class="dropdown-item" href="<?=$baseUrl?>wheel/index.php">"Ăn gì cũng được"</a></li>
                            </ul>
                        </li>
                        <?php
                            foreach ($menuItem as $item ) {
                                echo '<li><a class="nav-link" href="category.php?id='.$item['id'].'">'.$item['name'].'</a></li>';
                            }
                        ?>
                    </ul>
                    <?php
                        if (!isset($_SESSION['cart'])) {
                            $_SESSION['cart'] = [];
                        }
                        $count = 0;

                        foreach($_SESSION['cart'] as $item){
                            $count += $item['num'];
                        }
                    ?>
     
    <form action="search.php" method="get" >
    
        <input type="text" id="search" name="search"  placeholder="Tìm kiếm" required>
        <input type="submit" value="Tìm">
    </form>
  

                    <a href="cart.php">  
                        <button class="btn btn-outline-dark" >
                        <i class="bi-cart-fill me-1"></i>
                            Giỏ hàng
                            <span class="badge bg-dark text-white ms-1 rounded-pill"><?=$count?></span>
                        </button>
                    </a>
                  
                </div>
            </div>
        </nav>
