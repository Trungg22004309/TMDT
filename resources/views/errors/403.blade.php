<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden - Truy cập bị chặn</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #0d1117;
            color: #c9d1d9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
        }
        .container {
            text-align: center;
            max-width: 600px;
            padding: 40px;
            background: #161b22;
            border: 2px solid #f85149;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(248, 81, 73, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }
        .icon-shield {
            font-size: 80px;
            color: #f85149;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        h1 {
            font-size: 3rem;
            color: #f85149;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #ffffff;
        }
        p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #8b949e;
            background: #21262d;
            padding: 15px;
            border-left: 4px solid #f85149;
            border-radius: 4px;
            text-align: left;
        }
        .btn-back {
            display: inline-block;
            padding: 12px 30px;
            background-color: #f85149;
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.9rem;
        }
        .btn-back:hover {
            background-color: #da3633;
            box-shadow: 0 0 15px rgba(248, 81, 73, 0.4);
            transform: translateY(-2px);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-2px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="icon-shield">🛡️</div>
        <h1>403 ERROR</h1>
        <h2>ACCESS DENIED</h2>
        
        <p>
            <strong>Cảnh báo hệ thống:</strong> <br>
            {{ $exception->getMessage() ?: 'Bạn không có quyền truy cập vào tài nguyên này.' }}
        </p>

        <a href="{{ route('login') }}" class="btn-back">Quay lại trang Đăng nhập</a>
    </div>

</body>
</html>