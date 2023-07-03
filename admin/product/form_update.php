<?php
if (!empty($_POST)) {
    $id = getPost('id');
    $title = getPost('title');
    $price = getPost('price');
    $discount = getPost('discount');
    $thumbnail = getPost('thumbnail');
    $description = getPost('description');
    $category_id = getPost('category_id');
    $created_at = $updated_at = date('Y-m-d H:i:s');
    # code...
    if ($id > 0) {
        //update
        $sql = "UPDATE products SET  category_id = '$category_id' ,title = '$title',
         price = '$price', discount = '$discount', thumbnail =  '$thumbnail',
        description = '$description', created_at = '$created_at', updated_at =  '$updated_at', deleted = 0
        WHERE id = $id ";
       
execute($sql);
$msg = "cập nhập thành công";
    } else {
        //INSERT
        $sql = "INSERT INTO products (title, price, discount, thumbnail, description, category_id, created_at, updated_at, deleted)
        VALUES ('$title', '$price', '$discount', '$thumbnail', '$description', '$category_id', '$created_at', '$updated_at', 0)";
execute($sql);
$msg = "thêm mới thành công";
    }
}