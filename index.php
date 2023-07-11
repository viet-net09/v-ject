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

   
<?php require_once('./layouts/header.php')?>

      
        <!-- Section-->
        <section class="py-5">
        <center><h1>Các món mới</h1></center>
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row">
                    <?php 
                        foreach ($lastItem as $item) {
                            echo ' 
                            <div class="col-md-3 col-6">
                            <div class="col mb-5">
                                <div class="card h-100">
                                <img class="card-img-top" src="'.$item['thumbnail'].'" class="card-img-top" alt="" ">
                                <div class="card-body p-4">
                                <div class="text-center">
                                        <p style = "font-weight: bold;">'.$item['category_name'].'</p>
                                        <p style = "font-weight: bold;"><h5 class="fw-bolder">'.$item['title'].'</h5></p>
                                        <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($item['price']).'VNĐ</p></span>
                                        <p style="color: red; font-weight: bold;">'.number_format($item['discount']).'VNĐ</p>
                                    </div>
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
                            echo '
                            <div class="col-md-3 col-6">
                            <div class="col mb-5">
                                <div class="card h-100">
                                <img class="card-img-top" src="'.$pItem['thumbnail'].'" class="card-img-top" alt="" ">
                                <div class="card-body p-4">
                                <div class="text-center">
                                        <p style = "font-weight: bold;">'.$pItem['category_name'].'</p>
                                        <p style = "font-weight: bold;"><h5 class="fw-bolder">'.$pItem['title'].'</h5></p>
                                        <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($pItem['price']).'VNĐ</p></span>
                                        <p style="color: red; font-weight: bold;">'.number_format($pItem['discount']).'VNĐ</p>
                                    </div> 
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
<?php require_once('./layouts/footer.php')?>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
