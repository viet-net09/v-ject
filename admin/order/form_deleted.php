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
            case 'update':
                updateStatus();
                break;
        }
        # code...
    }
    function updateStatus() {
        $id = getPost('id');
        $status = getPost('status');

        $sql = "UPDATE orders SET status = $status
        WHERE id = $id";
        execute($sql);
    }
?>