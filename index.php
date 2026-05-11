<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportRent Pro - Acceso</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #00d4ff 0%, #6d28d9 100%); 
            display: flex;
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
        }
        .login-wrapper {
            position: relative;
        }
        .login-container { 
            background: white; 
            padding: 50px 40px; 
            border-radius: 20px; 
            width: 380px; 
            text-align: center; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.15); 
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .login-container::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: #e0f7fa;
            border-radius: 50%;
            z-index: -1;
        }
        .login-container::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            background: #fce4ec;
            border-radius: 50%;
            z-index: -1;
        }
        .logo-box {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #00e169, #007bff);
            border-radius: 18px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-box svg {
            width: 40px;
            height: 40px;
            fill: white;
        }
        .login-container h2 { 
            color: #008080; 
            margin: 0 0 10px; 
            font-size: 28px;
            font-weight: 700;
        }
        .login-container p.subtitle { 
            color: #666; 
            margin: 0 0 30px; 
            font-size: 14px;
        }
        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            color: #333;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .input-group input { 
            width: 100%; 
            padding: 14px; 
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            background: #f8f9fa; 
            box-sizing: border-box; 
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: border-color 0.3s;
        }
        .input-group input:focus {
            border-color: #007bff;
        }
        .btn-login { 
            width: 100%; 
            background: linear-gradient(to right, #00c6ff, #0072ff); 
            color: white; 
            border: none; 
            padding: 14px; 
            border-radius: 8px; 
            font-weight: 600; 
            font-size: 15px;
            cursor: pointer; 
            margin-top: 10px; 
            font-family: 'Inter', sans-serif;
            transition: opacity 0.3s;
        }
        .btn-login:hover {
            opacity: 0.9;
        }
        .forgot-pass {
            display: block;
            margin-top: 25px;
            color: #007bff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }
        .forgot-pass:hover {
            text-decoration: underline;
        }
        .error-msg {
            color: #dc3545;
            background: #f8d7da;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: none;
        }
        <?php if(isset($_GET['error'])) echo ".error-msg { display: block; }"; ?>
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-container">
            <div class="logo-box">
                <svg viewBox="0 0 24 24">
                    <!-- Simple dumbbell icon SVG -->
                    <path d="M6,4A2,2 0 0,0 4,6V8H2V16H4V18A2,2 0 0,0 6,20H8A2,2 0 0,0 10,18V16H14V18A2,2 0 0,0 16,20H18A2,2 0 0,0 20,18V16H22V8H20V6A2,2 0 0,0 18,4H16A2,2 0 0,0 14,6V8H10V6A2,2 0 0,0 8,4H6M6,6H8V18H6V6M16,6H18V18H16V6Z"/>
                </svg>
            </div>
            <h2>SportRent Pro</h2>
            <p class="subtitle">Sistema de Gestión de Alquiler Deportivo</p>
            
            <div class="error-msg">Credenciales incorrectas. Intente de nuevo.</div>

            <form action="login_proceso.php" method="POST">
                <div class="input-group">
                    <label>Usuario</label>
                    <input type="email" name="email" placeholder="Ingrese su usuario" required>
                </div>
                <div class="input-group">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="Ingrese su contraseña" required>
                </div>
                <button type="submit" class="btn-login">Iniciar Sesión</button>
            </form>
            
            <a href="recuperar.php" class="forgot-pass">¿Olvidaste tu contraseña?</a>
            <div style="margin-top: 15px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
                <p style="font-size: 13px; color: #64748b; margin-bottom: 10px;">¿No tienes cuenta?</p>
                <a href="registro.php" style="display:inline-block; padding: 10px 20px; border: 1px solid #3b82f6; color: #3b82f6; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 13px;">Crear una Cuenta Nueva</a>
            </div>
        </div>
    </div>
</body>
</html>