<?php


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  


$filter = filterData('get');

if(!empty($filter)) {
    $course_id = $filter['id'];
   
    $checkCourse = getOne("SELECT * FROM course WHERE id = $course_id");
    if(!empty($checkCourse)) {
     $deleteStatus =   delete('course',  "id = $course_id"); 
     if($deleteStatus) {
         setsessionFash('msg', 'Xóa khóa học thành công');
         setsessionFash('msg_type', 'success');
        redirect("?modules=course&action=list");
     } else {
        setsessionFash('msg', 'Xóa khóa học thất bại');
        setsessionFash('msg_type', 'danger');
     }
       
    }

}else {
        setsessionFash('msg', 'Khóa học ko tồn tại');
        setsessionFash('msg_type', 'danger');
    }