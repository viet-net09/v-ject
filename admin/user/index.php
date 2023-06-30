<?php
$baseUrl ='../';
//
    $title = 'Quản lý người dùng';
    require_once ('../layouts/header.php');

    $sql = "SELECT users.*, role.name as role_name FROM users LEFT JOIN role ON users.role_id = role.id WHERE users.deleted = 0";
    $data = executeResult($sql);
?>
<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <h4>Quản lý người dùng</h4>
    <a href="./edit.php"><button class="btn btn-success">Thêm tài khoản</button></a>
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
                        <td style="width: 50px"><a href="edit.php?id='.$item['id'].'"><button class="btn btn-warning">sửa
                        </button></a></td>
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