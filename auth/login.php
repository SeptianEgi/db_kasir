<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Kasir</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: #0f172a; /* dark navy */
        }

        .login-box {
            background: #020617;
            width: 350px;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.8);
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 25px;
            color: #e5e7eb;
        }

        .login-box input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #1e293b;
            background: #020617;
            color: #e5e7eb;
            font-size: 14px;
        }

        .login-box input::placeholder {
            color: #64748b;
        }

        .login-box input:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 2px rgba(56,189,248,0.3);
        }

        .login-box button {
            width: 100%;
            padding: 12px;
            background: #38bdf8;
            border: none;
            color: #020617;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
        }

        .login-box button:hover {
            background: #0ea5e9;
        }

        .footer-text {
            margin-top: 15px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🌙 Login Sistem Kasir</h2>

    <form method="POST" action="proses_login.php">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <div class="footer-text">
    </div>
</div>

</body>
</html>
