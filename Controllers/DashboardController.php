<?php
class DashboardController {
    
    private $ledModel;
    private $sensorModel;

    public function __construct() {
        $this->ledModel = new Led();
        $this->sensorModel = new Sensor();
    }

    // Hàm kiểm tra đăng nhập (để tái sử dụng)
    private function checkAuth() {
    if (!isset($_SESSION['username'])) {
        $base = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/";
        header("Location: " . $base . "signin");
        exit();
    }
}


    // Hiển thị trang chính (GET /index)
    // Return: void (gọi View)
    public function showDashboard() {
        $this->checkAuth(); // Kiểm tra đăng nhập

        // Lấy dữ liệu từ Session
        $username = $_SESSION['username'];
        $quyenhan = $_SESSION['quyenhan'];

        // Lấy dữ liệu từ Models
        $led_status = $this->ledModel->getStatus($quyenhan);
        $sensor_data = $this->sensorModel->getLatestData(); // "27.8 56.2"

        // Tách dữ liệu cảm biến
        list($temperature, $humidity) = explode(" ", $sensor_data) + ["--", "--"];

        // Gọi View (Templates/index.php) và truyền biến vào
        require 'Templates/index.php';
        
    }

    // Xử lý khi nhấn nút BẬT/TẮT (GET /led/ON hoặc /led/OFF)
    // Tham số: $params (array) - mảng chứa các tham số từ URL
    // Return: void (chuyển hướng)
    public function handleLed($params) {
        $this->checkAuth();
        
        $action = $params['action']; // "ON" hoặc "OFF"
        $quyenhan = $_SESSION['quyenhan'];

        if ($action == "ON") {
            // 1. Cập nhật Model
            $this->ledModel->setStatus($quyenhan, "ON");
            
            // 2. Gọi View "BẬT" (đường dẫn tính từ index.php)
            require 'Templates/led_on.php';

        } else if ($action == "OFF") {
            // 1. Cập nhật Model
            $this->ledModel->setStatus($quyenhan, "OFF");
            
            // 2. Gọi View "TẮT" (đường dẫn tính từ index.php)
            require 'Templates/led_off.php';

        }
    }
}
?>