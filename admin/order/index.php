<?php
$baseUrl ='../';
    $title = 'Quản lý đơn hàng';
    require_once ('../layouts/header.php');
    $sql = "SELECT * FROM orders ORDER BY status ASC, order_date DESC";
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
            <th>HỌ VÀ TÊN</th>
            <TH>EMAIL</TH>
            <th>SĐT</th>
            <th>ĐỊA CHỈ</th>
            <th>NỘI DUNG</th>
            <th>NGÀY TẠO</th>
            <th>TỔNG TIỀN</th>
            <th style="width: 120px"></th>
        </thead>
        <tbody>
        <?php
        $index = 0;
            foreach($data as $item) {
                echo 
                   '<tr>
                        <td>'.(++$index).'</td>
                        <td>'.$item['fullname'].'</td>
                        <td><a href="detail.php?id='.$item['id'].'">'.$item['email'].'</a></td>
                        <td>'.$item['phone_number'].'</td>
                        <td>'.$item['address'].'</td>
                        <td>'.$item['note'].'</td>
                        <td>'.$item['order_date'].'</td>
                        <td>'.$item['total_money'].'</td>
                        <td style="width: 50px">';
                        if ($item['status']==0) {
                            echo ' <button onclick="changeStatus('.$item['id'].',1)" class="btn btn-success">Approve</button>';
                            # code...';
                            echo ' <button onclick="changeStatus('.$item['id'].',2)" class="btn btn-danger">Cancel</button>';
                            
                        }else if ($item['status']==1){
                            # code...
                            echo '<label class= "badge badge-success" style="color: green;">Approved</label>';
                        }else {
                            echo '<label class= "badge badge-danger" style="color: red;">Cancel</label>';
                        }
                       echo ' </td>
                    </tr> ';
            }
        ?>
        </tbody>
    </table>
   </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    function changeStatus(id,status) {
        $.post('form_deleted.php', {
            'id': id,
            'status' : status,

            'action': 'update'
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