<?php

class Router {
    
    // Biến này sẽ chứa tất cả các route đã đăng ký
    private $routes = [
        'GET' => [],
        'POST' => []
    ];

    // Mảng để lưu các tham số động từ URL (ví dụ: "ON" trong /led/ON)
    private $params = [];

    public function add($method, $path, $handler) {
        
        // Chuyển đổi đường dẫn /led/{action} thành một mẫu Regex
        // Nó sẽ trở thành: #^/led/([^/]+)$#
        $path = preg_replace('/\{([a-z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $regex = "#^" . $path . "$#i"; // Thêm # (delimiters) và ^ $ (start/end)

        $this->routes[$method][$regex] = $handler;
    }

    public function dispatch($url, $method) {
        // Lấy tất cả các route đã đăng ký cho phương thức này (GET hoặc POST)
        $routesForMethod = $this->routes[$method] ?? [];

        // Lặp qua từng route để tìm xem URL có khớp không
        foreach ($routesForMethod as $regex => $handler) {
            
            // Dùng regex để so khớp URL
            if (preg_match($regex, $url, $matches)) {
                
                // --- ĐÃ TÌM THẤY ROUTE! ---

                // 1. Lấy các tham số (ví dụ: {action} = "ON")
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $this->params[$key] = $value; // $params['action'] = 'ON'
                    }
                }

                // 2. Tách chuỗi handler "Controller@method"
                $parts = explode('@', $handler);
                $controllerName = $parts[0]; // Ví dụ: "DashboardController"
                $methodName = $parts[1];     // Ví dụ: "handleLed"

                // 3. Kiểm tra xem file Controller có tồn tại không
                $controllerFile = "Controllers/" . $controllerName . ".php";
                if (!file_exists($controllerFile)) {
                    die("Lỗi: Không tìm thấy file Controller: $controllerFile");
                }
                
                // (require file này trong index.php rồi)
                // require_once $controllerFile;

                // 4. Kiểm tra xem Lớp (Class) có tồn tại không
                if (!class_exists($controllerName)) {
                    die("Lỗi: Không tìm thấy Lớp (Class) $controllerName trong file $controllerFile");
                }

                // 5. Tạo đối tượng Controller
                $controller = new $controllerName();

                // 6. Kiểm tra xem Hàm (Method) có tồn tại không
                if (!method_exists($controller, $methodName)) {
                    die("Lỗi: Không tìm thấy Hàm (Method) $methodName trong Controller $controllerName");
                }

                // 7. Gọi hàm và truyền tham số vào
                $controller->{$methodName}($this->params);
                
                return; // Dừng tìm kiếm
            }
        }

        // --- KHÔNG TÌM THẤY ROUTE ---
        // Nếu vòng lặp kết thúc mà không tìm thấy gì, báo lỗi 404
        http_response_code(404);
        echo "<h1>404 Not Found</h1>";
        echo "Không tìm thấy trang cho URL: /$url";
    }
}
?>