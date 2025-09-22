<?php 

if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  


$data = [
    'title' => 'Quên mật khẩu'
];
layout('header-auth' , $data);



if(isPost()) {
  $filter =  filterData(); 

  $error = []; 



  if(empty(trim($filter['email']))) {
    $error['email']['required'] = 'bạn chưa nhập gì';
} else {
    if(!validateEmail(trim($filter['email']))) {
        $error['email']['isEmail'] = 'email không đúng định dạng';
    } 
}  

if(empty($error)) {
  // xử lý và gửi email;

  if(!empty($filter['email'])) {
    $email = $filter['email'];

    $checkEmail = getOne("SELECT * FROM users WHERE email = '$email'");
    
    if(!empty($checkEmail)) { 
    $forgot_token = sha1(uniqid(time()));
    $data = [
        'forget_token' => $forgot_token
    ]; 
    $condition = "id=" . $checkEmail['id'];

    $updateStatus = update('users', $data ,$condition ); 

    if ($updateStatus) {
    $subject = 'Reset mật khẩu tài khoản Phu_manager';
    $content  = "Xin chào,<br>";
    $content .= "Bạn đang yêu cầu reset mật khẩu.<br>";
    $content .= "Nếu đây không phải là bạn, vui lòng bỏ qua email này.<br>";
    $content .= "Link reset: " . _HOST_URL . "/?modules=auth&action=reset&token=" . $forgot_token . "<br>";
    $content .= "Cảm ơn bạn đã sử dụng hệ thống Phu_manager!";

    if (sendMail($email, $subject, $content)) {
        setsessionFash('msg' , 'Gửi yêu cầu thành công, vui lòng kiểm tra email.');
        setsessionFash('msg_type' , 'success');
    } else {
        setsessionFash('msg' , 'Không gửi được email, vui lòng thử lại sau.');
        setsessionFash('msg_type' , 'danger');
    }
}

} else {
    setsessionFash('msg' , 'Email không tồn tại trong hệ thống.');
    setsessionFash('msg_type' , 'danger');
}

  }
} 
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
                        <p class=" fs-1 fw-normal mb-5 me-3">Quên mật khẩu</p>



                    </div>



                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="email" name="email" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'email');
                        }
                        ?>" id="form3Example3" class="form-control form-control-lg" placeholder="Địa chỉ email" />
                        <div class="error">
                            <?php echo formError($errorArr , 'email') ?>
                        </div>

                    </div>





                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Gửi</button>

                    </div>

                </form>
            </div>
        </div>
    </div>

</section>



<?php 

layout('footer');