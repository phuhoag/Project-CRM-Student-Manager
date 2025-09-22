<?php



if (!defined('_Phu')) {
    die('Lỗi truy cập trang');
}  
$data = [
    'title' => 'Danh sách Danh Khóa Học'


]; 



layout('header' , $data);
layout('sidebar'); 


$filter = filterData();

$chuoiWhere = '';
$cate = '';
$keyword = ''; 

// xử lý phân trang;


$maxData = getRows("SELECT id FROM course"); // tổng dữ liệu

$parPage = 3; // số dòng dữ liệu mỗi trang
$maxPage = ceil($maxData/$parPage); // tính max page 
$offset = 0;

$msg = getsessionFash('msg');
$msg_type = getsessionFash('msg_type');

$page = isset($filter['page']) ? (int)$filter['page'] : 1;
if ($page > $maxPage || $page < 1) {
    $page = 1;
}
$offset = ($page - 1) * $parPage;



if (isGet()) {
    if (isset($filter['keyword'])) {
        $keyword = $filter['keyword'];
    }
    if (isset($filter['cate'])) {
        $cate = $filter['cate'];
    }
}

if (!empty($keyword)) {
    if (strpos($chuoiWhere, 'WHERE') == false) {
        $chuoiWhere .= ' WHERE ';
    } else {
        $chuoiWhere .= ' AND ';
    }
    $chuoiWhere .= "(a.name LIKE '%$keyword%' OR a.description LIKE '%$keyword%')";

}

if (!empty($cate)) {
    if (strpos($chuoiWhere, 'WHERE') == false) {
        $chuoiWhere .= ' WHERE ';
    } else {
        $chuoiWhere .= ' AND ';
    }
    $chuoiWhere .= "a.category_id = $cate ";
}



$getDetailUser = getAll("
    SELECT a.id, a.name, a.price, a.created_at, a.thumbnail , b.name as name_cate
    FROM course a
    LEFT JOIN `course_category` b ON a.category_id = b.id
     $chuoiWhere
    ORDER BY a.created_at DESC
    LIMIT $offset, $parPage
");





// xử lý query


if(!empty($_SERVER['QUERY_STRING'])) {

    $queryString  = $_SERVER['QUERY_STRING'];
    $queryString = str_replace('&page='.$page , '' , $queryString);
} 




?>

<div class="container mt-3">
    <div class="container-fluid">
        <a href="?modules=course&action=add" class="btn btn-success mb-3"><i class="fa-solid fa-plus"></i>Thêm mới Khóa
            Học</a>

        <?php if(!empty($msg) && !empty($msg_type)) {
                    getMsg($msg , $msg_type );
                } ?>

        <form class="mb-5" action="?modules=users&action=search" method="get">
            <input type="hidden" name="modules" value="course">
            <input type="hidden" name="action" value="list">
            <div class="row">
                <div class="col-md-3">
                    <select class="form-select form-control" name="cate" id="">
                        <option value="">Lĩnh vực</option>
                        <?php 
    $getCate = getAll("SELECT * FROM `course_category`");
    foreach($getCate as $key => $item):
    ?>
                        <option value="<?php echo $item['id'] ?>"
                            <?php echo ($cate == $item['id']) ? 'selected' : '' ?>>
                            <?php echo $item['name'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-7">
                    <input type="text" class="form-control" value="<?php echo (!empty($keyword))  ? $keyword : false ?>"
                        name="keyword" id="" placeholder="Nhập thông tin tìm kiếm...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
            </div>
        </form>
        <table class="table table-bordered text-center  ">
            <thead>
                <tr>
                    <th scope="col">STT</th>
                    <th scope="col">Tên Khóa Học</th>
                    <th scope="col">Thumbnail</th>
                    <th scope="col">Gía</th>
                    <th scope="col">Lịch lực</th>
                    <th scope="col">Sửa</th>
                    <th scope="col">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($getDetailUser as $key => $item): ?>
                <tr>
                    <th scope="row"><?php echo $key+1 ?></th>
                    <td><?php echo $item['name'] ?></td>
                    <td>
                        <?php if (!empty($item['thumbnail'])): ?>
                        <img src="<?php echo $item['thumbnail']; ?>" alt="thumbnail" width="80" height="80"
                            style="object-fit: cover;">
                        <?php else: ?>
                        <span>Không có ảnh</span>
                        <?php endif; ?>
                    </td>

                    <td><?php echo $item['price'] ?></td>
                    <td><?php echo $item['name_cate'] ?></td>
                    <td><a href="?modules=course&action=edit&id=<?php echo $item['id'] ?>"
                            class="btn btn-warning">Sửa</a></td>
                    <td><a href="?modules=course&action=delete&id=<?php echo $item['id'] ?>" class="btn btn-danger"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa không?')">Xóa</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
        <nav aria-label="Page navigation example">


            <ul class="pagination">
                <!-- xử lý nút trước -->
                <?php 
                 
                 if($page > 1):
                   
                
                 ?>

                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString ?>&page=<?php echo $page -1; ?>">Trước</a></li>
                <?php endif; ?>


                <!-- tính vị trí ban đầu 3 2 1 -->
                <?php 
                     $start = $page - 2;
                    if($start < 1) {
                     $start = 1;
                    }

                ?>

                <?php 
                if($start > 1):
                

                ?>
                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString ?>&page=<?php echo $start - 1; ?>">...</a></li>

                <?php endif; 
                $end = $page + 1;
                if($end > $maxPage) {
                    $end = $maxPage;
                }

                
                ?>

                <?php for($i = $start; $i <= $end; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?<?php echo $queryString ?>&page=<?php echo $i; ?>">
                        <?php echo $i ?>
                    </a>
                </li>



                <?php 
                endfor;
                if($end < $maxPage):
                

                ?>
                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString ?>&page=<?php echo $end + 1; ?>">...</a></li>

                <?php endif; 
                ?>
                <!-- xử lý nút sau -->
                <?php 
                 
                 if($page < $maxPage):
                   
                
                 ?>

                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString ?>&page=<?php echo $page +1; ?>">Sau</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</div>



<script>



</script>



<?php 

layout('footer'); 