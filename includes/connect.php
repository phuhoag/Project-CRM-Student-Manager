<?php


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
} 





try {  


if(class_exists('PDO')) {
    $options = array(
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8", 
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION       
);
    $dns = _DRIVER . ':host=' . _HOST .  ';dbname=' . _DB;
    $conn = new PDO( $dns , _USER , _PASS , $options );
   
    

}


} catch(Exception $ex) { 

    echo "lỗi kết nối" . $ex -> getMessage();

}   