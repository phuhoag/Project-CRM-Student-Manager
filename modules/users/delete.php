<?php


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}


$getData = filterData('get');


if(!empty($getData['id'])) {
$user_id = $getData['id']; 

$checkUser = getRows("SELECT * FROM users WHERE id = $user_id");

 if($checkUser > 0) {
    // xoá tài khoản; 

    $checkToken = getRows("SELECT * FROM token_login WHERE user_id = $user_id");

    if ($checkToken > 0) {
        delete('token_login' , "user_id = $user_id");
    } 

   $checkDelete =  delete('users' , "id = $user_id"); 
   if($checkDelete) {
        setsessionFash('msg' , 'Xóa người dùng thành công');
        setsessionFash('msg_type' , 'success');
        redirect("?modules=users&action=list");

      }else {
        setsessionFash('msg', 'Xóa người dùng thất bại');
        setsessionFash('msg_type', 'danger');
       
      }

 } else {
    setsessionFash('msg', 'Người dùng không tồn tại');
    setsessionFash('msg_type', 'danger');
    redirect("?modules=users&action=list");
 }

} 



?>