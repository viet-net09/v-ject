<?php
	require_once ('../../untils/untillity.php');
    require_once ('../../database/dbhelper.php');

$fullname = $email = $msg = '';
if(!empty($_POST)) {
    $fullname = getPost('fullname');
    $email = getPost('email');
    $pwd = getPost('password');
    $pwd =  getSecurityMD5($pwd);
    $sql = "SELECT * FROM users WHERE email = '$email' 
    AND password = '$pwd' AND deleted = 0 AND role_id = 1";
    $useExist = executeResult("SELECT * FROM users WHERE email = '$email'", true);
    $userExist = executeResult($sql, true);
    

    if($userExist == null){
        $msg = 'Đăng nhập không thành công';
     } else {
        $token = getSecurityMD5($userExist['email'].time());
        $created_at = date('Y-m-d H:i:s');
        $_SESSION['user'] = $userExist;
            setcookie('token', $token, time() + 24 * 60 * 60, '/' );
            $userId = $userExist['id'];
            $sql = "INSERT INTO tokens (user_id, token, created_at)
                    VALUES ('$userId', '$token', '$created_at')";
            execute($sql);
            header('Location: ../home/index.php ');
            die();
        }
    }
?>
