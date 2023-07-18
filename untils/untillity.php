<?php
//thêm câu lệnh
function fixSqlInject($sql) {
    $sql = str_replace('\\','\\\\',$sql);
    $sql = str_replace('\'','\\\'' ,$sql);
    return $sql;
}


// INSERT INTO Role(name) value ('admin')
function getPost($key) {
    $value = '';
    if(isset($_POST[$key])) {
        $value = $_POST[$key];
        $value = fixSqlInject($value);
    }
    return trim($value);
}

//SELECT
function getGet($key) {
    $value = '';
    if(isset($_GET[$key])) {
        $value = $_GET[$key];
        $value = fixSqlInject($value);
    }
    return trim($value);
}

//REQUEST
function getRequest($key) {
    $value = '';
    if(isset($_REQUEST[$key])) {
        $value = $_REQUEST[$key];
        $value = fixSqlInject($value);
    }
    return trim($value);
}

//COOKIE
function getCookie($key) {
    $value = '';
    if(isset($_COOKIE[$key])) {
        $value = $_COOKIE[$key];
        $value = fixSqlInject($value);
    }
    return trim($value);
}

function getSecurityMD5($pwd) {
	return md5(md5($pwd).PRIVATE_KEY);
}

function getUserToken() {
    if(isset($_SESSION['user'])){
        return $_SESSION['user'];
    }
    $token = getCookie('token');
    $sql = "SELECT * FROM tokens WHERE token = '$token'";
    $item = executeResult($sql, true);
    if($item != null){
        $userId = $item['user_id'];
        $sql = "SELECT * FROM users WHERE id = '$userId' AND  deleted = 0 AND role_id = 1";
        $item = executeResult($sql, true);
        if($item != null){
            $_SESSION['user'] = $item;
            return $item;
        }
    }
    return null;
}

function getAdminToken() {
    if(isset($_SESSION['admin'])){
        return $_SESSION['admin'];
    }
    $token = getCookie('token');
    $sql = "SELECT * FROM tokens WHERE token = '$token'";
    $item = executeResult($sql, true);
    if($item != null){
        $adminId = $item['user_id'];
        $sql = "SELECT * FROM users WHERE id = '$adminId' AND  deleted = 0 AND role_id = 2";
        $item = executeResult($sql, true);
        if($item != null){
            $_SESSION['admin'] = $item;
            return $item;
        }
    }
    return null;
}