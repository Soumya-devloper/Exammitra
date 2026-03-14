<!DOCTYPE html>
<html>
<head>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <title>Forgot Password</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .popup-box {
            background: white;
            width: 380px;
            padding: 35px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            animation: popup 0.5s ease;
        }

        .popup-box h2 {
            margin-bottom: 15px;
            font-size: 24px;
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .popup-box p {
            font-size: 16px;
            color: #444;
            line-height: 1.6;
        }

        .admin-contact {
            margin-top: 15px;
            font-weight: bold;
            color: #764ba2;
        }

        .btn {
            margin-top: 25px;
            display: inline-block;
            padding: 10px 25px;
            background: linear-gradient(90deg, #36d1dc, #5b86e5);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        @keyframes popup {
            from {
                transform: scale(0.8);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <div class="popup-box">
        <h2>Password Reset Notice</h2>
        <p>
            Password cannot be changed by users.<br>
            It can only be reset by the <b> department Administrator</b>.
        </p>

        <div class="admin-contact">
             mail on sahoosoumya670@gmail.com
        </div>
         
        <a href="login.php" class="btn">Go Back to Login</a>
    </div>

</body>
</html>