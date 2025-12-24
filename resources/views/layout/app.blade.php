<!DOCTYPE html>
<html>
<head>
    <title>Quản lý sinh viên</title>
    <style>
        :root {
            --primary: #dc2626;
            --text: #1f2937;
            --muted: #6b7280;
            --bg: #f8fafc;
            --card: #ffffff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        header {
            background: var(--primary);
            color: #fff;
            padding: 14px 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }
        nav {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.2s ease;
        }
        nav a:hover { background: rgba(255,255,255,0.15); }
        h2.title {
            margin: 16px 0;
            text-align: center;
            letter-spacing: 0.5px;
        }
        .card {
            background: var(--card);
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px 10px;
            text-align: left;
        }
        th {
            background: #f1f5f9;
            font-weight: 600;
        }
        tr:nth-child(even) { background: #fff; }
        tr:nth-child(odd) { background: #fdfdfd; }
        a.button, button, .btn-link {
            display: inline-block;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            transition: opacity 0.15s ease, transform 0.05s ease;
        }
        a.button:hover, button:hover { opacity: 0.92; }
        a.button:active, button:active { transform: translateY(1px); }
        form .field { margin-bottom: 14px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input[type="text"], input[type="number"], select {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }
        .stack { display: flex; gap: 8px; flex-wrap: wrap; }
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin: 12px 0;
        }
        .alert.success { background: #ecfdf3; color: #166534; border: 1px solid #bbf7d0; }
        .alert.error { background: #fef2f2; color: #991b1b; border: 1px solid #fecdd3; }
        .muted { color: var(--muted); }
        .actions a, .actions form { display: inline-block; margin-right: 6px; }
    </style>
</head>
<body>

    <header>
        <div class="container">
            <nav>
                <a href="/students">Danh sách</a>
                <a href="/students/create">Thêm sinh viên</a>
                <a href="/students/by-class">Xem theo lớp</a>
                <a href="/students/statistics">Thống kê</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="title">HỆ THỐNG QUẢN LÝ SINH VIÊN</h2>

        @if (session('status'))
            <div class="alert success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                <strong>Lỗi nhập liệu:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>
