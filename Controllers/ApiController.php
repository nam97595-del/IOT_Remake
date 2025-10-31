<?php
// TÊN LỚP (ApiController) PHẢI KHỚP VỚI TÊN FILE
class ApiController {
    
    private $ledModel;
    private $sensorModel;

    // Hàm khởi tạo: Lấy các Model
    public function __construct() {
        $this->ledModel = new Led();
        $this->sensorModel = new Sensor();
    }

    // ===================================================================
    // GHI CHÚ CHO TEAM (1): API NHẬN DỮ LIỆU TỪ ESP8266
    // ===================================================================
    /**
     * Xử lý POST /data
     * ESP8266 sẽ gửi dữ liệu (ví dụ: "27.8 56.2") đến URL này.
     * Server sẽ lưu dữ liệu và trả về "OK".
     */
    public function handleData() {
        // Đọc dữ liệu thô (raw data) mà ESP8266 gửi lên
        $data_from_esp = file_get_contents('php://input');

        if (!empty($data_from_esp)) {
            // Gọi Model để lưu dữ liệu (Chúng ta cần thêm hàm này)
            $this->sensorModel->setData($data_from_esp);
            
            // Phản hồi "OK" cho ESP
            echo "OK";
        } else {
            http_response_code(400); // Bad Request
            echo "Loi: Khong co du lieu";
        }
    }

    // ===================================================================
    // GHI CHÚ CHO TEAM (2): API CUNG CẤP TRẠNG THÁI LED CHO ESP8266
    // ===================================================================
    /**
     * Xử lý GET /led_status
     * ESP8266 sẽ gọi URL này (ví dụ: /led_status?id=1) để HỎI 
     * xem LED (theo quyền 1) đang BẬT hay TẮT.
     * Server chỉ trả về "ON" hoặc "OFF".
     */
    public function getLedStatus() {
        // Lấy ID/Quyền hạn mà ESP muốn hỏi (ví dụ: id=1)
        $quyenhan_id = $_GET['id'] ?? 1; // Mặc định là 1

        // Gọi Model để lấy trạng thái
        $status = $this->ledModel->getStatus($quyenhan_id);
        
        // In ra chuỗi "ON" hoặc "OFF" (ESP8266 sẽ đọc chuỗi này)
        echo $status;
    }
}
?>