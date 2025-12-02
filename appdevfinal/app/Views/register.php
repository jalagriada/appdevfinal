<!DOCTYPE html>
<html>
<head>
    <title>GhostLAN Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta charset="UTF-8">
    <link rel="icon" href="<?= base_url('ghost.png') ?>" type="image/png" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap');
        * { box-sizing: border-box; margin:0; padding:0 }
        body { font-family: 'JetBrains Mono', monospace; background:#fff; color:#000; min-height:100vh; display:flex;align-items:center;justify-content:center }
        .auth-box { width:92vw; max-width:420px; border:1px solid #000; padding:22px; background:#f5f5f5; position:relative }
        .auth-title { font-size:18px; text-align:center; margin-bottom:8px }
        .terminal-welcome { color:#666; font-size:12px; text-align:center; margin-bottom:14px }
        .form-group { margin-bottom:12px }
        .form-label { display:block; font-size:12px; color:#666; margin-bottom:6px }
        .form-label::before { content: "> "; color:#666 }
        .form-input { width:100%; padding:10px; border:1px solid #ccc; background:#fff; font-family:'JetBrains Mono',monospace; font-size:13px }
        .form-button { width:100%; padding:12px; border:1px solid #000; background:transparent; cursor:pointer; font-family:'JetBrains Mono',monospace }
        .form-button:hover { background:#000; color:#fff }
        .php-error-message { color:#cc0000; font-size:13px; margin-bottom:10px; padding:8px; border:1px solid #cc0000; background:rgba(204,0,0,0.05); display: <?= empty(session()->getFlashdata('error')) ? 'none' : 'block' ?>; }
        .php-success-message { color:#2d7a35; font-size:13px; margin-bottom:10px; padding:8px; border:1px solid #2d7a35; background:rgba(45,122,53,0.05); display: <?= empty(session()->getFlashdata('success')) ? 'none' : 'block' ?>; }
        .auth-footer { margin-top:14px; text-align:center; font-size:13px; color:#666 }
        .loading-overlay { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,0.8); visibility:hidden; opacity:0; transition:all .2s }
        .loading-overlay.active { visibility:visible; opacity:1 }
        .loading-spinner { width:36px; height:36px; border:3px solid #f3f3f3; border-top:3px solid #000; border-radius:50%; animation:spin 1s linear infinite }
        @keyframes spin { to { transform:rotate(360deg) } }
    </style>
</head>
<body>
    <div class="auth-box">
        <h2 class="auth-title">Create an account</h2>
        <div class="terminal-welcome">Register a new user to access the chat</div>

        <div class="php-error-message" id="phpErrorMessage"><?= esc(session()->getFlashdata('error')) ?></div>
        <div class="php-success-message" id="phpSuccessMessage"><?= esc(session()->getFlashdata('success')) ?></div>

        <form id="registerFormElement" method="POST" action="<?= base_url('admin/processRegister') ?>">
            <div class="form-group">
                <label class="form-label">username</label>
                <input type="text" class="form-input" id="regUsername" name="username" placeholder="choose a username" required value="<?= esc(old('username')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label">password</label>
                <input type="password" class="form-input" id="regPassword" name="password" placeholder="password" required>
            </div>
            <div class="form-group">
                <label class="form-label">confirm password</label>
                <input type="password" class="form-input" id="regPasswordConfirm" name="password_confirm" placeholder="confirm password" required>
            </div>

            <button type="submit" class="form-button" id="registerButton">Register</button>
        </form>

        <div class="auth-footer">
            <a href="<?= base_url('admin/login') ?>" class="auth-switch">Back to login</a>
        </div>

        <div class="loading-overlay" id="registerLoading">
            <div>
                <div class="loading-spinner"></div>
                <div style="text-align:center;margin-top:8px;color:#666">Creating account...</div>
            </div>
        </div>
    </div>

    <script>
        const registerForm = document.getElementById('registerFormElement');
        const regUsername = document.getElementById('regUsername');
        const registerLoading = document.getElementById('registerLoading');

        registerForm.addEventListener('submit', function(e) {
            registerLoading.classList.add('active');
        });

        window.addEventListener('load', function() {
            setTimeout(() => regUsername.focus(), 300);
        });
    </script>
</body>
</html>
