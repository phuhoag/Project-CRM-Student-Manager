<?php

// date_default_timezone_set('Asia/Ho_Chi_minh');

// echo date('Y:m:d H:i:s'); 

session_start();

ob_start(); 



require_once 'config.php';   
require_once './includes/connect.php';
require_once './includes/database.php'; 
require_once './includes/session.php'; 
require_once './includes/mailer/Exception.php';
require_once './includes/mailer/PHPMailer.php';
require_once './includes/mailer/SMTP.php';
require_once './includes/function.php';
require_once './templates/layout/index.php'; 


























// $rel = validateEmail('phugmail.com');
// var_dump($rel);


// $rel = validateint(6.5);
// var_dump($rel); 

// $rel  = isPhone('0123456789');

// if($rel) {
//     echo 'số điện thoại hợp lệ';
// } else {
//     echo 'số điện thoại không hợp lệ';
// }


// password_hash ,  password_verify

// $pass = 123456;


// $rel  = password_hash($pass , PASSWORD_DEFAULT);

// echo $rel;
 

// $pass_user_input = '123456';

// $rel2 =    password_verify($pass_user_input ,$rel );


// echo '<br>' . $rel2; 


// if($rel2) {
//     echo 'mật khẩu hợp lệ';
// } else {
//     echo '<br>'  .'mật khẩu không hợp lệ';
// }




// sendMail('abc@gmail.com' , 'test gmail' , 'hello');

// setSession('coder' , ' học php');  



// removeSession('phu');

// $a = getSession('phu'); 


// echo $a;


// setsessionFash('mai' , 'học'); 


// $rel = getsessionFash('mai'); 

// echo $rel;

// echo '<pre>';
// print_r($_SESSION); 
// echo '</pre>';

// $rel = getAll("SELECT * FROM ");


// echo '<pre>';

// print_r($rel); 
// echo '</pre>';

// die(); 


//   $data = [
//             'fullname' => 'hoang nam',
//             'email' => 'nam@gmail.com',
//             'phone' => '099999999'
//         ];  


// insert('users' , $data);

// $rel = LastID();

// echo $rel;





// update

// $codition = 'id = 1';
// update('course_category' , $data , $codition);
// die(); 

// delete;

// $codition = 'id = 1';
// delete('users'  , $codition);  

// đếm số dòng

// $rel = getRows("SELECT * FROM course ");

// echo $rel; 




// truy vấn nhiều dòng;
// $rel2 = getOne("SELECT * FROM course WHERE id = 2"); 

// echo '<pre>';

// print_r($rel2); 
// echo '</pre>';

// die(); 



$modules = _MODULES;

$action = _ACTION;

if(!empty($_GET['modules'])) {
    $modules = $_GET['modules'];
} 


if(!empty($_GET['action'])) {
    $action = $_GET['action'];
} 



$path = 'modules/' . $modules . '/' . $action . '.php';


if(!empty($path)) {
 
    if(file_exists($path)) { 
        require_once $path;
    } else {
        require_once './modules/error/404.php';
    }

} else {
    require_once './modules/error/500.php';
}