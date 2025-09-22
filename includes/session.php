<?php


if(!defined('_Phu')) {
    die('lỗi truy cập trang');
} 


// set session;


function setSession ($key , $value) {

    if(!empty(session_id())) {
        $_SESSION[$key] = $value;
        return true;
    } 
    return false;
} 

// lấy dữ liệu từ session;


function getSession ($key = '') {
    if(empty($key))  {
        return $_SESSION;
    } else { 

        if(isset($_SESSION[$key])) {
            return $_SESSION[$key];
        }
        return false;
    }
} 

// xóa session;
 
function  removeSession($key = '') {
    if(empty($key)) {
        session_destroy();
        return true;
    } else {
        if(isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        } 

        return true;
    } 
    return false;
} 

// tạo session flash;

function setsessionFash($key , $value) {
    $key = $key . 'flash';

    $rel = setSession($key , $value) ;
    return $rel;
} 

// tạo get session flash; 

function getsessionFash($key) {
     $key = $key . 'flash'; 

     $rel =  getSession($key); 

      removeSession($key);

      return $rel;
}