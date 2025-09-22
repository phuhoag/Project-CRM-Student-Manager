<?php


 $fullname = "";

 $errorFullName = "";

 $email = "";

 $errorEmail = "";

 $password = "";

 $errorPassword = "";


 if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(empty($_POST['fullname'])) {
        $errorFullName = "chưa có dữ liệu nhập vào" . '<br>';
    } else {
        $fullname = htmlspecialchars(trim($_POST['fullname']));
    } 
    if(empty($_POST['email'])) {
        $errorEmail = "chưa có dữ liệu nhập vào" . '<br>';
    } else {
        if(!filter_var($_POST['email'] ,  FILTER_VALIDATE_EMAIL) ) {
            $errorEmail =  "email không có @";
        } else {
            $email = htmlspecialchars(trim($_POST['email']));
        }
    } 
    if(empty($_POST['password'])) {
        $errorPassword = "chưa có dữ liệu nhập vào" . '<br>';
    } else {
        if(strlen($_POST['password']) < 6) {
            $errorPassword = "chưa đủ 6 kí tự";
        } else {
            $password = htmlspecialchars(trim($_POST['password']));
        }
    } 





    // nếu lỗi ;


    if($errorFullName === "") {
        echo "dữ liệu hợp lệ" . $fullname . '<br>';
    } else {
      echo  $errorFullName;
    }   

     if($errorEmail === "") {
        echo "dữ liệu hợp lệ" . $email . '<br>';
    } else {
      echo  $errorEmail;
    }  

       if($errorPassword === "") {
        echo "dữ liệu hợp lệ" . $password . '<br>';
    } else {
      echo  $errorPassword;
    } 


    
    
 }