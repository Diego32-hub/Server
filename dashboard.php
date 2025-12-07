<?php
require_once 'config.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Obtener información del usuario
$nombre = $_SESSION['user_nombre'];
$email = $_SESSION['user_email'];
$rol = $_SESSION['user_rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inicio Exitoso</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .navbar h1 {
            color: #667eea;
            font-size: 24px;
        }
        .navbar a {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .navbar a:hover {
            background: #764ba2;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .success-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            margin-bottom: 30px;
        }
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: scaleIn 0.5s ease-out;
        }
        .success-icon svg {
            width: 50px;
            height: 50px;
            fill: white;
        }
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        h2 {
            color: #333;
            margin-bottom: 10px;
            font-size: 32px;
        }
        .welcome-text {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
        }
        .user-info {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            text-align: left;
        }
        .info-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #555;
            width: 150px;
        }
        .info-value {
            color: #333;
            flex: 1;
        }
        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .badge-admin {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .badge-user {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            color: #667eea;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .stat-card p {
            color: #333;
            font-size: 28px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>Sistema de Gestión</h1>
        <a href="logout.php">Cerrar Sesión</a>
    </div>
    
    <div class="container">
        <div class="success-card">
            <div class="success-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                </svg>
            </div>
            <h2>¡Inicio de Sesión Exitoso!</h2>
            <p class="welcome-text">Bienvenido de nuevo, <?php echo htmlspecialchars($nombre); ?></p>
            
            <div class="user-info">
                <div class="info-row">
                    <span class="info-label">Nombre:</span>
                    <span class="info-value"><?php echo htmlspecialchars($nombre); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($email); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tipo de Cuenta:</span>
                    <span class="info-value">
                        <span class="badge <?php echo $rol === 'administrador' ? 'badge-admin' : 'badge-user'; ?>">
                            <?php echo ucfirst($rol); ?>
                        </span>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">ID de Sesión:</span>
                    <span class="info-value"><?php echo session_id(); ?></span>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Estado de Sesión</h3>
                <p style="color: #11998e;">Activa ✓</p>
            </div>
            <div class="stat-card">
                <h3>Última Conexión</h3>
                <p style="font-size: 18px;"><?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
            <div class="stat-card">
                <h3>Nivel de Acceso</h3>
                <p style="font-size: 20px;"><?php echo $rol === 'administrador' ? 'Total' : 'Estándar'; ?></p>
            </div>
        </div>
    </div>
</body>
</html>