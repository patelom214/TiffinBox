<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <title>@yield('title','TiffinBox') — Smart Mess System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #f97316;
            --primary-dark: #ea6a0a;
            --bg: #0f172a;
            --bg2: #1e293b;
            --bg3: #273549;
            --border: #334155;
            --text: #f1f5f9;
            --muted: #94a3b8;
            --success: #10b981;
            --danger: #ef4444;
            --shadow-md: 0 4px 16px rgba(0,0,0,.2);
            --shadow-lg: 0 8px 32px rgba(0,0,0,.3);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body.light-mode {
            --primary: #f97316;
            --bg: #f8fafc;
            --bg2: #f1f5f9;
            --bg3: #e2e8f0;
            --border: #cbd5e1;
            --text: #0f172a;
            --muted: #64748b;
            --shadow-md: 0 4px 16px rgba(0,0,0,.08);
            --shadow-lg: 0 8px 32px rgba(0,0,0,.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1a1f4d 50%, #0d1b3d 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            transition: var(--transition);
            position: relative;
            overflow-x: hidden;
            font-weight: 500;
            letter-spacing: -0.3px;
        }

        body.light-mode {
            background: linear-gradient(135deg, #f8fafc 0%, #f0f5ff 50%, #f1f5f9 100%);
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.1) 0%, transparent 70%);
            pointer-events: none;
            animation: floatBg 20s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.08) 0%, transparent 70%);
            pointer-events: none;
            animation: floatBg 25s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes floatBg {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes glow {
            0%, 100% { box-shadow: 0 0 5px rgba(249, 115, 22, 0); }
            50% { box-shadow: 0 0 20px rgba(249, 115, 22, 0.3); }
        }

        .auth-container {
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.6s ease-out;
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 48px;
            animation: fadeInUp 0.6s ease-out 0.1s both;
        }

        .auth-logo .icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), #fb923c);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(249, 115, 22, 0.3);
            animation: glow 2s ease-in-out infinite;
            transition: var(--transition);
        }

        .auth-logo .icon:hover {
            transform: scale(1.08) rotate(5deg);
        }

        .auth-logo h1 {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--primary), #fb923c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .auth-logo p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 6px;
            font-weight: 500;
        }

        .auth-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow-lg);
            animation: fadeInUp 0.6s ease-out 0.2s both;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.03) 0%, transparent 70%);
            pointer-events: none;
        }

        .auth-card > * {
            position: relative;
            z-index: 1;
        }

        .auth-title {
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .auth-sub {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 28px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 10px;
            letter-spacing: -0.2px;
            text-transform: uppercase;
            font-size: 12px;
        }

        .input-wrap {
            position: relative;
            transition: var(--transition);
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 15px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 13px 16px 13px 44px;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            transition: var(--transition);
            font-weight: 500;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.15);
            transform: translateY(-2px);
            background: var(--bg);
        }

        .form-control::placeholder {
            color: var(--muted);
            opacity: 0.7;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--primary), #fb923c);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            font-family: inherit;
            margin-top: 12px;
            box-shadow: 0 4px 16px rgba(249, 115, 22, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.5s, height 0.5s;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(249, 115, 22, 0.4);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        .btn-submit:active::before {
            width: 300px;
            height: 300px;
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: #020202;
            animation: fadeInUp 0.6s ease-out 0.3s both;
            font-weight: 500;
        }

        .auth-footer a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .auth-footer a:hover {
            text-decoration: underline;
            transform: translateX(2px);
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease-out;
            font-weight: 500;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: var(--danger);
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: var(--success);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }

        .divider hr {
            flex: 1;
            border: none;
            border-top: 1px solid var(--border);
        }

        .divider span {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
        }

        small {
            display: block;
            color: var(--danger);
            font-size: 12px;
            margin-top: 6px;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .auth-container {
                max-width: 100%;
            }

            .auth-card {
                padding: 28px 20px;
                border-radius: 20px;
            }

            .auth-logo {
                margin-bottom: 36px;
            }

            .auth-logo .icon {
                width: 64px;
                height: 64px;
                font-size: 32px;
            }

            .auth-logo h1 {
                font-size: 24px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="auth-container">
    <div class="auth-logo">
        <div class="icon" style="background: transparent; box-shadow: none;">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
        </div>
        <h1>TiffinBox</h1>
        <p>Smart Mess & Tiffin Subscription System</p>
    </div>
    @yield('content')
</div>

<script>
    // Auto theme detection
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = savedTheme || (prefersDark ? 'dark' : 'dark');
    if (theme === 'light') document.body.classList.add('light-mode');
</script>
</body>
</html>
