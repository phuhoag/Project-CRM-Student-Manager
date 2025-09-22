<?php 

if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  


$data = [
    'title' => 'Đăng kí hệ thống'
];

layout('header-auth' , $data);


if(isPost()) {
  $filter =  filterData(); 

  $error = [];

   

if(empty(trim($filter['fullname']))) {

    $error['fullname']['required'] = 'Họ tên bắt buộc phải nhập';
} else {
    if(strlen(trim($filter['fullname'])) < 5) {
        $error['fullname']['length'] = 'bạn chưa nhập đủ 5 kí tự';
    } 
} 

 

// validate email;


if(empty($filter['email'])) {
    $error['email']['required'] = 'bạn chưa nhập gì';
} else {
    if(!validateEmail(trim($filter['email']))) {
        $error['email']['isEmail'] = 'email không đúng định dạng';
    } else {
        $email = $filter['email'];
        $checkEmail = getRows("SELECT * FROM users WHERE email =  '$email' ");
       if($checkEmail > 0) {
         $error['email']['check'] = 'email đã tồn tại';
       }
    }
}  

// validate phone;

if(empty($filter['phone'])) {

    $error['phone']['required'] = 'số điện thoại bắt buộc phải nhập';
} else {
    if(!isPhone(trim($filter['phone']))) {
        $error['phone']['isPhone'] = 'số điện thoại chưa đúng định dạng';
    }
}  
// validatePassword
if(empty($filter['password'])) {
    $error['password']['required'] = 'bạn chưa nhập mật khẩu';
} else {
    if(strlen($filter['password']) < 6) {

    $error['password']['length'] = 'bạn chưa nhập đủ 6 kí tự';
    }
} 

// validate comfirm;


if(empty($filter['password'])) {
    $error['confirm_password']['required'] = 'vui lòng nhập lại mật khẩu';
} else {
    if(strlen(trim($filter['password'])) !== strlen(trim($filter['confirm_password']))) {

    $error['password']['like'] = 'mật khẩu nhập lại ko trùng khớp';
    }
} 




if(empty($error)) { 


$active_Token  = sha1(uniqid(time()));



    
// table users , data;
//  $msg = 'đăng kí thành công';
//   $msg_type = 'success';  


$data = [
    'fullname' => $filter['fullname'], 
    'email' => $filter['email'],
    'phone' => $filter['phone'],
    'password' => password_hash($filter['password'] , PASSWORD_DEFAULT),
    'active_token' => $active_Token,
    'group_id' => 1,
    'created_at' => date('Y:m:d H:i:s')
    
];


 $insertStatus = insert('users' , $data);

 if($insertStatus) {  

    $emailTo = $filter['email'];
    $subject =  'tài khoản đã kích hoạt';
    $content = 'Chức mừng bạn đã đăng kí tài khoản thành công <br>';
    $content .= 'Để kích hoạt tài khoản bạn hãy click đường dẫn bên dưới <br>';
    $content .= _HOST_URL . '/?modules=auth&action=active&token=' . $active_Token . '<br>';
    $content .= 'Cảm ơn các bạn đã ủng hộ hệ thống Phu_manager!';

    //gửi email;
    sendMail($emailTo , $subject  , $content );

    setsessionFash('msg' , 'Đăng kí thành công vui lòng kích hoạt tài khoản.');
    setsessionFash('msg_type' , 'success');
 } else {
    setsessionFash('msg' , 'Đăng kí thất bại vui lòng kiểm tra lại.');
    setsessionFash('msg_type' , 'danger');
 }


} else {

    $msg = 'Dữ liệu không hợp lệ hãy kiểm tra lại';
    $msg_type = 'danger'; 
    setsessionFash('oldData' , $filter);
    setsessionFash('error' , $error);
} 




$msg = getsessionFash('msg');

$msg_type = getsessionFash('msg_type');

$oldData = getsessionFash('oldData');
$errorArr = getsessionFash('error'); 








} 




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
                        <p class=" fs-1 fw-normal mb-5 me-3">Đăng kí tài khoản</p>



                    </div>



                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="fullname" type="text" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'fullname');
                        }
                        
                        ?>" class="form-control form-control-lg" placeholder="Họ tên" />
                        <div class="error">
                            <?php echo formError($errorArr , 'fullname') ?>
                        </div>

                    </div>

                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="email" type="text" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'email');
                        }
                        ?>" class="form-control form-control-lg" placeholder="Địa chỉ email" />
                        <div class="error">
                            <?php echo formError($errorArr , 'email') ?>
                        </div>

                    </div>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="phone" type="text" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'phone');
                        }
                        ?>" class="form-control form-control-lg" placeholder="Nhập số điện thoại" />
                        <div class="error">
                            <?php echo formError($errorArr , 'phone') ?>
                        </div>
                    </div>


                    <!-- Password input -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input name="password" type="password" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'password');
                        }
                        ?>" id="form3Example4" class="form-control form-control-lg" placeholder="Mật khẩu" />
                        <div class="error">
                            <?php echo formError($errorArr , 'password') ?>
                        </div>

                    </div>
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input name="confirm_password" type="password" value="<?php 
                            
                            if(!empty($oldData)) {
                            echo oldData($oldData, 'confirm_password');
                        }
                            
                            
                            ?>" id="form3Example4" class="form-control form-control-lg"
                            placeholder="Nhập lại mật khẩu" />
                        <div class="error">
                            <?php echo formError($errorArr , 'confirm_password') ?>
                        </div>

                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2 mb-5">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Đăng kí</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Bạn đã có tài khoản <a
                                href="<?php echo _HOST_URL   ?>?modules=auth&action=login" class="link-danger">Đăng
                                Nhập</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>

</section>




<!-- layout('footer');  -->