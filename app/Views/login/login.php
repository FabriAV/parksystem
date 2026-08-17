<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= isset($title) ? $title : 'Login - Sistema de Parqueo' ?></title>
    
    <!-- Material Design Icons -->
    <link href="https://cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            overflow: hidden;
        }
        
        .login-container {
            width: 100%;
            max-width: 440px;
        }
        
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: clamp(22px, 3.5vh, 34px) 40px;
            margin-bottom: 8px;
            position: relative;
            overflow: hidden;
        }
        
        .login-card .bg-icon {
            position: absolute;
            opacity: 0.03;
            font-size: 200px;
            right: -40px;
            bottom: -40px;
            transform: rotate(-10deg);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: clamp(16px, 2.5vh, 24px);
        }
        
        .logo {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
        }
        
        .logo i {
            font-size: 40px;
            color: white;
        }
        
        .login-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: #1a202c;
            margin-bottom: 6px;
        }
        
        .login-header h1 span {
            color: #667eea;
        }
        
        .login-header p {
            font-size: 15px;
            color: #718096;
        }
        
        .form-group {
            margin-bottom: 14px;
        }
        
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }
        
        .form-group label i {
            margin-right: 8px;
            color: #667eea;
        }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: #f7fafc;
            transition: all 0.3s;
            outline: none;
        }
        
        .form-control:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        }
        
        .form-control.is-invalid {
            border-color: #fc8181;
            background: #fff5f5;
        }
        
        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(252, 129, 129, 0.15);
        }
        
        .form-control::placeholder {
            color: #a0aec0;
        }
        
        .btn-login {
            width: 100%;
            padding: 16px 24px;
            font-size: 16px;
            font-weight: 700;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 16px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.5);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-login i {
            margin-right: 10px;
        }
        
        .alert {
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 14px;
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-danger {
            background: #fff5f5;
            border: 2px solid #feb2b2;
            color: #c53030;
        }
        
        .alert-success {
            background: #f0fff4;
            border: 2px solid #9ae6b4;
            color: #22543d;
        }
        
        .alert i {
            margin-right: 12px;
            font-size: 20px;
            flex-shrink: 0;
        }
        
        .alert-content {
            flex: 1;
        }
        
        .alert ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .alert ul li {
            margin: 4px 0;
        }
        
        .copyright {
            text-align: center;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
            padding: 6px;
        }
        
        .copyright i {
            margin-right: 6px;
        }
        
        /* Loader */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 0.8s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }
            
            .login-header h1 {
                font-size: 22px;
            }
            
            .logo {
                width: 70px;
                height: 70px;
            }
            
            .logo i {
                font-size: 36px;
            }
            
            .form-control {
                padding: 12px 14px;
                font-size: 14px;
            }
            
            .btn-login {
                padding: 14px 20px;
                font-size: 15px;
            }
        }

        .turnstile-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 14px;
        }

        @media (max-height: 700px) {
            .login-card {
                padding-top: 16px;
                padding-bottom: 16px;
            }

            .logo {
                width: 58px;
                height: 58px;
                margin-bottom: 8px;
            }

            .logo i {
                font-size: 32px;
            }

            .login-header {
                margin-bottom: 12px;
            }

            .login-header h1 {
                font-size: 23px;
            }

            .form-group {
                margin-bottom: 10px;
            }

            .form-control {
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .btn-login {
                padding-top: 12px;
                padding-bottom: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <i class="mdi mdi-parking bg-icon"></i>
            
            <div class="login-header">
                <div class="logo">
                    <i class="mdi mdi-parking"></i>
                </div>
                <h1>Park<span>System</span></h1>
                <p>Gestión inteligente de parqueos</p>
            </div>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <i class="mdi mdi-alert-circle"></i>
                    <div class="alert-content">
                        <?php if (is_array(session()->getFlashdata('errors'))): ?>
                            <ul>
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <?= session()->getFlashdata('errors') ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="mdi mdi-alert-circle"></i>
                    <div class="alert-content">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="mdi mdi-check-circle"></i>
                    <div class="alert-content">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('login') ?>" method="post" id="loginForm">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label for="username"><i class="mdi mdi-account"></i> Usuario</label>
                    <input 
                        type="text" 
                        name="username" 
                        id="username" 
                        class="form-control <?= session()->getFlashdata('errors') && isset(session()->getFlashdata('errors')['username']) ? 'is-invalid' : '' ?>" 
                        placeholder="Ingresa tu usuario" 
                        value="<?= old('username') ?>"
                        required 
                        autofocus
                    >
                </div>
                
                <div class="form-group">
                    <label for="password"><i class="mdi mdi-lock"></i> Contraseña</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="form-control <?= session()->getFlashdata('errors') && isset(session()->getFlashdata('errors')['contraseña']) ? 'is-invalid' : '' ?>" 
                        placeholder="Ingresa tu contraseña" 
                        required
                    >
                </div>

                <div class="turnstile-wrapper">
                    <div class="cf-turnstile" data-sitekey="<?= esc(env('turnstile.siteKey')) ?>"></div>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <i class="mdi mdi-login" id="btnIcon"></i>
                    <span id="btnText">Acceder al Sistema</span>
                    <div class="spinner" id="btnSpinner"></div>
                </button>

            </form>
        </div>

        <div class="copyright">
            <i class="mdi mdi-parking"></i> <?= date('Y') ?> ParkSystem. Todos los derechos reservados.
        </div>
    </div>

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('btnLogin');
            const icon = document.getElementById('btnIcon');
            const text = document.getElementById('btnText');
            const spinner = document.getElementById('btnSpinner');
            
            btn.disabled = true;
            icon.style.display = 'none';
            text.style.display = 'none';
            spinner.style.display = 'block';
        });
    </script>
</body>
</html>
