<?php 


const _Phu = true;  



const _MODULES = 'dashboard';

const _ACTION = 'index';

// khai báo database;


const _HOST = 'localhost';

const _DB = 'manager_phu';
const _USER = 'root';

const _PASS = '';

const _DRIVER = 'mysql';


// thiết lập debug;

const _DEBUG = true;


// thiết lập host;


define('_HOST_URL' , 'http://' . $_SERVER['HTTP_HOST'] . '/manager_course');

define('_HOST_URL_TEMPLATES' , _HOST_URL . '/templates'); 

// thiết lập path; 


define('PATH_URL' , __DIR__);

define('PATH_URL_TEMPLATES' , PATH_URL . './templates'); 