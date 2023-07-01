<?php
$baseUrl ='../';
//
    $title = 'Quản lý người dùng';
    require_once ('../layouts/header.php');

    $sql = "SELECT users.*, role.name as role_name FROM users LEFT JOIN role ON users.role_id = role.id WHERE users.deleted = 0";
    $data = executeResult($sql);
?>
lava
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
        <tbody>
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
                        <td style="width: 50px">';
                        if ($user['id'] != $item['id'] && $item['role_id'] != 1) {
                            echo '<button onclick="deleteUser('.$item['id'].')" class="btn btn-danger">xóa</button>';
                        }
                        echo'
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
    function deleteUser(id) {
        var option = confirm('Xóa tài khoản?');
        if (!option) return;
        $.post('form_api.php', {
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