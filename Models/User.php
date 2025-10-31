<?php
class User {
    
    private $db; // Biến này sẽ là null nếu không được truyền vào

    //Nhận kết nối
    public function __construct(mysqli $db_connection) {
        $this->db = $db_connection; // Gán kết nối vào $this->db
    }

    public function getUser($username, $password) {
        
        $sql = "SELECT * FROM `user` WHERE `username` = ? AND `matkhau` = ?";

        // $this->db bây giờ đã có kết nối, $prepare sẽ thành công
        $stmt = $this->db->prepare($sql); 

        // Kiểm tra lỗi
        if ($stmt === false) {
            die("LỖI SQL PREPARE: " . $this->db->error);
        }
        
        $stmt->bind_param("ss", $username, $password); 
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }
}
?>