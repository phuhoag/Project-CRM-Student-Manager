<?php


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  


function getAll ($sql) {
    global $conn;
    $stm = $conn -> prepare($sql);
    $stm -> execute();  

    $result = $stm -> fetchAll(PDO::FETCH_ASSOC); 

    return $result;
} 


function getOne ($sql, $params = []) {
    global $conn;
    $stm = $conn->prepare($sql);
    $stm->execute($params);
    return $stm->fetch(PDO::FETCH_ASSOC); // chỉ trả về 1 row
}
  


function getRows ($sql) {
  global $conn;
    $stm = $conn -> prepare($sql);
    $stm -> execute();  
    $rel = $stm -> rowCount();
    return $rel;

   
}



function insert($table , $data) {
     global $conn;
   
    $keys = array_keys($data); 

    $cot = implode(',' , $keys);

    $place = ":" . implode(',:' , $keys);

 
    $sql = "INSERT INTO $table ($cot) VALUES ($place)"; 

    $stm =  $conn -> prepare($sql); 
    
    $rel =  $stm  -> execute($data);
    
    return $rel;
     
    
}  

// hàm đếm số dòng trả về;




// update;


function update($table , $data , $condition = '') { 
    $update =  ''; 
    global $conn;

    foreach($data as $keys  => $value) {
        $update .= $keys . '=:' .$keys . ',';
    } 
    $update  = trim($update , ',');

    if(!empty($condition)) {
        $sql = "UPDATE $table SET $update WHERE $condition"; 
    } else {
        $sql = "UPDATE $table SET $update";
    }

    $stm =  $conn->prepare($sql); 

    // chạy lệnh sql;
    if ($stm->execute($data)) {
        return true;   // cập nhật thành công
    } else {
        return false;  // cập nhật thất bại
    }
}
 

// hàm xóa 


function delete($table , $condition) {
    global $conn;

    if (!empty($condition)) {
        $sql = "DELETE FROM $table WHERE $condition"; 
    } else {
        $sql = "DELETE FROM $table";
    }
    
    $stm = $conn->prepare($sql);
    $result = $stm->execute();
    
    return $result; 
}
 

// hàm lấy id insert mới
function LastID () {

    global $conn;

    return $conn -> lastInsertId();
}