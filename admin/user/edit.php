<?php
$baseUrl ='../';
    $title = 'Thêm/Sửa tài khoản người dùng';
    require_once ('../layouts/header.php');
?>
<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <h4>Quản lý người dùng</h4>
    <button class="btn btn-success">Thêm tài khoản</button>
    <table class="table table-bordered table-hover" style="margin-top: 30px;">
        <thead>
            <th>STT</th>
            <th>HỌ VÀ TÊN</th>
            <th>EMAIL</th>
            <th>SĐT</th>
            <th>ĐỊA CHỈ</th>
            <th>QUYỀN</th>
            <th style="width: 50px"></th>
            <th style="width: 50px"></th>
        </thead>
        <?php
        $index = 0;
            foreach($data as $item) {
                echo 
                   '<tr>
                        <td>'.(++$index).'</td>
                        <td>'.$item['fullname'].'</td>
                        <td>'.$item['email'].'</td>
                        <td>'.$item['phone_number'].'</td>
                        <td>'.$item['address'].'</td>
                        <td>'.$item['role_name'].'</td>
                        <td style="width: 50px"><button class="btn btn-warning">sửa
                        </button></td>
                        <td style="width: 50px"><button class="btn btn-danger">xóa
                        </button></td>
                    </tr> ';
            }
        ?>
    </table>
   </div>
</div>

<?php
    require_once ('../layouts/footer.php');
?>