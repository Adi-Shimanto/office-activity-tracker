<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Office Activity Tracker</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://wallpapers.com/images/hd/the-office-background-u1jspctw6whjie4h.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .container {
            text-align: center;
            background: rgba(0, 0, 0, 0.4); /* translucent black overlay for readability */
            padding: 50px 80px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }
        h1 {
            margin-bottom: 40px;
            font-size: 3rem;
            font-weight: 700;
        }
        .btn {
            background: #5a4bcf;
            border: none;
            padding: 20px 50px;
            margin: 20px;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #4835a8;
        }
        .icons {
            display: flex;
            justify-content: center;
            gap: 60px;
        }
        .icon-text {
            margin-top: 15px;
            font-weight: 500;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Office Activity Tracker</h1>
        <div class="icons">
            <a href="{{ route('register') }}" class="btn">
                📝<br />
                <span class="icon-text">Employee Registration</span>
            </a>
            <a href="{{ route('login') }}" class="btn">
                🔐<br />
                <span class="icon-text">Login</span>
            </a>
        </div>
    </div>
</body>
</html>
