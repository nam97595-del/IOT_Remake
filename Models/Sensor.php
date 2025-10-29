<?php
class Sensor {
    private $filePath = 'sensor_data.txt'; 

    public function getLatestData() {
        if (!file_exists($this->filePath)) {
            return "Chưa có dữ liệu";
        }
        $data = file_get_contents($this->filePath);
        return $data ? $data : "Chưa có dữ liệu";
    }

    // --- THÊM HÀM MỚI NÀY VÀO ---
    /**
     * Ghi đè dữ liệu cảm biến mới nhất (được gọi bởi ApiController)
     * @param string $data: Dữ liệu thô từ ESP (ví dụ: "27.8 56.2")
     */
    public function setData($data) {
        file_put_contents($this->filePath, $data);
    }
}
?>