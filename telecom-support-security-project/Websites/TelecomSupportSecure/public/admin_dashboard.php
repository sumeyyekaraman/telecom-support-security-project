<?php
// Vulnerabilidades corrigidas
require_once 'db.php';

// CORREÇÃO SESSÃO: Validação completa com verificação de privilégios
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin'])) {
    header('Location: login.php');
    exit();
}

// CORREÇÃO: Verificar se é ADMIN
if ($_SESSION['is_admin'] != 1) {
    header('Location: user_dashboard.php');
    exit();
}

// Buscar todas as mensagens com prepared statement
$stmt = mysqli_prepare($conn, 
    "SELECT sm.*, u.username 
     FROM support_messages sm 
     JOIN users u ON sm.user_id = u.id 
     ORDER BY sm.created_at DESC");
mysqli_stmt_execute($stmt);
$messages = mysqli_stmt_get_result($stmt);


?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelecomSupport - Painel Admin</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        .header {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 26px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .nav-btn {
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: 2px solid rgba(255,255,255,0.3);
            font-weight: 600;
            transition: all 0.3s;
        }
        .nav-btn:hover {
            background: rgba(255,255,255,0.35);
            transform: translateY(-2px);
        }
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        .card h2 {
            color: #2d3748;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid #059669;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2d3748;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        tr:hover {
            background: #f8fafc;
        }
        .action-form {
            display: inline-block;
        }
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            display: inline-block;
            margin-right: 5px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-resolve {
            background: #10b981;
            color: white;
        }
        .btn-resolve:hover {
            background: #059669;
            transform: translateY(-2px);
        }
        .btn-pending {
            background: #f59e0b;
            color: white;
        }
        .btn-pending:hover {
            background: #d97706;
            transform: translateY(-2px);
        }
        .secure-badge {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #a7f3d0;
            font-weight: 600;
        }
        .admin-badge {
            background: #059669;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>🔒 TelecomSupport <span class="admin-badge">ADMIN</span></h1>
            <div class="nav">
                <a href="admin_users.php" class="nav-btn">👥 Utilizadores</a>
                <span style="color: rgba(255,255,255,0.9); font-weight: 500;">
                    Admin: <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="nav-btn">Sair</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="secure-badge">
            ✅ <strong>Painel Seguro:</strong> Acesso restrito a administradores, proteção contra SQL Injection e XSS.
        </div>
        
        <div class="card">
            <h2>📨 Mensagens de Suporte Recebidas</h2>
            
            <?php if (mysqli_num_rows($messages) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Utilizador</th>
                            <th>Assunto</th>
                            <th>Mensagem</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($msg = mysqli_fetch_assoc($messages)): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($msg['id']); ?></strong></td>
                                <td><?php echo htmlspecialchars($msg['username']); ?></td>
                                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <!-- CORREÇÃO XSS: htmlspecialchars para sanitizar -->
                                <td style="max-width: 300px; word-wrap: break-word;">
                                    <?php echo htmlspecialchars($msg['message']); ?>
                                </td>
                                <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($msg['created_at']))); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #a0aec0; padding: 60px; font-size: 16px;">
                    📭 Nenhuma mensagem recebida.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>