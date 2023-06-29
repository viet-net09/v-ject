<?php
session_start();

require_once ('../../untils/untillity.php');
require_once ('../../database/dbhelper.php');

$token = getCookie('token');
setcookie('token','',time(),'/');

session_destroy();
header('Location: ../authen/login.php');