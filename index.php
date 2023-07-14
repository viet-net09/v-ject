  
<?php require_once('./layouts/header.php')?>
<header class="bg-dark py-5">
            <div class=" px-4 px-lg-5 ">
            <div id="demo" class="carousel slide" data-ride="carousel">

<!-- Indicators -->
<ul class="carousel-indicators">
  <li data-target="#demo" data-slide-to="0" class="active"></li>
  <li data-target="#demo" data-slide-to="1"></li>
  <li data-target="#demo" data-slide-to="2"></li>
</ul>
<style>
     a{
    text-decoration: none;
    color: black;
    }
</style>
<!-- The slideshow -->
<div class="carousel-inner">
  <div class="carousel-item active">
    <img src="https://yummyday.vn/uploads/images/banh-mi-thit-nuong-6.jpg"
     alt="Los Angeles" style="width: 420px;max-width:450px; height: 100%; max-height:260px;display: block;margin-left: auto;margin-right: auto;width: 50%;">
  </div>
  <div class="carousel-item">
  <img src="https://posapp.vn/wp-content/uploads/2020/02/mojito-bac-ha.jpg "
     alt="Los Angeles" style="width: 420px;max-width:450px; height: 100%;max-height:260px;display: block;margin-left: auto;margin-right: auto;width: 50%;">
  </div>
  <div class="carousel-item">
  <img src="https://cdn.tgdd.vn/Files/2020/05/20/1256908/troi-mua-thu-lam-banh-xeo-kieu-mien-bac-gion-ngon-it-dau-mo-202005201034115966.jpg"
     alt="Los Angeles" style="width: 420px;max-width:450px; height: 100%;max-height:260px;display: block;margin-left: auto;margin-right: auto;width: 50%;">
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
                                <a href="detail.php?id='.$pItem['id'].'"> <img class="card-img-top" src="'.$pItem['thumbnail'].'" class="card-img-top" alt="" "></a>
                                <div class="card-body p-4">
                                <div class="text-center">
                                        <p style = "font-weight: bold;">'.$pItem['category_name'].'</p>
                                        <a href="detail.php?id='.$pItem['id'].'"><p style = "font-weight: bold;"><h5 class="fw-bolder">'.$pItem['title'].'</h5></p></a>
                                        <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($pItem['price']).'Đ</p></span>
                                        <p style="color: red; font-weight: bold;">'.number_format($pItem['discount']).'Đ</p>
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
        
    
       

        </section>
<?php require_once('./layouts/footer.php')?>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
