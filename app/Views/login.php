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
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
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

        /* Label naik hanya saat fokus atau sudah diisi */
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

        .captcha-box {
            display: flex;
            justify-content: center;
            margin-bottom: 10px;
        }

        #captchaCanvas {
            background: #f1f1f1;
            border-radius: 8px;
            cursor: pointer;
            border: 1px solid #ccc;
        }

        .refresh-text {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-bottom: 10px;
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
        <p class="subtitle">Masuk ke sistem presensi</p>

        <!-- ERROR -->
        <?php if(session()->getFlashdata('error')): ?>
            <div class="error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">

            <!-- USERNAME -->
            <div class="input-box">
                <input type="text" name="username" placeholder=" " required>
                <label>Username</label>
            </div>

            <!-- PASSWORD -->
            <div class="input-box">
                <input type="password" name="password" placeholder=" " required>
                <label>Password</label>
            </div>

            <!-- CAPTCHA CANVAS -->
            <div class="captcha-box">
                <canvas id="captchaCanvas" width="160" height="50"></canvas>
            </div>

            <div class="refresh-text">Klik captcha untuk refresh</div>

            <!-- CAPTCHA INPUT -->
            <div class="input-box">
                <input type="text" name="captcha" placeholder=" " required>
                <label>Masukkan Captcha</label>
            </div>

            <!-- SIMPAN CAPTCHA ASLI -->
            <input type="hidden" id="captchaText" value="<?= $captcha ?>">

            <!-- BUTTON -->
            <button type="submit" class="btn-login">Login</button>

        </form>

    </div>
</div>

<!-- SCRIPT CAPTCHA -->
<script>
const canvas = document.getElementById("captchaCanvas");
const ctx = canvas.getContext("2d");

function drawCaptcha() {
    const text = document.getElementById("captchaText").value;
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    // Background
    ctx.fillStyle = "#f7f7f7";
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Noise dots
    for (let i = 0; i < 50; i++) {
        ctx.fillStyle = "rgba(0,0,0,0.2)";
        ctx.beginPath();
        ctx.arc(
            Math.random() * canvas.width,
            Math.random() * canvas.height,
            1,
            0,
            Math.PI * 2
        );
        ctx.fill();
    }

    // Random lines
    for (let i = 0; i < 5; i++) {
        ctx.strokeStyle = "rgba(0,0,0,0.3)";
        ctx.beginPath();
        ctx.moveTo(
            Math.random() * canvas.width,
            Math.random() * canvas.height
        );
        ctx.lineTo(
            Math.random() * canvas.width,
            Math.random() * canvas.height
        );
        ctx.stroke();
    }

    // Captcha text
    ctx.font = "bold 26px Segoe UI";
    ctx.textBaseline = "middle";
    ctx.textAlign = "center";

    for (let i = 0; i < text.length; i++) {
        const x = 30 + i * 25;
        const y = canvas.height / 2;
        const angle = (Math.random() - 0.5) * 0.5;

        ctx.save();
        ctx.translate(x, y);
        ctx.rotate(angle);
        ctx.fillStyle = `rgb(${Math.random()*120},${Math.random()*120},${Math.random()*120})`;
        ctx.fillText(text[i], 0, 0);
        ctx.restore();
    }
}

// Refresh captcha visual
canvas.addEventListener("click", drawCaptcha);

// Initial load
window.onload = drawCaptcha;
</script>

</body>
</html>