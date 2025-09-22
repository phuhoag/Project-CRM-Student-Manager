<?php 

/*
- Validate dữ liệu nhập vào
- Check dữ liệu với csdl (email và pass)
- Dữ liệu khớp => tokenLogin => insert vào bảng token_login (kiểm tra đăng nhập)

- Kiểm tra đăng nhập:
   + Gán token_login lên session
   + trong header => lấy token từ session về và so khớp với token trong bảng token_login

- Điều hướng đến trang dashboard
tài khoản đăng nhập một nơi tại 1 thời điểm 
*/


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  



$data = [
    'title' => 'Đăng nhập hệ thống'
];
layout('header-auth' , $data); 
 



if(isPost()) {
  $filter =  filterData(); 

  $error = []; 



  if(empty($filter['email'])) {
    $error['email']['required'] = 'bạn chưa nhập gì';
} else {
    if(!validateEmail(trim($filter['email']))) {
        $error['email']['isEmail'] = 'email không đúng định dạng';
    } 
} 

if(empty($filter['password'])) {
    $error['password']['required'] = 'bạn chưa nhập mật khẩu';
} else {
    if(strlen($filter['password']) < 6) {

    $error['password']['length'] = 'bạn chưa nhập đủ 6 kí tự';
    }
}  

if(empty($error)) { 

// kiểm tra dữ liệu;


$email = $filter['email'];

$password = $filter['password'];

// kiểm tra email

$checkEmail = getOne("SELECT * FROM users WHERE email = '$email' ");



if(!empty($checkEmail)) {
    if(!empty($password)) { 

       
       $checkStatus =  password_verify($password , $checkEmail['password']); 

       if($checkStatus) {  
        // tài khoản chi login một nơi
        $user_id = $checkEmail['id'];
        $checkAlready = getRows("SELECT * FROM token_login WHERE user_id = $user_id ");
        if($checkAlready) {
            setsessionFash('msg' , 'Tài khoản đăng nhập ở một nơi khác vui lòng thử lại sau.');
            setsessionFash('msg_type' , 'danger'); 
            redirect("?modules=auth&action=login");
        } 
        else {
            $token = sha1(uniqid(time())); 

             setSession( 'token_login' , $token );
            $data = [
            'token' => $token,
            'user_id' => $checkEmail['id'],
            'created_at' => date("Y:m:d H:i:s")
            

        ];

        $insertToken =  insert('token_login' , $data);


    if($insertToken) {
      

        redirect("/");
    } else {
         setsessionFash('msg' , 'Đăng nhập thất bại.');
        setsessionFash('msg_type' , 'danger');
    }
}
        



       } else {
        setsessionFash('msg' , 'Đăng kí thất bại vui lòng kiểm tra lại.');
        setsessionFash('msg_type' , 'danger');
       }
      
    }
}



    // setsessionFash('msg' , 'Dữ liệu hợp lệ');
    // setsessionFash('msg_type' , 'success');
}else {
    setsessionFash('msg' , 'Đăng kí thất bại vui lòng kiểm tra lại.');
    setsessionFash('msg_type' , 'danger');
     setsessionFash('oldData' , $filter);
    setsessionFash('error' , $error);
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
                        <p class=" fs-1 fw-normal mb-5 me-3">Đăng nhập hệ thống</p>



                    </div>



                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="email" name="email" id="form3Example3" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'email');
                        }
                        ?>" class="form-control form-control-lg" placeholder="Nhập email" />
                        <div class="error">
                            <?php echo formError($errorArr , 'email') ?>
                        </div>


                    </div>

                    <!-- Password input -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input type="password" name="password" id="form3Example4" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'password');
                        }
                        ?>" class="form-control form-control-lg" placeholder="Nhập password" />
                        <div class="error">
                            <?php echo formError($errorArr , 'password') ?>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center">

                        <a href="<?php echo _HOST_URL   ?>?modules=auth&action=forgot" class="text-body">Quên mật
                            khẩu?</a>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Login</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Don't have an account? <a
                                href="<?php echo _HOST_URL   ?>?modules=auth&action=register" class="link-danger">Đăng
                                kí</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>

</section>



<?php 


layout('footer');