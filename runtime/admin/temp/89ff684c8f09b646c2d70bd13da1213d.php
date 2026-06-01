<?php /*a:1:{s:62:"D:\phpstudy_pro\WWW\tpadmin\eduadmin\app\admin\view\login.html";i:1777846832;}*/ ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>登录 - EduAdmin 教育管理后台</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1677ff 0%, #0958d9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* 背景装饰 */
        body::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -300px;
            right: -200px;
            animation: float 20s ease-in-out infinite;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -200px;
            left: -100px;
            animation: float 25s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        /* 登录容器 */
        .login-container {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        /* Logo区域 */
        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-logo {
            width: 64px;
            height: 64px;
            background: white;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #1677ff;
            margin-bottom: 16px;
            box-shadow: 0 8px 32px rgba(22, 119, 255, 0.3);
        }
        .brand-name {
            font-size: 28px;
            font-weight: 700;
            color: white;
            letter-spacing: -0.5px;
        }
        .brand-desc {
            font-size: 14px;
            color: rgba(255,255,255,0.7);
            margin-top: 4px;
        }

        /* 登录卡片 */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        .login-subtitle {
            font-size: 14px;
            color: #6b7280;
        }

        /* 表单样式 */
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 18px;
            transition: color 0.2s;
            z-index: 1;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            height: 48px;
            padding: 0 16px 0 48px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            background: white;
            color: #1f2937;
            transition: all 0.2s;
        }
        .form-input:focus {
            outline: none;
            border-color: #1677ff;
            box-shadow: 0 0 0 4px rgba(22, 119, 255, 0.1);
        }
        .input-wrapper:focus-within .input-icon {
            color: #1677ff;
        }
        .form-input::placeholder {
            color: #9ca3af;
        }

        /* 验证码区域 */
        .captcha-wrapper {
            display: flex;
            gap: 12px;
        }
        .captcha-wrapper .input-wrapper {
            flex: 1;
        }
        .captcha-img {
            width: 150px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid #e5e7eb;
            background: #f9fafb;
            overflow: hidden;
        }
        .captcha-img:hover {
            border-color: #1677ff;
            transform: scale(1.02);
        }
        .captcha-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .captcha-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #999;
            background: #f5f5f5;
        }

        /* 选项区域 */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #4b5563;
        }
        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            border: 2px solid #d1d5db;
            appearance: none;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .remember-me input[type="checkbox"]:checked {
            background: #1677ff;
            border-color: #1677ff;
        }
        .remember-me input[type="checkbox"]:checked::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 5px;
            width: 5px;
            height: 9px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        .forgot-link {
            font-size: 14px;
            color: #1677ff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .forgot-link:hover {
            color: #0958d9;
        }

        /* 登录按钮 */
        .btn-login {
            width: 100%;
            height: 52px;
            background: #1677ff;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 16px rgba(22, 119, 255, 0.4);
        }
        .btn-login:hover {
            background: #4096ff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(22, 119, 255, 0.5);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        .btn-login .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* 底部信息 */
        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }

        /* Toast 提示 */
        .toast-container {
            position: absolute;
            top: -60px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            pointer-events: none;
            width: max-content;
            max-width: 90%;
        }
        .toast-container .toast {
            pointer-events: auto;
        }
        .toast {
            background: white;
            border-radius: 12px;
            padding: 12px 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }
        .toast.success {
            border-left-color: #10b981;
            background: #f0fdf4;
        }
        .toast.error {
            border-left-color: #ef4444;
            background: #fef2f2;
        }
        .toast-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .toast.success .toast-icon {
            background: #d1fae5;
            color: #10b981;
        }
        .toast.error .toast-icon {
            background: #fee2e2;
            color: #ef4444;
        }
        .toast-content {
            flex: 1;
        }
        .toast-title {
            font-weight: 600;
            font-size: 14px;
            color: #1f2937;
        }
        .toast-message {
            font-size: 13px;
            color: #6b7280;
            margin-top: 2px;
        }
        .toast-close {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }
        .toast-close:hover {
            color: #4b5563;
        }

        /* 响应式 */
        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }
            .brand-name {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- 品牌区域 -->
        <div class="login-brand">
            <div class="brand-logo">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="brand-name">EduAdmin</div>
            <div class="brand-desc" data-i18n="login.brand_desc">教育管理后台</div>
        </div>

        <!-- 登录卡片 -->
        <div class="login-card">
            <!-- Toast 容器 -->
            <div class="toast-container" id="toastContainer"></div>

            <div class="login-header">
                <div class="login-title" data-i18n="login.welcome_back">欢迎回来</div>
                <div class="login-subtitle" data-i18n="login.please_login">请登录您的账户</div>
            </div>

            <form id="loginForm">
                <!-- 用户名 -->
                <div class="form-group">
                    <label class="form-label" data-i18n="login.username">用户名</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" class="form-input" id="username" name="username" data-i18n-placeholder="login.username_placeholder" placeholder="请输入用户名" autocomplete="username" autofocus>
                    </div>
                </div>

                <!-- 密码 -->
                <div class="form-group">
                    <label class="form-label" data-i18n="login.password">密码</label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" class="form-input" id="password" name="password" data-i18n-placeholder="login.password_placeholder" placeholder="请输入密码" autocomplete="current-password">
                    </div>
                </div>

                <!-- 验证码 -->
                <div class="form-group">
                    <label class="form-label" data-i18n="login.captcha">验证码</label>
                    <div class="captcha-wrapper">
                        <div class="input-wrapper">
                            <i class="bi bi-shield-check input-icon"></i>
                            <input type="text" class="form-input" id="captcha" name="captcha" data-i18n-placeholder="login.captcha_placeholder" placeholder="输入验证码" maxlength="4" autocomplete="off">
                        </div>
                        <div class="captcha-img" onclick="refreshCaptcha()" data-i18n-title="login.click_to_refresh" title="点击刷新验证码">
                            <img id="captchaImg" src="" alt="验证码" onerror="this.style.display='none';document.getElementById('captchaPlaceholder').style.display='flex';document.getElementById('captchaPlaceholder').textContent='点击刷新';">
                            <div class="captcha-placeholder" id="captchaPlaceholder" style="display: flex;">点击刷新</div>
                        </div>
                    </div>
                </div>

                <!-- 选项 -->
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <span data-i18n="login.remember_me">记住我</span>
                    </label>
                    <a href="#" class="forgot-link" data-i18n="login.forgot_password">忘记密码?</a>
                </div>

                <!-- 登录按钮 -->
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span data-i18n="login.login_btn">登 录</span>
                </button>
            </form>
        </div>

        <!-- 底部信息 -->
        <div class="login-footer">
            &copy; <?php echo date('Y'); ?> EduAdmin · All rights reserved.
        </div>
    </div>

    <script>
        'use strict';

        function getCsrfToken() {
            var name = 'csrf_token=';
            var cookies = document.cookie.split(';');
            for (var i = 0; i < cookies.length; i++) {
                var c = cookies[i].trim();
                if (c.indexOf(name) === 0) return c.substring(name.length);
            }
            return '';
        }

        // 验证码刷新
        function refreshCaptcha() {
            var captchaImg = document.getElementById('captchaImg');
            var placeholder = document.getElementById('captchaPlaceholder');

            placeholder.textContent = '加载中...';
            placeholder.style.display = 'flex';
            captchaImg.style.display = 'none';

            captchaImg.src = '/admin/captcha?' + Date.now();
        }

        // 验证码图片加载成功
        document.getElementById('captchaImg').onload = function() {
            this.style.display = 'block';
            document.getElementById('captchaPlaceholder').style.display = 'none';
        };

        // 显示 Toast 提示
        function showToast(message, type) {
            type = type || 'error';
            var container = document.getElementById('toastContainer');
            if (!container) {
                alert(message);
                return;
            }

            // 先清空之前的toast避免堆叠
            container.innerHTML = '';

            var toast = document.createElement('div');
            toast.className = 'toast ' + type;

            var icon = type === 'success' ? '\u2713' : '\u2715';
            var title = type === 'success' ? '成功' : '错误';

            toast.innerHTML =
                '<div class="toast-icon">' + icon + '</div>' +
                '<div class="toast-content">' +
                    '<div class="toast-title">' + title + '</div>' +
                    '<div class="toast-message">' + message + '</div>' +
                '</div>' +
                '<button class="toast-close" onclick="this.parentElement.remove()">&times;</button>';

            container.appendChild(toast);

            // 强制重绘后添加show类触发动画
            requestAnimationFrame(function() {
                toast.classList.add('show');
            });

            // 3秒后自动移除
            setTimeout(function() {
                toast.classList.remove('show');
                setTimeout(function() { toast.remove(); }, 300);
            }, 3000);
        }

        // 登录表单提交
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            var btn = document.getElementById('loginBtn');
            var originalContent = btn.innerHTML;

            // 表单验证
            var username = document.getElementById('username').value.trim();
            var password = document.getElementById('password').value.trim();
            var captcha = document.getElementById('captcha').value.trim();

            if (!username || !password) {
                showToast('请输入用户名和密码');
                return;
            }
            if (!captcha) {
                showToast('请输入验证码');
                document.getElementById('captcha').focus();
                return;
            }

            btn.innerHTML = '<div class="spinner"></div><span>登录中...</span>';
            btn.disabled = true;

            try {
                var csrf = getCsrfToken();
                var headers = { 'Content-Type': 'application/json' };
                if (csrf) headers['X-CSRF-TOKEN'] = csrf;

                var response = await fetch('/admin/login', {
                    method: 'POST',
                    headers: headers,
                    credentials: 'same-origin',
                    body: JSON.stringify({ username: username, password: password, captcha: captcha })
                });

                var result = await response.json();

                if (result.code === 200) {
                    showToast('登录成功，正在跳转...', 'success');

                    setTimeout(function() {
                        window.location.href = '/admin/index';
                    }, 800);
                } else {
                    showToast(result.msg || '登录失败');
                    refreshCaptcha();
                    document.getElementById('captcha').value = '';
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                }
            } catch (error) {
                showToast('网络错误，请稍后重试');
                btn.innerHTML = originalContent;
                btn.disabled = false;
            }
        });

        // 页面加载完成后刷新验证码
        document.addEventListener('DOMContentLoaded', function() {
            refreshCaptcha();
        });

        // Enter 键提交
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') document.getElementById('loginBtn').click();
        });
    </script>
</body>
</html>
