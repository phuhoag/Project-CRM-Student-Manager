<?php  

// kiểm tra xem active_token url có giống với active_token trong csdl (user) hay không;

// update trường status trong bảng users -> 1 (đã kích hoạt) + xóa active_token đi;



if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  


$data = [
    'title' => 'Kích hoạt tài khoản thành công'
];
layout('header-auth');




$filter = filterData('get');



// xử lý đg link hợp lệ;

if(!empty($filter['token'])):
    $token = $filter['token'];

    $checkToken = getOne("SELECT * FROM users WHERE active_token = '$token'");

  



?>

<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp" class="img-fluid"
                    alt="Sample image">
            </div>
            <?php 
           
           if(!empty($checkToken)): 
            // thực hiện update dữ liệu;
            $data = [
                'status' => 1,
                'active_token' => null,
                'updated_at' => date('Y:m:d H:i:s')
            ]; 

            $condition = "id =" . $checkToken['id'];
            update('users' , $data , $condition);

            ?>

            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">

                <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                    <p class=" fs-2 fw-normal mb-5 me-3">Kích hoạt tài khoản thành công</p>



                </div>

                <p class="fs-3 small fw-bold mt-2 pt-1 mb-0"> <a
                        href="<?php echo _HOST_URL   ?>?modules=auth&action=login" class="link-danger">Đăng nhập
                        ngay</a></p>

            </div>
            <?php

           else:

            ?>

            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">

                <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                    <p class=" fs-2 fw-normal mb-5 me-3">Kích hoạt tài khoản không thành công Đường link hết hạn</p>
                </div>



            </div>

            <?php 
        endif
           
           ?>
        </div>
    </div>

</section>

<?php



// đường link sai ko hợp lệ
else:
 ?>

<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp" class="img-fluid"
                    alt="Sample image">
            </div>
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">

                <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                    <p class=" fs-2 fw-normal mb-5 me-3">Kích hoạt đã hết hạn hoặc không tồn tại</p>



                </div>

                <p class="fs-3 small fw-bold mt-2 pt-1 mb-0"> <a
                        href="<?php echo _HOST_URL   ?>?modules=auth&action=login" class="link-danger">Quay Trở lại</a>
                </p>

            </div>
        </div>
    </div>

</section>


<?php
endif

?>

<style>
.divider:after,
.divider:before {
    content: "";
    flex: 1;
    height: 1px;
    background: #eee;
}

.h-custom {
    height: calc(100% - 73px);
}

@media (max-width: 450px) {
    .h-custom {
        height: 100%;
    }
}
</style>




<?php 

layout('footer');