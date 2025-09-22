<?php





if (!defined('_Phu')) {
    die('Lỗi truy cập trang');
}  
$data = [
    'title' => 'Danh sách tài khoản'


];  


layout('header' , $data);
layout('sidebar');  

$msg = '';
$msg_type = '';
$oldData = [];
$errorArr = [];


if(isPost()) {
    $filter =  filterData(); 
  $error = []; 


  // validate fullname;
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

    if(empty($error)) {
        $dataInsert = [
            'fullname' => $filter['fullname'], 
            'email' => $filter['email'],
            'phone' => $filter['phone'],
            'password' => password_hash($filter['password'] , PASSWORD_DEFAULT),
            'group_id' => $filter['group_id'],
            'status' => $filter['status'],
            'avatar' => 'templates/uploads/avatar.jpg',
            'address' => (!empty($filter['address']) ? $filter['address'] : null),
            'created_at' => date('Y-m-d H:i:s')

            
            
        ];
      $insertStatus =  insert('users' , $dataInsert);

      if($insertStatus) {
        setsessionFash('msg' , 'Thêm người dùng thành công');
        setsessionFash('msg_type' , 'success');
        redirect("?modules=users&action=list");

      }else {
        setsessionFash('msg', 'Dữ liệu không hợp lệ hãy kiểm tra lại');
        setsessionFash('msg_type', 'danger');
        setsessionFash('oldData', $filter);
        setsessionFash('error', $error);
       
      }
    } else {
    setsessionFash('msg' , 'Đăng kí thất bại vui lòng kiểm tra lại.');
    setsessionFash('msg_type' , 'danger');
    setsessionFash('oldData', $filter);
    setsessionFash('error', $error);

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
</style>

<div class="container">
    <h2 class="text-center mt-3">Thêm mới người dùng</h2>
    <?php if(!empty($msg) && !empty($msg_type)) {
                    getMsg($msg , $msg_type );
                } ?>
    <form action="" method="post">
        <div class="row py-3 px-5 ">
            <div class="col-md-6 pb-3">
                <label for="fullname">Họ Tên</label>
                <input type="text" name="fullname" id="fullname" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'fullname');
                        }
                        
                        ?>" class="form-control" placeholder="Họ tên">
                <div class="error">
                    <?php echo formError($errorArr , 'fullname') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" class="form-control" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'email');
                        }
                        ?>" placeholder="email">
                <div class="error">
                    <?php echo formError($errorArr , 'email') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="phone">Số điện thoại</label>
                <input type="tel" name="phone" id="phone" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'phone');
                        }
                        ?>" class="form-control" placeholder="số điện thoại">
                <div class="error">
                    <?php echo formError($errorArr , 'phone') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="password">Mật Khẩu</label>
                <input type="password" name="password" id="password" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'password');
                        }
                        ?>" class="form-control" placeholder="Họ tên">
                <div class="error">
                    <?php echo formError($errorArr , 'password') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="address">Địa chỉ</label>
                <input type="text" name="address" id="address" class="form-control" placeholder="Họ tên">
            </div>
            <div class="col-md-3 pb-3">
                <label for="group_id">Phân cấp người dùng</label>
                <select name="group_id" id="group_id" class="form-control form-select">

                    <?php 
                $getGroup = getAll("SELECT * FROM `groups`");

                foreach($getGroup as  $item):
                ?>
                    <option value="<?php echo $item['id'] ?>"><?php echo $item['name'] ?></option>

                    <?php endforeach ?>

                </select>

            </div>
            <div class="col-md-3 pb-3">
                <label for="status">Trang thái tài khoản</label>
                <select name="status" id="" class="form-control form-select" id="status">
                    <option value="0">Chưa kích hoạt</option>
                    <option value="1">Đã kích hoạt</option>


                </select>
            </div>

        </div>
        <div class="py-1 px-5">
            <button type="submit" class="btn btn-success fs-5 ">Xác nhận</button>
        </div>
    </form>

</div>






























<?php 

layout('footer');
?>