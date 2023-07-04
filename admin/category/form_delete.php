<?php
//
    session_start();
    require_once('../../untils/untillity.php');
    require_once('../../database/dbhelper.php');
//đăng nhập
    $user = getUserToken();
    if($user == null){
        die();
    }

    if (!empty($_POST)) {
        $action = getPost('action');

        switch ($action) {
            case 'delete':
                deleteCategory();
                break;
        }
        # code...
    }
    function deleteCategory() {
        $id = getPost('id');
        $sql = "SELECT count(*) AS total FROM products WHERE category_id = $id AND deleted = 0";
        $data = executeResult($sql, true);
        $total = $data['total'];
        if($total > 0) {
            echo 'Danh mục có sản phẩm, không thể xóa';
            die();
        }
        $id = getPost('id');
        $sql = "DELETE FROM category WHERE id = $id";
        execute($sql);
    }
?>