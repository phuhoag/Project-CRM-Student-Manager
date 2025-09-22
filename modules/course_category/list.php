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


$maxData = getRows("SELECT id FROM course_category"); // tổng dữ liệu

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
    
}

if (!empty($keyword)) {
    if (strpos($chuoiWhere, 'WHERE') == false) {
        $chuoiWhere .= ' WHERE ';
    } else {
        $chuoiWhere .= ' AND ';
    }
    $chuoiWhere .= "(name LIKE '%$keyword%' OR slug LIKE '%$keyword%')";

} 






$getDetailCate = getAll("
    SELECT *
    FROM course_category $chuoiWhere 
    LIMIT $offset, $parPage
"); 


if(!empty($keyword)) {
   // tổng dòng
$sqlCount = "SELECT COUNT(*) as total FROM course_category $chuoiWhere";
$totalRow = getOne($sqlCount);
$maxData = $totalRow['total'];

$parPage = 3; 
$maxPage = ceil($maxData/$parPage);

}





// xử lý query


if(!empty($_SERVER['QUERY_STRING'])) {

    $queryString  = $_SERVER['QUERY_STRING'];
    $queryString = str_replace('&page='.$page , '' , $queryString);
} 




?>

<div class="container mt-3">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <h2>Thêm mới hoặc chỉnh sửa</h2>
            </div>
            <div class="col-md-6">
                <h2>Danh sách lĩnh vực</h2>
                <?php if(!empty($msg) && !empty($msg_type)) {
                    getMsg($msg , $msg_type );
                } ?>

                <form class="mb-5" action="?modules=users&action=search" method="get">
                    <input type="hidden" name="modules" value="course_category">
                    <input type="hidden" name="action" value="list">
                    <div class="row">
                        <div class="col-md-3">

                        </div>
                        <div class="col-md-10">
                            <input type="text" class="form-control"
                                value="<?php echo (!empty($keyword))  ? $keyword : false ?>" name="keyword" id=""
                                placeholder="Nhập thông tin tìm kiếm...">
                        </div>
                        <div class="col-md-1  ">
                            <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
                        </div>
                    </div>
                </form>
                <table class="table table-bordered text-center  ">
                    <thead>
                        <tr>
                            <th scope="col">STT</th>
                            <th scope="col">Tên </th>
                            <th scope="col">Thời gian</th>
                            <th scope="col">Sửa</th>
                            <th scope="col">Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($getDetailCate as $key => $item): ?>
                        <tr>
                            <th scope="row"><?php echo $key+1 ?></th>
                            <td><?php echo $item['name'] ?></td>
                            <td><?php echo $item['created_at'] ?></td>
                            <td><a href="?modules=course_category&action=edit&id=<?php echo $item['id'] ?>"
                                    class="btn btn-warning">Sửa</a></td>
                            <td><a href="?modules=course_category&action=delete&id=<?php echo $item['id'] ?>"
                                    class="btn btn-danger"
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







        <?php 

layout('footer'); 