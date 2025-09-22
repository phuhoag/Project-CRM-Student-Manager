<?php


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
}  


function layout($layoutName , $data =[]) {

   if(file_exists( require_once  PATH_URL_TEMPLATES . '/layout/' . $layoutName . '.php'))  {
     require_once  PATH_URL_TEMPLATES . '/layout/' . $layoutName . '.php' ;
   }

} 

// hàm gửi gmail; 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;



function sendMail($emailTo , $subject , $content) {
    $mail = new PHPMailer(true);

    try {
        // bật debug để thấy log Gmail
        $mail->SMTPDebug = SMTP::DEBUG_OFF;  
        $mail->Debugoutput = 'html'; // in ra HTML dễ đọc

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hoangkimquyphu260505@gmail.com'; 
        $mail->Password   = 'pwpoldvymyirwjmf';   // App Password (16 ký tự)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Recipients
        $mail->setFrom('hoangkimquyphu260505@gmail.com', 'Phu coding');
        $mail->addAddress($emailTo);

        // Content
        $mail->CharSet  = 'UTF-8';
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $content;

        if ($mail->send()) {
            return true;
        } else {
            echo "Mailer Error: " . $mail->ErrorInfo; // in lỗi thật ra
            return false;
        }
    } catch (Exception $e) {
        echo "Exception: {$mail->ErrorInfo}";
        return false;
    }
}

 

function isPost () {

    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        return true;
    } 
    return false;
}
 

function isGet() {

    if($_SERVER['REQUEST_METHOD'] === 'GET') {
        return true;
    } 

    return false;
}

// lọc dữ liệu;

function filterData($method = '') {
    $filterArray = [];
    if(empty($method)) {
        if(isGet()) {


            if(!empty($_GET)) {
                foreach($_GET as $key => $value) {
                    $key = strip_tags($key);

                    if(is_array($value)) {
                         $filterArray[$key] = filter_var($_GET[$key ] , FILTER_SANITIZE_SPECIAL_CHARS , FILTER_REQUIRE_ARRAY);
                    } else {
                        $filterArray[$key] = filter_var($_GET[$key ] , FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        }
            if(!empty($_POST)) {
                foreach($_POST as $key => $value) {
                    $key = strip_tags($key);

                    if(is_array($value)) {
                         $filterArray[$key] = filter_input(INPUT_POST, $key , FILTER_SANITIZE_SPECIAL_CHARS , FILTER_REQUIRE_ARRAY);
                    } else {
                        $filterArray[$key] = filter_input(INPUT_POST , $key , FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
    }else {
        if($method === 'get') {

            
            if(!empty($_GET)) {
                foreach($_GET as $key => $value) {
                    $key = strip_tags($key);

                    if(is_array($value)) {
                         $filterArray[$key] = filter_var($_GET[$key ] , FILTER_SANITIZE_SPECIAL_CHARS , FILTER_REQUIRE_ARRAY);
                    } else {
                        $filterArray[$key] = filter_var($_GET[$key ] , FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        } elseif ($method === 'post') {
              if(!empty($_POST)) {
                foreach($_POST as $key => $value) {
                    $key = strip_tags($key);

                    if(is_array($value)) {
                         $filterArray[$key] = filter_input(INPUT_POST, $key , FILTER_SANITIZE_SPECIAL_CHARS , FILTER_REQUIRE_ARRAY);
                    } else {
                        $filterArray[$key] = filter_input(INPUT_POST , $key , FILTER_SANITIZE_SPECIAL_CHARS);
                    }
                }
            }
        }
    }

    return $filterArray;
} 

// validate email; 

function validateEmail($email) {
    if(!empty($email)) {
        $checkemail = filter_var($email , FILTER_VALIDATE_EMAIL);
    } 
    return $checkemail;
} 

// validate int; 


function validateint ($number) {

if(!empty($number)) {
        $checkNumber = filter_var($number , FILTER_VALIDATE_INT);
    } 
    return $checkNumber;
    
} 


// validate phone;


function isPhone($phone) {

    $phoneFirst = false;

    if($phone[0] === '0') {
        $phoneFirst = true; 

        $phone = substr($phone , 1); 

       
    } 
    $checkPhone = false;
    if(validateint($phone)) {

    $checkPhone = true;
    } 

    if($phoneFirst && $checkPhone) {

        return true;
    } return false;
}  


// thông báo lỗi;


function getMsg($msg, $msg_type = 'success') {
    echo '<div class="annouce-message alert alert-' . $msg_type . '">';
    echo $msg;
    echo '</div>';
} 


// hiển thị lỗi
function formError($errors, $fieldName){
    return (!empty($errors[$fieldName])) ? '<div class="error">' . reset($errors[$fieldName]) . '</div>' : false;
} 

// hàm hiển thị giá trị cũ;

function oldData($oldData , $fieldName) {
    return !empty($oldData[$fieldName]) ? $oldData[$fieldName] : null;
}  

// hàm chuyển hướng;


function redirect($path , $pathFull = false) {
    if($pathFull) {
        header("Location: $path");
        exit();
    } else {
        $url = _HOST_URL . $path;
        header("Location: $url");
        exit();
    }
} 

// hàm kiểm  tra login;


function isLogin() { 

    $checkLogin = false;
    $tokenLogin = getSession('token_login');

    $checkToken = getOne("SELECT * FROM token_login WHERE token = '$tokenLogin'");

if(!empty($checkToken)) {
    $checkLogin = true;
} else {
    removeSession('token_login');
}
 
 
return $checkLogin;
}