<?php
    if(!empty($_POST)) {
        $id = getPost('id');
        $fullname = getPost('fullname');
        $email = getPost('email');
        $phone_number = getPost('phone_number');
        $address = getPost('address');
        $role_id = getPost('role_id');
        $password = getPost('password');
        if ($password != '') {
            $password = getSecurityMD5($password);
        }

        $created_at = $updated_at = date('Y-m-d H:i:s');

        if ($id > 0) {
            $sql = "SELECT * FROM users WHERE email = '$email' AND id <> $id";
            $userItem = executeResult($sql, true);
            //updated
            if ($userItem != null) {
                $msg = 'Tài khoản đã tồn tại';
            }else{
                if ($password != '') {
                    $sql = "UPDATE users SET fullname = '$fullname', email = '$email',
                     phone_number = '$phone_number', address = '$address',role_id = '$role_id',
                     password = '$password', updated_at = '$updated_at' WHERE id = $id";
                }else {
                    $sql = "UPDATE users SET fullname = '$fullname', email = '$email',
                     phone_number = '$phone_number', address = '$address',role_id = '$role_id',
                     updated_at = '$updated_at' WHERE id = $id";
                }
                $msg = 'Thay đổi thành công';
                execute($sql);
            }

        }else {
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $userItem = executeResult($sql, true);
            //INSERT
            if($userItem == null) {
                $sql = "INSERT INTO users(fullname, email, phone_number, address, password, role_id, created_at, updated_at, deleted)
                                    VALUES ('$fullname', '$email', '$phone_number', '$address', '$password', '$role_id', '$created_at', '$updated_at', 0)";
                execute($sql);
                $msg = 'Đăng ký thành công';
            }else{
                $msg = 'Email đã được đăng ký';
            }
        }


    }
?>