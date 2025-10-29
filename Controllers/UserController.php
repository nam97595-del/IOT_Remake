<?php
class UserController {
    
    private $userModel; // Biến này sẽ giữ Model

     //Hàm này chạy MỖI KHI router gọi "new UserController()"

    public function __construct() {
        // 1. Tạo kết nối CSDL
        // (Đảm bảo bạn đã sửa require 'Core/Database.php' trong index.php)
        $db = (new Database())->connect();
        
        // 2. "Bơm" (inject) kết nối CSDL vào Model
        // $this->userModel bây giờ là một đối tượng User HỢP LỆ
        $this->userModel = new User($db); 
    }

    // Hiển thị form đăng nhập
    public function showSigninForm($error = null) {
        require 'Templates/signin.php';
    }


    //HÀM XỬ LÝ ĐĂNG NHẬP (Dòng 25)
    public function handleSignin() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $this->userModel->getUser($username, $password);

        if ($user) {
            // Đăng nhập thành công! Lưu vào session
            $_SESSION['username'] = $user['username'];
            $_SESSION['quyenhan'] = $user['quyenhan'];
            
            // Chuyển hướng đến trang chính
            header("Location: index");
            exit();
        } else {
            // Đăng nhập thất bại, gọi lại form với thông báo lỗi
            $this->showSigninForm("Sai tài khoản hoặc mật khẩu!");
        }
    }

    // Đăng xuất
    public function signout() {
        session_destroy();
        header("Location: signin");
        exit();
    }
}
?>