<!DOCTYPE html>
<html>
<head>
    <title>Login - SmartPresence</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            height: 100vh;
            background: linear-gradient(135deg, #103251dc, #0a3465da);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
        }

        .login-card {
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #0a3465;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            margin-bottom: 20px;
            color: #333;
        }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        .input-box input {
            width: 100%;
            padding: 12px 10px;
            border: none;
            border-bottom: 2px solid #ccc;
            outline: none;
            background: transparent;
            font-size: 16px;
        }

        .input-box label {
            position: absolute;
            top: 12px;
            left: 10px;
            color: #888;
            transition: 0.3s ease;
            pointer-events: none;
            background: transparent;
        }

        .input-box input:focus + label,
        .input-box input:not(:placeholder-shown) + label {
            top: -10px;
            font-size: 12px;
            color: #4facfe;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #4facfe;
            border: none;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #254d76;
        }

        .error {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-container">
    <div class="login-card">

        <h2>Welcome Back</h2>
        <p class="subtitle">Masuk ke Sistem Presensi</p>

        <!-- ERROR -->
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">

            <!-- CSRF -->
            <?= csrf_field(); ?>

            <!-- USERNAME / EMAIL -->
            <div class="input-box">
                <input type="text" name="username" placeholder=" " required>
                <label>Username / Email</label>
            </div>

            <!-- PASSWORD -->
            <div class="input-box">
                <input type="password" name="password" placeholder=" " required>
                <label>Password</label>
            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn-login">Login</button>

        </form>

    </div>
</div>

</body>
</html>