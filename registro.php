<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SportRent Pro - Registro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #00d4ff 0%, #6d28d9 100%); display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-container { background: white; padding: 40px; border-radius: 20px; width: 380px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.15); position: relative; overflow: hidden; z-index: 1; }
        .login-container::before { content: ''; position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: #e0f7fa; border-radius: 50%; z-index: -1; opacity: 0.5; }
        .login-container::after { content: ''; position: absolute; bottom: -50px; left: -50px; width: 150px; height: 150px; background: #ede7f6; border-radius: 50%; z-index: -1; opacity: 0.5; }
        .logo { width: 60px; height: 60px; background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%); border-radius: 15px; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; }
        .logo svg { width: 35px; height: 35px; fill: white; }
        h2 { margin: 0; color: #1a1c2e; font-size: 24px; font-weight: 700; }
        .subtitle { color: #64748b; font-size: 14px; margin-top: 5px; margin-bottom: 25px; }
        .input-group { text-align: left; margin-bottom: 15px; }
        .input-group label { display: block; font-size: 13px; font-weight: 600; color: #1e293b; margin-bottom: 5px; }
        .input-group input { width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 14px; box-sizing: border-box; transition: all 0.3s; }
        .input-group input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .btn-login { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 12px; width: 100%; border-radius: 10px; font-size: 15px; font-weight: 600; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; font-family: 'Inter', sans-serif; margin-top: 10px; }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3); }
        .forgot-pass { display: block; margin-top: 20px; color: #64748b; text-decoration: none; font-size: 13px; font-weight: 500; }
        .forgot-pass:hover { color: #3b82f6; }
        .error-msg { background: #fee2e2; color: #ef4444; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; display: <?php echo isset($_GET['error']) ? 'block' : 'none'; ?>; }
        .success-msg { background: #d1fae5; color: #10b981; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 15px; display: <?php echo isset($_GET['success']) ? 'block' : 'none'; ?>; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <svg viewBox="0 0 24 24">
                <path d="M6,4A2,2 0 0,0 4,6V8H2V16H4V18A2,2 0 0,0 6,20H8A2,2 0 0,0 10,18V16H14V18A2,2 0 0,0 16,20H18A2,2 0 0,0 20,18V16H22V8H20V6A2,2 0 0,0 18,4H16A2,2 0 0,0 14,6V8H10V6A2,2 0 0,0 8,4H6M6,6H8V18H6V6M16,6H18V18H16V6Z"/>
            </svg>
        </div>
        <h2>Crear Cuenta</h2>
        <p class="subtitle">Únete a SportRent Pro</p>
        
        <div class="error-msg">El correo ya está registrado o hubo un error.</div>
        <div class="success-msg">Cuenta creada exitosamente. ¡Inicia sesión!</div>

        <form action="registro_proceso.php" method="POST">
            <div class="input-group">
                <label>Nombre Completo</label>
                <input type="text" name="nombre" placeholder="Ej: Juan Pérez" required>
            </div>
            <div class="input-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" placeholder="correo@ejemplo.com" required>
            </div>
            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>
            </div>
            <button type="submit" class="btn-login">Registrarse</button>
        </form>
        
        <a href="index.php" class="forgot-pass">¿Ya tienes cuenta? Iniciar Sesión</a>
    </div>
</body>
</html>
