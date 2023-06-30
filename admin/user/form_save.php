<?php
    if(!empty($_POST)) {
        $fullname = getPost('fullname');
        $email = getPost('email');
        $phone_number = getPost('phone_number');
        $address = getPost('address');
        $role_id = getPost('role_id');
        $password = getPost('password');
        $password = getSecurityMD5($password);
        $created_at = $updated_at = date('Y-m-d H:i:s');

        $sql = "SELECT * FROM users WHERE email = '$email'";
        $userItem = executeResult($sql, true);

        if($userItem == null) {
            $sql = "INSERT INTO users(fullname, email, phone_number, address, password, role_id, created_at, updated_at, deleted)
                                VALUES ('$fullname', '$email', '$phone_number', '$address', '$password', '$role_id', '$created_at', '$updated_at', 0)";
            execute($sql);
            $msg = 'Đăng ký thành công';
        }else{
            $msg = 'Email đã được đăng ký';
        }
    }
?>