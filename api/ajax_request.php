<?php
session_start();
	require_once('../database/dbhelper.php');
	require_once('../untils/untillity.php');

	$action = getPost('action');


	switch ($action) {
		case 'add':
			addToCart($id);
			break;
		}

function addToCart() {
	$id = getPost('id');
    $num = getPost('num');

	if(!isset($_SESSION['cart'])) {
		  $_SESSION['cart'] = [];
	}
	$isFind = false;
	for ($i=0; $i < count($_SESSION['cart']); $i++) {
		if($_SESSION['cart'][$i]['id'] == $id) {
			$_SESSION['cart'][$i]['num']+= $num;
			$isFind = true;
			break;
		}
	}
	var_dump($_SESSION['cart']);
	if(!$isFind) {
        $sql = "SELECT products.*, category.name AS category_name FROM products
LEFT JOIN category ON products.category_id = category.id WHERE products.id = $id";
		$product = executeResult($sql,true);
		$product['num'] = $num;
		$_SESSION['cart'][]=$product;
		
	}
}
