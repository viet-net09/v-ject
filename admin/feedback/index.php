<?php
$baseUrl ='../';
    $title = 'Quản lý phản hồi';
    require_once ('../layouts/header.php');
    
    $sql = "SELECT * FROM feedback ORDER BY status ASC, updated_at DESC";
    $data = executeResult($sql);
?>

<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
   <div class="col-md-12 table-responsive">
    <h4>Quản lý phản hồi</h4>
    <a href="./edit.php"><button class="btn btn-success">Thêm tài khoản</button></a>
    <table class="table table-bordered table-hover" style="margin-top: 30px;">
        <thead>
            <th>STT</th>
            <th>HỌ</th>
            <th>TÊN</th>
            <TH>EMAIL</TH>
            <th>SĐT</th>
            <th>MÓN</th>
            <th>NỘI DUNG</th>
            <th>NGÀY TẠO</th>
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
                        <td>'.$item['firstname'].'</td>
                        <td>'.$item['lastname'].'</td>
                        <td>'.$item['email'].'</td>
                        <td>'.$item['phone_number'].'</td>
                        <td>'.$item['subject_name'].'</td>
                        <td>'.$item['note'].'</td>
                        <td>'.$item['created_at'].'</td>
                        <td style="width: 50px">';
                        if ($item['status']==0) {
                            echo ' <button onclick="markRead('.$item['id'].')" class="btn btn-danger">Đã đọc</button>';
                            # code...
                        }
                       echo '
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