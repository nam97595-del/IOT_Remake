<?php
class Led {
    private $filePath = 'led_statuses.json'; // Giả sử file này nằm ngoài webroot

    // Lấy trạng thái của 1 LED
    // Tham số: $quyenhan (int) - ID của LED
    // Return: "ON" hoặc "OFF" (string)
    public function getStatus($quyenhan) {
        $json_data = file_get_contents($this->filePath);
        $statuses = json_decode($json_data, true);
        return $statuses[$quyenhan] ?? "OFF";
    }

    // Cập nhật trạng thái
    // Tham số: $quyenhan (int), $status ("ON" hoặc "OFF")
    // Return: void (không có gì)
    public function setStatus($quyenhan, $status) {
        $json_data = file_get_contents($this->filePath);
        $statuses = json_decode($json_data, true);
        
        $statuses[$quyenhan] = $status;
        
        file_put_contents($this->filePath, json_encode($statuses, JSON_PRETTY_PRINT));
    }
}
?>