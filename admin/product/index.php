<?php
$baseUrl ='../';
    $title = 'Quản lý sản phẩm';
    require_once ('../layouts/header.php');
    $sql = "SELECT products.*, category.name as category_name FROM products LEFT JOIN category ON products.category_id = category.id AND products.deleted = 0";
    $data = executeResult($sql);
?>
<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <h4>Quản lý sản phẩm</h4>
    
    <a href="./edit.php"><button class="btn btn-success">Thêm sản phẩm</button></a>
    <table class="table table-bordered table-hover" style="margin-top: 30px;">
        <thead>
            <th>STT</th>
            <th>Thumbnail</th>
            <th>Tên sản phẩm</th>
            <th>Giá gốc</th>
            <th>Giá</th>
            <th>Danh mục</th>
            <th style="width: 50px"></th>
            <th style="width: 50px"></th>
            
        </thead>
        <tbody>
        <?php
        $index = 0;
            foreach($data as $item) {
                echo 
                   '<tr>
                        <td>'.(++$index).'</td>
                        <td><img src="'.$item['thumbnail'].'" alt="" style="height:160px"></td>
                        <td>'.$item['title'].'</td>
                        <td>'.number_format($item['price']).'VNĐ</td>
                        <td>'.number_format($item['discount']).'VNĐ</td>
                        <td>'.$item['category_name'].'</td>
                        <td style="width: 50px"><a href="edit.php?id='.$item['id'].'"><button class="btn btn-warning">sửa
                        </button></a></td>
                        <td style="width: 50px">
                        
                           <button onclick="deleteProduct('.$item['id'].')" class="btn btn-danger">xóa</button>
                       
                        </td>
                    </tr> ';
            }
        ?>
        </tbody>
    </table>
   </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    function deleteProduct(id) {
        var option = confirm('Xóa sản phẩm?');
        if (!option) return;
        $.post('form_delete.php', {
            'id': id,
            'action': 'delete'
        }, function(data) {
            // Handle the response here
            if (data.success) {
                // User account was successfully deleted
                alert('Tài khoản đã được xóa thành công.');
                // Perform any additional actions or page updates
                // For example, you can reload the page:
                location.reload();
            } else {
                // There was an error deleting the user account
                alert('Tài khoản đã được xóa thành công.');
                location.reload();
            }
        });
    }
</script>

<?php
    require_once ('../layouts/footer.php');
?>