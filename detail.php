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
<center><h1>Sản phẩm liên quan</h1></center>


      
        <!-- Section-->
        <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row">
                    <?php 
                        foreach ($lastItem as $item) {
                            echo ' 
                            <div class="col-md-3 col-6">
                            <div class="col mb-5">
                                <div class="card h-100">
                                <a href="detetil.php?id='.$item['id'].'"><img class="card-img-top" src="'.$item['thumbnail'].'" class="card-img-top" alt="" "></a>
                                <div class="card-body p-4">
                                <div class="text-center">
                                        <p style = "font-weight: bold;">'.$item['category_name'].'</p>
                                        <a href="detetil.php?id='.$item['id'].'"><p style = "font-weight: bold;"><h5 class="fw-bolder">'.$item['title'].'</h5></p></a>
                                        <span class="text-muted text-decoration-line-through"><p style="color: red; font-weight: bold;">'.number_format($item['price']).'VNĐ</p></span>
                                        <p style="color: red; font-weight: bold;">'.number_format($item['discount']).'VNĐ</p>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            </div>';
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
