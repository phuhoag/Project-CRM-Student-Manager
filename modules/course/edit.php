<?php

if (!defined('_Phu')) {
    die('Lỗi truy cập trang');
}  

$data = [
    'title' => 'Chỉnh sửa khóa học'
];  

layout('header', $data);
layout('sidebar');  

$getData = filterData('get'); 
$course_id = $getData['id']; 

$course_Data = getOne("SELECT * FROM course WHERE id = $course_id"); 

$msg = '';
$msg_type = '';
$oldData = [];
$errorArr = [];
$filter = [];
$error = [];

if (isPost()) {
    $filter = filterData(); 
    $error = []; 

    // validate name
    if (empty(trim($filter['name']))) {
        $error['name']['required'] = 'Tên khóa học bắt buộc phải nhập';
    } else {
        if (strlen(trim($filter['name'])) < 5) {
            $error['name']['length'] = 'Tên khóa học chưa nhập đủ 5 kí tự';
        }
    }

    // validate slug
    if (empty(trim($filter['slug']))) {
        $error['slug']['required'] = 'Slug bắt buộc phải nhập';
    } 

    // validate price
    if (empty(trim($filter['price']))) {
        $error['price']['required'] = 'Giá khóa học bắt buộc phải nhập';
    }   

    // validate description
    if (empty(trim($filter['description']))) {
        $error['description']['required'] = 'Mô tả khóa học bắt buộc phải nhập';
    } 

    // Nếu không có lỗi thì xử lý update
    if (empty($error)) { 
        $dataUpdate = [
            'name'        => $filter['name'],
            'slug'        => $filter['slug'],
            'price'       => $filter['price'],
            'description' => $filter['description'],
            'category_id' => $filter['category_id'],
            'updated_at'  => date('Y-m-d H:i:s')
        ]; 

        // xử lý ảnh nếu có upload mới
     if (!empty($_FILES['thumbnail']['name'])) {
    $uploadDir = __DIR__ . '/../../uploads'; // chỗ lưu file thực tế (ngoài thư mục templates)
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = time() . '_' . basename($_FILES['thumbnail']['name']);
    $targetFile = $uploadDir . '/' . $fileName;

    // Đường dẫn để hiển thị (lưu vào DB)
    $thumb = 'uploads/' . $fileName;

    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetFile)) {
        $dataUpdate['thumbnail'] = $thumb;
    }
} 

        $condition = "id = $course_id";
        // update DB theo id
        $updateStatus = update('course', $dataUpdate, $condition); 

        if ($updateStatus) {
            setsessionFash('msg', 'Chỉnh sửa khóa học thành công');
            setsessionFash('msg_type', 'success');
            redirect("?modules=course&action=list");
        } else {
            setsessionFash('msg', 'Dữ liệu không hợp lệ, hãy kiểm tra lại');
            setsessionFash('msg_type', 'danger');
            setsessionFash('oldData', $filter);
            setsessionFash('error', $error);
        }
    } else {
        // Có lỗi validate
        setsessionFash('msg', 'Vui lòng kiểm tra lại dữ liệu nhập');
        setsessionFash('msg_type', 'danger');
        setsessionFash('oldData', $filter);
        setsessionFash('error', $error);
    }
}

// dữ liệu mặc định: từ DB
if (!empty($course_Data)) {
    $oldData = $course_Data;
}

// nếu có dữ liệu từ session flash thì ghi đè
$sessionOldData = getsessionFash('oldData');
if (!empty($sessionOldData)) {
    $oldData = $sessionOldData; 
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
    <h2 class="text-center mt-3">Chỉnh sửa khóa học</h2>
    <?php if(!empty($msg) && !empty($msg_type)) {
                    getMsg($msg , $msg_type );
                } ?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="row py-3 px-5 ">
            <div class="col-md-6 pb-3">
                <label for="name">Tên khóa học</label>
                <input type="text" name="name" id="name" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'name');
                        }
                        
                        ?>" class="form-control" placeholder="Họ tên">
                <div class="error">
                    <?php echo formError($errorArr , 'name') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="slug">Đường dẫn</label>
                <input type="text" name="slug" id="slug" class="form-control" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'slug');
                        }
                        ?>" placeholder="slug">
                <div class="error">
                    <?php echo formError($errorArr , 'slug') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="description">Mô tả khóa học</label>
                <input type="tel" name="description" id="description" value="<?php 
                        
                          if(!empty($oldData)) {
                            echo oldData($oldData, 'description');
                        }
                        ?>" class="form-control" placeholder="mô tả khóa học">
                <div class="error">
                    <?php echo formError($errorArr , 'description') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="price">Giá khóa học</label>
                <input type="text" name="price" id="price" value="<?php 
                        if(!empty($oldData)) {
                            echo oldData($oldData, 'price');
                        }
                        ?>" class="form-control" placeholder="giá khóa học">
                <div class="error">
                    <?php echo formError($errorArr , 'price') ?>
                </div>
            </div>
            <div class="col-md-6 pb-3">
                <label for="thumbnail">Thumbnail</label>
                <input type="file" name="thumbnail" id="thumbnail" class="form-control" placeholder="thumbnail">
                <img id="previewImg" class="previewImg mt-3"
                    src="<?php echo !empty($oldData['thumbnail']) ? $oldData['thumbnail'] : ''; ?>" width="150px"
                    style="<?php echo !empty($oldData['thumbnail']) ? '' : 'display:none;'; ?>" alt="">

            </div>
            <div class="col-md-3 pb-3">
                <label for="group_id">Lịch vực</label>
                <select name="category_id" id="category_id" class="form-control form-select">

                    <?php 
                $getGroup = getAll("SELECT * FROM `course_category`");

                foreach($getGroup as  $item):
                ?>
                    <option value="<?php echo $item['id'] ?>"
                        <?php echo ($oldData['category_id'] === $item['id']) ? 'selected' : false ?>>
                        <?php echo $item['name'] ?></option>

                    <?php endforeach ?>

                </select>

            </div>

        </div>
        <div class="py-1 px-5">
            <button type="submit" class="btn btn-success fs-5 ">Xác nhận</button>
        </div>
    </form>

</div>




<script>
const thumb = document.getElementById('thumbnail');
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