<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Trang chủ - Đặt ngay</title>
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
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Trang chủ</a></li>
                        <?php
                            foreach ($menuItem as $item ) {
                                echo '<li><a class="nav-link" href="category.php?id='.$item['id'].'">'.$item['name'].'</a></li>';
                            }
                        ?>
                        <li class="nav-item"><a class="nav-link" href="#!">Tổng quan</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Shop</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#!">Tất cả sản phẩm</a></li>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item" href="#!">Sản phẩm bán chạy</a></li>
                                <li><a class="dropdown-item" href="#!">Sản phẩm mới</a></li>
                            </ul>
                        </li>
                    </ul>
                    <form class="d-flex">
                        <button class="btn btn-outline-dark" type="submit">
                            <i class="bi-cart-fill me-1"></i>
                            Giỏ hàng
                            <span class="badge bg-dark text-white ms-1 rounded-pill">0</span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
        <!-- Header-->
        <header class="bg-dark py-5">
            <div class=" px-4 px-lg-5 ">
            <div id="demo" class="carousel slide" data-ride="carousel">

<!-- Indicators -->
<ul class="carousel-indicators">
  <li data-target="#demo" data-slide-to="0" class="active"></li>
  <li data-target="#demo" data-slide-to="1"></li>
  <li data-target="#demo" data-slide-to="2"></li>
</ul>

<!-- The slideshow -->
<div class="carousel-inner">
  <div class="carousel-item active">
    <img src="https://cdn.tgdd.vn/Files/2021/10/23/1392936/huong-dan-chi-tiet-cach-lam-mien-tron-thit-bo-kieu-han-quoc-202112301225177254.jpg"
     alt="Los Angeles" style="width: 420px; height: 100%;display: block;margin-left: auto;margin-right: auto;width: 50%;">
  </div>
  <div class="carousel-item">
  <img src="https://cdn.tgdd.vn/Files/2021/10/23/1392936/huong-dan-chi-tiet-cach-lam-mien-tron-thit-bo-kieu-han-quoc-202112301225177254.jpg"
     alt="Los Angeles" style="width: 420px; height: 100%;display: block;margin-left: auto;margin-right: auto;width: 50%;">
  </div>
  <div class="carousel-item">
  <img src="https://cdn.tgdd.vn/Files/2021/10/23/1392936/huong-dan-chi-tiet-cach-lam-mien-tron-thit-bo-kieu-han-quoc-202112301225177254.jpg"
     alt="Los Angeles" style="width: 420px; height: 100%;display: block;margin-left: auto;margin-right: auto;width: 50%;">
  </div>
</div>

<!-- Left and right controls -->
<a class="carousel-control-prev" href="#demo" data-slide="prev">
  <span class="carousel-control-prev-icon"></span>
</a>
<a class="carousel-control-next" href="#demo" data-slide="next">
  <span class="carousel-control-next-icon"></span>
</a>

</div>
                
            </div>
        </header>