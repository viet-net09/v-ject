<?php
$baseUrl ='../';
    $title = 'Danh mục sản phẩm';
    require_once ('../layouts/header.php');
    $id = $name = '';
    require_once ('form_update.php');
    if (isset($_GET['id'])) {
        $id = getGet('id');
        $sql = "SELECT * FROM category WHERE id = $id";
        $data = executeResult($sql, true);

        if ($data = null) {
            $name = $data['name'];
            # code...
        }
    
    }

    $sql = "SELECT * FROM category";
    $data = executeResult($sql);
?>
<link rel="stylesheet" href="<?=$baseUrl?>CSS/admin.css">
<div class="row" style="margin-top: 30px;">
    <div class="col-md-12" style="margin-bottom: 25px;"  >
        <h4>Danh mục sản phẩm</h4>
    </div>
    <div class="col-md-6">
        <form method="post" action="?" onsubmit="return validateFrom();">
						<div class="form-group">
							<label style="font-weight: bold;" for="usr">Tên Danh Mục</label>
							<input required="true" type="text" class="form-control" id="usr" name="name" value="<?=$name?>">
							<input type="text" name="id" value="<?=$id?>" hidden="true">
					    </div>
                    <button class="btn btn-success">Thêm danh mục</button>
        </form>
    </div>
   <div class="col-md-6 table-responsive">
    <table class="table table-bordered table-hover" style="margin-top: 30px; margin-bottom: 20px;">
        <thead>
            <th>STT</th>
            <th>TÊN DANH MỤC</th>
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
                        <td>'.$item['name'].'</td>
                        <td style="width: 50px"><a href="?id='.$item['id'].'"><button class="btn btn-warning">sửa
                        </button></a></td>
                        <td style="width: 50px">
                        <button onclick="deleteCategory('.$item['id'].')" class="btn btn-danger">xóa</button>
                        </td>
                    </tr>'    ;
             

            }
        ?>
        </tbody>
    </table>
   </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript">
    function deleteCategory(id) {
        var option = confirm('Xóa danh mục này?');
        if (!option) return;
        $.post('form_delete.php', {
            'id': id,
            'action': 'delete'
        }, function(data) {
            // Handle the response here
                if (data != null && data != '') {
                    alert(data);
                    return;
                }
                location.reload();
        });
    }
</script>

<?php
    require_once ('../layouts/footer.php');
?>