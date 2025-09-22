<?php





if (!defined('_Phu')) {
    die('Lỗi truy cập trang');
}  
$data = [
    'title' => 'Chỉnh sửa người dùng'


];  


layout('header' , $data);
layout('sidebar');   

$getData = filterData('get');

if(!empty($getData['id'])) {
$user_id = $getData['id'];

$DetailUser = getOne("SELECT * FROM users WHERE id = $user_id"); 

if(empty($DetailUser)) {
     setsessionFash('msg', 'Dữ liệu không hợp lệ hãy kiểm tra lại');
        setsessionFash('msg_type', 'danger');
         redirect("?modules=users&action=list");
}


} else {
    setsessionFash('msg', 'Đã có lỗi xảy ra vui lòng kiểm tra lại');
    setsessionFash('msg_type', 'danger');
    redirect("?modules=users&action=list");
}







// $msg = '';
// $msg_type = '';
// $oldData = [];
// $errorArr = [];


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


if($filter['email'] != $DetailUser['email']) {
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
if(!empty($filter['password'])) {
    if(strlen($filter['password']) < 6) {
    $error['password']['length'] = 'bạn chưa nhập đủ 6 kí tự';
    }
} 

    if(empty($error)) {
        $dataUpdate = [
            'fullname' => $filter['fullname'], 
            'email' => $filter['email'],
            'phone' => $filter['phone'],
           
            'group_id' => $filter['group_id'],
            'status' => $filter['status'],
            'avatar' => 'templates/uploads/avatar.jpg',
            'address' => (!empty($filter['address']) ? $filter['address'] : null),
            'created_at' => date('Y-m-d H:i:s')

            
            
        ]; 


        if(!empty($filter['password'])) {
            $dataUpdate['password'] =  password_hash($filter['password'] , PASSWORD_DEFAULT);
        } 

        $condition = "id=". $user_id;
        
      $updateStatus =  update('users' , $dataUpdate , $condition);

      if($updateStatus) {
        setsessionFash('msg' , 'Cập nhật người dùng thành công');
        setsessionFash('msg_type' , 'success');
        redirect("?modules=users&action=list");

      }else {
        setsessionFash('msg', 'Cập nhật người dùng thất bại');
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





  
}  


$msg = getsessionFash('msg');
$msg_type = getsessionFash('msg_type');
$oldData = getsessionFash('oldData');

if(!empty($DetailUser)) {
    $oldData = $DetailUser;
}
$errorArr = getsessionFash('error'); 





?>

<style>
.error {
    padding: 5px;
    font-style: italic;
    color: red;
}
</style>

<div class="container">
    <h2 class="text-center mt-3">Chỉnh sửa người dùng</h2>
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
                <input type="password" name="password" id="password" value="" class="form-control" placeholder="Họ tên">
                <div class="error">
                    <?php echo formError($errorArr , 'password') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="address">Địa chỉ</label>
                <input type="text" name="address" id="address" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'address');
                        }
                        
                        ?>" class="form-control" placeholder="Họ tên">
            </div>
            <div class="col-md-3 pb-3">
                <label for="group_id">Phân cấp người dùng</label>
                <select name="group_id" id="group_id" class="form-control form-select">

                    <?php 
                $getGroup = getAll("SELECT * FROM `groups`");

                foreach($getGroup as  $item):
                ?>
                    <option value="<?php echo $item['id'] ?>"
                        <?php echo  (  $oldData['group_id'] == $item['id']) ? 'selected' : false ?>>
                        <?php echo $item['name'] ?>
                    </option>

                    <?php endforeach ?>

                </select>

            </div>
            <div class="col-md-3 pb-3">
                <label for="status">Trang thái tài khoản</label>
                <select name="status" id="" class="form-control form-select" id="status">
                    <option value="0" <?php echo  (  $oldData['status'] == 0) ? 'selected' : false ?>>Chưa kích hoạt
                    </option>
                    <option value="1" <?php echo  (  $oldData['status'] == 1) ? 'selected' : false ?>>Đã kích hoạt
                    </option>


                </select>
            </div>

        </div>
        <div class="py-1 px-5">
            <button type="submit" class="btn btn-success fs-5 ">Xác nhận</button>
            <a href="?modules=users&action=list" class="btn btn-primary fs-5 ms-2 ">Quay lại trang chủ</a>
        </div>
    </form>

</div>



<?php 

layout('footer');
?>