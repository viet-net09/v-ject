<?php
$baseUrl ='../';
    $title = 'Chi tiết đơn hàng';
    require_once ('../layouts/header.php');
    $orderId= getGet('id');
    $sql = "SELECT order_details.*,products.title, products.thumbnail FROM order_details LEFT JOIN products
     ON products.id = order_details.product_id WHERE order_details.order_id = $orderId ";
    $data = executeResult($sql);

    $sql = "SELECT * FROM orders WHERE id = $orderId";
    $orderItem = executeResult($sql, true);
?>

<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <h4>Chi tiết đơn hàng</h4>
    <a href="./edit.php"><button class="btn btn-success">Thêm tài khoản</button></a>
    <table class="table table-bordered table-hover" style="margin-top: 30px;">
        <thead>
            <th>STT</th>
            <th>THUMBNAIL</th>
            <th>TÊN SẢN PHẨM</th>
            <th>GIÁ</th>
            <TH>SỐ LƯỢNG</TH>
            <th>TỔNG GIÁ</th>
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
                        <td>'.$item['price'].'</td>
                        <td>'.$item['num'].'</td>
                        <td>'.$item['total_money'].'</td>
                        </td>
                    </tr> ';
            }
        ?>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>Tổng tiền</td>
            <td><?= $orderItem['total_money']?></td>
        </tr>
        </tbody>
    </table>
   </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    function markRead(id) {
        var option = confirm('Xóa sản phẩm?');
        if (!option) return;
        $.post('form_delete.php', {
            'id': id,
            'action': 'mark'
        }, function(data) {
            // Handle the response here
            if (data.success) {
                // User account was successfully deleted
                alert('Đã đánh dấu đã đọc.');
                // Perform any additional actions or page updates
                // For example, you can reload the page:
                location.reload();
            } else {
                // There was an error deleting the user account
                alert('Đã đánh dấu đã đọc.');
                location.reload();
            }
        });
    }
</script>

<?php
    require_once ('../layouts/footer.php');
?>