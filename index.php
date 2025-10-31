<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Tai cac lop loi
require_once 'Core/Router.php';
require_once 'Core/Database.php';

// Tai tat ca Controllers, Models
require_once 'Models/User.php';
require_once 'Controllers/UserController.php';

require_once 'Models/Led.php';       // Model cho LED
require_once 'Models/Sensor.php';    // Model cho Cảm biến
require_once 'Controllers/DashboardController.php'; // Controller cho Trang chính
require_once 'Controllers/ApiController.php';       // Controller cho ESP8266

$router = new Router(); 

// Router cho user
$router->add('GET', '/signin', 'UserController@showSigninForm');
$router->add('POST', '/signin', 'UserController@handleSignin');
$router->add('GET', '/signout', 'UserController@signout');
$router->add('GET', '/index', 'DashboardController@showDashboard');
$router->add('GET', '/led/{action}', 'DashboardController@handleLed');

// Routes cho API (8266)
$router->add('POST', '/data', 'ApiController@handleData');
$router->add('GET', '/led_status', 'ApiController@getLedStatus');

// Mặc định chuyển về /index nếu đã đăng nhập, nếu không về /signin
$defaultRoute = isset($_SESSION['username']) ? '/index' : '/signin';

// Lấy url, ví dụ: "signin" hoặc "led/ON"
$url = $_GET['url'] ?? ''; 

// Thêm dấu / vào đầu nếu nó không rỗng VÀ chưa có
if (!empty($url) && $url[0] !== '/') {
    $url = '/' . $url;
}

// Nếu $url rỗng (từ trang chủ) hoặc chỉ là dấu /
if (empty($url) || $url === '/') {
    $url = $defaultRoute; // Đặt nó là /signin hoặc /index
}

$router->dispatch($url, $_SERVER['REQUEST_METHOD']);
?>