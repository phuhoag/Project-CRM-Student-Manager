<?php 

if (!defined('_Phu')) {
    die('Lỗi truy cập trang');
}  

$data = [
    'title' => 'Đăng nhập hệ thống'
];

if (isLogin()) {
    $token = getSession('token_login');
    $removeToken = delete('token_login', "token = '$token'");
    
    if ($removeToken) {
        removeSession('token_login');
        
        redirect('?modules=auth&action=login');
    } else {
         setsessionFash('msg', 'Đăng xuất thất bại.');
         setsessionFash('msg_type', 'danger');
        redirect('?modules=auth&action=login');
    }
} else {
     setsessionFash('msg', 'Bạn chưa đăng nhập.');
     setsessionFash('msg_type', 'danger');
    redirect('?modules=auth&action=login');
}