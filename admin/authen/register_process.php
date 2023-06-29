<?php 
	require_once ('../../untils/untillity.php');
	require_once ('../../database/dbhelper.php');


$fullname = $email = $msg = '';
if(!empty($_POST)) {
    $fullname = getPost('fullname');
    $email = getPost('email');
    $pwd = getPost('password');
    $pwd =  getSecurityMD5($pwd);
    $created_at = $updated_at = date('Y-m-d H:i:s');

    if(empty($fullname) || empty($email) || empty($pwd) || strlen($pwd) < 8 ){
        $msg = 'Đăng ký không thành công';
    }else{
        $useExist = executeResult("SELECT * FROM users WHERE email = '$email'", true);
        if($useExist != null){
            $msg = 'Email đã được đăng ký';
        } else {
            $sql = "INSERT INTO users (fullname, email, password, role_id, created_at, updated_at, deleted) 
                                VALUES ('$fullname', '$email', '$pwd', 2, '$created_at', '$updated_at', 0)";
            execute($sql);
            header('Location: ../authen/login.php');
            die();
        }
    }
}
?>