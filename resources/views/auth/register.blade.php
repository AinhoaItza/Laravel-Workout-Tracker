<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Workout Tracker</title>
    <link href="{{ asset('css/style.css') }}" type="text/css" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden;  /* ✅ Sin scroll */
        }

        body {
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
        }

        .login-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 40px;  /* ✅ Más estrecho (antes 20px) */
            background-color: #1a4d7a;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            flex-shrink: 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 24px;  /* ✅ Más pequeño */
            font-weight: bold;
        }

        .create-account-btn {
            background-color: #ffc107;  /* ✅ Color amarillo (como emoji 💪) */
            color: #333;  /* ✅ Texto oscuro para contraste */
            padding: 10px 22px;  /* ✅ Más compacto */
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .create-account-btn:hover {
            background-color: #ffb300;  /* ✅ Amarillo más oscuro al hover */
            text-decoration: none;
        }

        .login-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            overflow: hidden;  /* ✅ Sin scroll */
        }

        .login-container {
            background: white;
            padding: 35px;
            border-radius: 8px;
            border: 3px solid #1a4d7a;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }

        .login-container h1 {
            color: #0d47a1;
            text-align: center;
            margin-bottom: 25px;
            border: none;
            padding: 0;
            font-size: 26px;
        }

        .error-message {
            background-color: #fee;
            border: 2px solid #f44336;
            color: #c62828;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .login-container form {
            display: flex;
            flex-direction: column;
            gap: 18px;
            background: transparent;
            padding: 0;
            box-shadow: none;
            margin: 0;
        }

        .login-container form > div {
            margin: 0;
        }

        .login-container label {
            color: #0d47a1;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .login-container input {
            width: 100%;
            padding: 11px;
            border: 2px solid #bbdefb;
            border-radius: 4px;
            font-size: 15px;
        }

        .login-container input:focus {
            outline: none;
            border-color: #2196f3;
        }

        .login-container button {
            width: 100%;
            padding: 13px;
            background-color: #1a4d7a;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 8px;
        }

        .login-container button:hover {
            background-color: #2196f3;
        }

        .test-credentials {
            margin-top: 22px;
            padding: 14px;
            background-color: #e3f2fd;
            border-left: 4px solid #2196f3;
            border-radius: 4px;
            font-size: 13px;
        }

        .test-credentials strong {
            display: block;
            margin-bottom: 10px;
            color: #0d47a1;
            font-size: 14px;
        }

        .test-credentials table {
            width: 100%;
            border-collapse: collapse;
        }

        .test-credentials td {
            padding: 5px 6px;
            color: #555;
        }

        .test-credentials td:first-child {
            font-weight: 600;
            color: #0d47a1;
            width: 90px;
        }

        .test-credentials tr:not(:last-child) td {
            border-bottom: 1px solid #bbdefb;
        }
    </style>
</head>
<body>
    <div class="login-header">
        <div class="logo">
            💪 Workout Tracker
        </div>
        <a href="/register" class="create-account-btn">Create Account</a>
    </div>

    <div class="login-wrapper">
        <div class="login-container">
            <h1>Sign In</h1>
            
            @if(session('error'))
                <div class="error-message">
                    {{ session('error') }}
                </div>
            @endif
            
            <form method="POST" action="/login">
                @csrf
                
                <div>
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required autofocus>
                </div>
                
                <div>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div>
                    <button type="submit">Sign In</button>
                </div>
            </form>
            
            <div class="test-credentials">
                <strong>Test Accounts:</strong>
                <table>
                    <tr>
                        <td>👤 Ana:</td>
                        <td>ana@example.com</td>
                        <td>password</td>
                    </tr>
                    <tr>
                        <td>👤 Bob:</td>
                        <td>bob@example.com</td>
                        <td>password</td>
                    </tr>
                    <tr>
                        <td>👤 Admin:</td>
                        <td>admin@example.com</td>
                        <td>admin123</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>
</html>