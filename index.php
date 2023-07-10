<?php
//
    session_start();
    require_once('untils/untillity.php');
    require_once('database/dbhelper.php');
//đăng nhập

$sql = "SELECT * FROM category";
$menuItem = executeResult($sql);

$menuItems = executeResult($sql);

$sql = "SELECT products.*, category.name AS category_name FROM products
LEFT JOIN category ON products.category_id = category.id ORDER BY products.updated_at DESC limit 0,12";
$lastItem = executeResult($sql);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Trang chủ - Đặt ngay</title>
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
            <div class="container px-4 px-lg-5 my-5">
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
     alt="Los Angeles" style="width: 420px; height: 100%;">
  </div>
  <div class="carousel-item">
    <img src="https://nhaphonet.vn/wp-content/uploads/2023/04/com-tam-sa-bi-chuong-da-lat-2.jpg" 
    alt="Chicago" style="width: 420px; height: 100%;">
  </div>
  <div class="carousel-item">
    <img src="https://cdn3.ivivu.com/2022/08/B%C3%BAn-ch%E1%BA%A3-Tuy%E1%BA%BFt-34-2.jpg"
     alt="New York" style="width: 420px; height: 100%;">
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
      
        <!-- Section-->
        <section class="py-5">
        <center><h1>Các món mới</h1></center>
        <div class="container px-4 px-lg-5 mt-5">
            <div class="col mb-5">
            <div class="row">
                <?php 
                    foreach ($lastItem as $item) {
                        echo ' <div class="col-md-3 col-6">
                        <div class="col mb-5">
                            <div class="card h-100">
                                    <img src="'.$item['thumbnail'].'" class="card-img-top" alt="" style="width: 100%; height:100px">
                                <div class="card-body p-4">
                                <p style = "font-weight: bold;">'.$item['category_name'].'</p>
                                <p style = "font-weight: bold;">'.$item['title'].'</p>
                                <p style="color: red; font-weight: bold;">'.number_format($item['discount']).'VNĐ</p>
                                </div>
                            </div>
                        </div>
                </div>';
                    }
                ?>
                    <?php
                $conunt = 0;
                    foreach($menuItems as $item){
                        $sql = "SELECT products.*, category.name AS category_name FROM products
                        LEFT JOIN category ON products.category_id = category.id WHERE products.category_id =".$item['id']."
                        ORDER BY products.updated_at DESC limit 0,4";
                        $items = executeResult($sql);
                        if ($items == null || count($items)< 4) continue;
                            # code..
                        
                    
                ?>
                 <center><h1><?=$item['name']?></h1></center>
                <?php 
                    foreach ($items as $pItem) {
                        echo ' <div class="col-md-3 col-6">
                        <div class="col mb-5">
                            <div class="card h-100">
                                    <img src="'.$pItem['thumbnail'].'" class="card-img-top" alt="" style="width: 100%; height:100px">
                                <div class="card-body p-4">
                                <p style = "font-weight: bold;">'.$pItem['category_name'].'</p>
                                <p style = "font-weight: bold;">'.$pItem['title'].'</p>
                                <p style="color: red; font-weight: bold;">'.number_format($pItem['discount']).'VNĐ</p>
                                </div>
                            </div>
                        </div>
                </div>';
            }
                ?>
           <?php
                    }
            ?>
            </div>
            </div>
        </div>
    
       

            <div class="container px-4 px-lg-5 mt-5">
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Product image-->
                            <img class="card-img-top" src="https://tuhoctiengtrung.vn/wp-content/uploads/2019/08/hinh-anh-gioi-thieu-mon-an-viet-nam-bang-tieng-trung-4.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Bánh chưng</h5>
                                    <!-- Product price-->
                                    40.000 - 60.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm lựa chọn</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Sale badge-->
                            <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                            <!-- Product image-->
                            <img class="card-img-top" src="https://beptueu.vn/hinhanh/tintuc/top-15-hinh-anh-mon-an-ngon-viet-nam-khien-ban-khong-the-roi-mat-1.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Bánh mì thịt nướng</h5>
                                    <!-- Product reviews-->
                                    <div class="d-flex justify-content-center small text-warning mb-2">
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                    </div>
                                    <!-- Product price-->
                                    <span class="text-muted text-decoration-line-through">30.000</span>
                                    25.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm vào giỏ hàng</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Sale badge-->
                            <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                            <!-- Product image-->
                            <img class="card-img-top" src="https://d13jio720g7qcs.cloudfront.net/images/guides/origin/5f0fe05b4ac8e.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Phở ngan</h5>
                                    <!-- Product price-->
                                    <span class="text-muted text-decoration-line-through">50.000</span>
                                    35.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm vào giỏ hàng</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Product image-->
                            <img class="card-img-top" src="https://images.foody.vn/res/g108/1070676/prof/s640x400/foody-upload-api-foody-mobile-bun-dau-cv-210325154255.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Bún chả</h5>
                                    <!-- Product reviews-->
                                    <div class="d-flex justify-content-center small text-warning mb-2">
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                    </div>
                                    <!-- Product price-->
                                    25.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm vào giỏ hàng</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Sale badge-->
                            <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                            <!-- Product image-->
                            <img class="card-img-top" src="https://beptueu.vn/hinhanh/tintuc/banh-cuon-hinh-anh-mon-an-dac-san-viet-nam.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Bánh cuốn</h5>
                                    <!-- Product price-->
                                    <span class="text-muted text-decoration-line-through">40.000</span>
                                    25.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm vào giỏ hàng</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Product image-->
                            <img class="card-img-top" src="https://th.bing.com/th/id/OIP.Skuz-xI_nmfj47B2aZ8jhgHaJ4?pid=ImgDet&rs=1" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Xôi ngũ sắc</h5>
                                    <!-- Product price-->
                                    30.000 - 50.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm lựa chọn</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Sale badge-->
                            <div class="badge bg-dark text-white position-absolute" style="top: 0.5rem; right: 0.5rem">Sale</div>
                            <!-- Product image-->
                            <img class="card-img-top" src="https://img.taste.com.au/p2JJWGhF/w1200-h630-cfill/taste/2018/01/beef-mince-rice-paper-rolls-134339-1.jpg" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Phở cuốn</h5>
                                    <!-- Product reviews-->
                                    <div class="d-flex justify-content-center small text-warning mb-2">
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                    </div>
                                    <!-- Product price-->
                                    <span class="text-muted text-decoration-line-through">60.000</span>
                                    55.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm vào giỏ hàng</a></div>
                            </div>
                        </div>
                    </div>
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Product image-->
                            <img class="card-img-top" src="https://th.bing.com/th/id/OIP.cbE2zjwE7vENfp8MC8HPKQHaHa?pid=ImgDet&rs=1" alt="..." />
                            <!-- Product details-->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name-->
                                    <h5 class="fw-bolder">Nem lụi</h5>
                                    <!-- Product reviews-->
                                    <div class="d-flex justify-content-center small text-warning mb-2">
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                    </div>
                                    <!-- Product price-->
                                    50.000
                                </div>
                            </div>
                            <!-- Product actions-->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="#">Thêm vào giỏ hàng</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer-->
        <footer class="py-5 bg-dark">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; Your Website 2023</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
