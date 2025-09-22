<?php 

if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  



$data = [
    'title' => 'Đặt lại mật khẩu'
];

layout('header-auth' , $data); 

$filterGet = filterData('get');
$tokenReset = $filterGet['token'];

if(!empty($tokenReset)) {
   $checkToken = getOne("SELECT * FROM users WHERE forget_token = '$tokenReset'");

    if($checkToken) {
        if(isPost()) {
        $filter =  filterData(); 

        $error = [];


    if(empty($filter['password'])) {
    $error['password']['required'] = 'bạn chưa nhập mật khẩu';
        } else {
    if(strlen($filter['password']) < 6) {

    $error['password']['length'] = 'bạn chưa nhập đủ 6 kí tự';
    }
    } 



if(empty($filter['password'])) {
    $error['confirm_password']['required'] = 'vui lòng nhập lại mật khẩu';
} else {
    if(trim($filter['password']) !== trim($filter['confirm_password'])) {
        $error['confirm_password']['like'] = 'Mật khẩu nhập lại không trùng khớp';
    }
}




 if(empty($error)) {
    // xử lý khi hợp lệ 
    $password = password_hash($filter['password'] ,PASSWORD_DEFAULT);
    
    $data = [
        'password' => $password,
        'forget_token' => null,
        'updated_at' => date("Y:m:d H:i:s")
    ];

    $condition = "id=" . $checkToken['id'];


      $updateStatus = update('users', $data , $condition); 

      if($updateStatus) { 
        // gửi email;
    $subject = 'Đổi mật khẩu thành công';
    $content  = "Xin chào,<br>";
    $content .= "Chúc mừng bạn đã đổi mật khẩu thành công";
    $content .= "Nếu đây không phải là bạn, thao tác đổi mật khẩu vui lòng liên hệ adimin .<br>";
    $content .= "Cảm ơn bạn đã sử dụng hệ thống Phu_manager!";

    if (sendMail($checkToken['email'], $subject, $content)) {
        setsessionFash('msg' , 'Đổi mật khẩu thành công');
        setsessionFash('msg_type' , 'success');
    } else {
        setsessionFash('msg' , 'Không gửi được email, vui lòng thử lại sau.');
        setsessionFash('msg_type' , 'danger');
    }

      } else {
        $msg = 'Đã có lỗi xảy ra vui lòng thử lại sau';
        $msg_type = 'danger'; 
      }



} else {
    $msg = 'Dữ liệu không hợp lệ hãy kiểm tra lại';
    $msg_type = 'danger'; 
    setsessionFash('oldData' , $filter);
    setsessionFash('error' , $error);
    setsessionFash('msg', $msg);
    setsessionFash('msg_type', $msg_type);
} 
}
    } else {
        $msg = 'Liên Kết đã hết hạn hoặc không tồn tại';
        $msg_type = 'danger';
    }
} 

else {
      $msg = 'Liên Kết đã hết hạn hoặc không tồn tại';
    $msg_type = 'danger';
}



$msg = getsessionFash('msg');
$msg_type = getsessionFash('msg_type');
$oldData = getsessionFash('oldData');
$errorArr = getsessionFash('error');

?>

<style>
.error {
    padding: 5px;
    font-style: italic;
    color: red;
}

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
<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp" class="img-fluid"
                    alt="Sample image">
            </div>
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <?php if(!empty($msg) && !empty($msg_type)) {
                    getMsg($msg , $msg_type );
                } ?>
                <form method="POST" action="<?php  ?>" enctype="multipart/form-data">
                    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                        <p class=" fs-1 fw-normal mb-5 me-3">Đặt lại mật khẩu</p>



                    </div>



                    <!-- password mới -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="password" name="password" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'password');
                        }
                        ?>" id="form3Example3" class="form-control form-control-lg" placeholder="Nhập  mật khẩu mới" />
                        <div class="error">
                            <?php echo formError($errorArr , 'password') ?>
                        </div>

                    </div>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="password" name="confirm_password" value="<?php 
                            
                            if(!empty($oldData)) {
                            echo oldData($oldData, 'confirm_password');
                        }
                            
                            
                            ?>" id="form3Example3" class="form-control form-control-lg"
                            placeholder="Nhập lại mật khẩu mới" />
                        <div class="error">
                            <?php echo formError($errorArr , 'confirm_password') ?>
                        </div>

                    </div>

                    <!-- Password input -->



                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Gửi</button>
                        <p class="small fs-5 fw-bold mt-2 pt-1 mb-0"> <a
                                href="<?php echo _HOST_URL   ?>?modules=auth&action=login" class="link-danger">Quay Lại
                                Đăng
                                Nhập</a></p>

                    </div>

                </form>
            </div>
        </div>
    </div>

</section>



<?php 

require_once './templates/layout/footer.php';