<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Đã BẬT LED</title>
    <?php
        // Tự động lấy đường dẫn gốc
        $base = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . "/";
        echo '<base href="' . $base . '">';
    ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { text-align: center; padding-top: 50px; background-color: #f4f4f4; }
        .status-card { 
            max-width: 400px; 
            margin: auto; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1); 
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card status-card">
            <div class="card-body p-5">
                <h1 class="card-title">💡 Điều khiển LED</h1>
                
                <p class="mb-4">Trạng thái hiện tại:</p>
                
                <button class="btn btn-success btn-lg w-100" disabled>
                    ĐÃ BẬT (ON)
                </button>
                
                <hr class="my-4">
                
                <a href="index" class="btn btn-primary w-100">
                    &larr; Quay về trang chính
                </a>
            </div>
        </div>
    </div>
</body>
</html>