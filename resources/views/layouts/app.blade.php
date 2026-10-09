<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pickle Garden')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0b1a13; color: #fff; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: 40px auto; background: #142820; padding: 30px; border-radius: 16px; }
        h1, h2 { color: #a3e635; }
        label { display: block; margin: 14px 0 6px; font-weight: 500; }
        input, textarea, select { width: 100%; padding: 12px; border: 1px solid #334155; border-radius: 8px; background: #0f172a; color: #fff; margin-bottom: 14px; }
        button, .btn { padding: 12px 18px; background: #a3e635; color: #0b1a13; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        button:hover, .btn:hover { background: #bef264; }
        .danger { background: #ef4444; color: #fff; }
        .msg { padding: 12px; border-radius: 8px; margin-bottom: 16px; }
        .msg.success { background: #14532d; color: #a3e635; }
        .msg.error { background: #7f1d1d; color: #fca5a5; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { padding: 10px; border: 1px solid #334155; text-align: left; }
        th { background: #0f172a; color: #a3e635; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: #0f172a; padding: 16px; border-radius: 12px; margin-bottom: 14px; border: 1px solid #334155; }
        img { max-width: 120px; border-radius: 8px; }
        .times { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 8px 0; }
        .times label { display: flex; align-items: center; gap: 8px; background: #0f172a; padding: 10px; border-radius: 8px; cursor: pointer; border: 1px solid #334155; }
        .times input { width: auto; margin: 0; }
        .logout { float: right; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
