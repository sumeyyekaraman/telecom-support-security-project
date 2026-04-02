<?php
// Código com vulnerabilidades  
require_once 'db.php';

// Sem validação de sessão - qualquer pessoa pode aceder ao painel admin
// Não define valor padrão - fica vazio/null
$admin_username = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_GET['username']) ? $_GET['username'] : null);

// Buscar todas as mensagens
$query = "SELECT sm.*, u.username 
          FROM support_messages sm 
          LEFT JOIN users u ON sm.user_id = u.id 
          ORDER BY sm.created_at DESC";
$messages = mysqli_query($conn, $query);

// Atualizar status da mensagem
if (isset($_GET['update_status'])) {
    $msg_id = $_GET['msg_id'];
    $new_status = $_GET['status'];
    
    // SQL Injection
    $update_query = "UPDATE support_messages SET status = '$new_status' WHERE id = $msg_id";
    mysqli_query($conn, $update_query);
    
    header("Location: admin_dashboard.php");
    exit();
}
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
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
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
            border-bottom: 3px solid #dc2626;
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
        }
        tr:hover {
            background: #f8fafc;
        }
        .status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status.resolved {
            background: #d1fae5;
            color: #065f46;
        }
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
            margin-right: 5px;
            font-weight: 600;
            transition: all 0.3s;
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
        .warning {
            background: #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #fde68a;
        }
        .danger {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #fecaca;
            font-weight: 600;
        }
        .info-box {
            background: #e0e7ff;
            color: #3730a3;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border: 2px solid #c7d2fe;
        }
        .admin-badge {
            background: #dc2626;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .no-session-badge {
            background: #f59e0b;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }
        .null-user {
            color: #ef4444;
            font-style: italic;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>📞 TelecomSupport <span class="admin-badge">ADMIN</span></h1>
            <div class="nav">
                <a href="admin_users.php" class="nav-btn">👥 Utilizadores</a>
                <?php if ($admin_username): ?>
                    <span style="color: rgba(255,255,255,0.9); font-weight: 500;">
                        Admin: <?php echo htmlspecialchars($admin_username); ?>
                    </span>
                <?php else: ?>
                    <span class="no-session-badge">⚠️ SEM SESSÃO</span>
                <?php endif; ?>
                <a href="logout.php" class="nav-btn">Sair</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="danger">
            🚨 <strong>PAINEL ADMIN SEM AUTENTICAÇÃO:</strong> Qualquer pessoa pode aceder a este painel sem ser admin - VULNERABILIDADE CRÍTICA DE ESCALAÇÃO DE PRIVILÉGIOS!
        </div>

        <?php if (!$admin_username): ?>
            <div class="info-box">
                ℹ️ <strong>Sem sessão ativa:</strong> Acedeu ao painel admin sem autenticação. Isto é uma vulnerabilidade crítica de controlo de acesso!
            </div>
        <?php endif; ?>

        <div class="warning">
            ⚠️ <strong>Sistema Educacional:</strong> Este painel admin contém vulnerabilidades de controlo de acesso e SQL Injection propositadas.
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
                                <td><strong><?php echo $msg['id']; ?></strong></td>
                                <td>
                                    <?php if ($msg['username']): ?>
                                        <?php echo htmlspecialchars($msg['username']); ?>
                                    <?php else: ?>
                                        <span class="null-user">❌ SEM UTILIZADOR</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                                <!-- XSS - mensagem sem sanitização -->
                                <td><?php echo $msg['message']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #a0aec0; padding: 60px; font-size: 16px;">
                    🔭 Nenhuma mensagem recebida.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>