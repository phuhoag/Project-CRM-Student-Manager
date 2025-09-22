<?php





if (!defined('_Phu')) {
    die('Lỗi truy cập trang');
}  
$data = [
    'title' => 'Profile người dùng'


];  


layout('header' , $data);
layout('sidebar');   

$getData = filterData('get');



// lấy thông tin người dùng; 

$token = getSession('token_login');

if(!empty($token)) {
    $checkTokenLogin = getOne("SELECT * FROM token_login WHERE token ='$token'");

    if(!empty($checkTokenLogin)) {
        $user_id = $checkTokenLogin['user_id'];
        $DetailUser = getOne("SELECT * FROM users WHERE id = $user_id"); 
    }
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
            'address' => (!empty($filter['address']) ? $filter['address'] : null),
            'created_at' => date('Y-m-d H:i:s')

            
            
        ];  


        // xử lý ảnh nếu có upload mới
       if (!empty($_FILES['avatar']['name'])) {
    $uploadDir = __DIR__ . '/../../uploads'; // chỗ lưu file thực tế (ngoài thư mục templates)
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . '_' . basename($_FILES['avatar']['name']);
    $targetFile = $uploadDir . '/' . $fileName;

    // Đường dẫn để hiển thị (lưu vào DB)
    $thumb = 'uploads/' . $fileName;

    if (move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile)) {
        $dataUpdate['avatar'] = $thumb;
    }
}



        if(!empty($filter['password'])) {
            $dataUpdate['password'] =  password_hash($filter['password'] , PASSWORD_DEFAULT);
        } 

        $condition = "id=". $user_id;
        
      $updateStatus =  update('users' , $dataUpdate , $condition);

      if($updateStatus) {
        setsessionFash('msg' , 'Cập nhật  thành công');
        setsessionFash('msg_type' , 'success');
        redirect("?modules=users&action=profile");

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
    <h2 class="text-center mt-3">Thông Tin Tài Khoản</h2>
    <?php if(!empty($msg) && !empty($msg_type)) {
                    getMsg($msg , $msg_type );
                } ?>
    <form action="" method="post" enctype="multipart/form-data">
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

            <div class="col-md-6 pb-3">
                <label for="avatar">Avatar</label>
                <input type="file" name="avatar" id="avatar" class="form-control" placeholder="Thay ảnh đại diện">
                <img id="previewImg" class="previewImg mt-3"
                    src="<?php echo !empty($oldData['avatar']) ? $oldData['avatar'] : ''; ?>" width="150px"
                    style="<?php echo !empty($oldData['avatar']) ? '' : 'display:none;'; ?>" alt="">

            </div>



        </div>
        <div class="py-1 px-5">
            <button type="submit" class="btn btn-success fs-5 ">Xác nhận</button>

        </div>
    </form>

</div>



<script>
const thumb = document.getElementById('avatar');
const previewImg = document.getElementById('previewImg');

thumb.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.setAttribute('src', e.target.result);
            previewImg.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        previewImg.style.display = 'none';
    }
});
</script>


<script>
// hàm giúp chuyển text thành slug
function createSlug(strig) {
    return strig.toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-');
}


document.getElementById('name').addEventListener('input', function() {

    const getValue = this.value;
    document.getElementById('slug').value = createSlug(getValue);


})
</script>




<?php 

layout('footer');
?>