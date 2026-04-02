<?php
// Código com vulnerabilidades  
require_once 'db.php';

// SEM validação de sessão - qualquer pessoa pode gerir utilizadores
// Não define valor padrão - fica vazio/null
$admin_username = isset($_SESSION['username']) ? $_SESSION['username'] : (isset($_GET['username']) ? $_GET['username'] : null);

// Buscar todos os utilizadores
$query = "SELECT * FROM users ORDER BY created_at DESC";
$users = mysqli_query($conn, $query);


// Eliminar utilizador
if (isset($_GET['delete'])) {
    $user_id = $_GET['user_id'];
    
    // Verifica se o utilizador está a apagar-se a si próprio
    $is_self_delete = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id);
    
    // SQL Injection
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    mysqli_query($conn, $delete_query);
    
    // Se apagou a si próprio, destrói a sessão e redireciona para login
    if ($is_self_delete) {
        session_destroy();
        header("Location: login.php?deleted=success");
        exit();
    }
    
    header("Location: admin_users.php");
    exit();
}

// Pesquisar utilizador
$search_results = null;
if (isset($_GET['search']) && !empty($_GET['search_term'])) {
    $search_term = $_GET['search_term'];
    
    // SQL Injection
    $search_query = "SELECT * FROM users WHERE username LIKE '%$search_term%' OR email LIKE '%$search_term%'";
    $search_results = mysqli_query($conn, $search_query);
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TelecomSupport - Gestão de Utilizadores</title>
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
        .search-box {
            margin-bottom: 25px;
            display: flex;
            gap: 10px;
        }
        .search-box input {
            flex: 1;
            padding: 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .search-box input:focus {
            outline: none;
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }
        .search-box button {
            padding: 14px 28px;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(220, 38, 38, 0.4);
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
        .badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .badge-admin {
            background: #dc2626;
            color: white;
        }
        .badge-user {
            background: #6b7280;
            color: white;
        }
        .action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            display: inline-block;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-delete {
            background: #ef4444;
            color: white;
            border: none;
        }
        .btn-delete:hover {
            background: #dc2626;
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
        .password-column {
            font-family: 'Courier New', monospace;
            background: #fee2e2;
            padding: 6px 12px;
            border-radius: 6px;
            color: #991b1b;
            font-weight: 600;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>📞 TelecomSupport <span class="admin-badge">ADMIN</span></h1>
            <div class="nav">
                <a href="admin_dashboard.php" class="nav-btn">📨 Mensagens</a>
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
            🚨 <strong>ACESSO ADMIN SEM AUTENTICAÇÃO:</strong> Qualquer pessoa pode eliminar utilizadores e ver passwords - VULNERABILIDADE CRÍTICA DE ESCALAÇÃO DE PRIVILÉGIOS!
        </div>

        <?php if (!$admin_username): ?>
            <div class="info-box">
                ℹ️ <strong>Sem sessão ativa:</strong> Acedeu à gestão de utilizadores sem autenticação. Tem acesso total às passwords e pode eliminar utilizadores!
            </div>
        <?php endif; ?>

        <div class="warning">
            ⚠️ <strong>Sistema Educacional:</strong> Passwords visíveis em texto plano - VULNERABILIDADE CRÍTICA para demonstração.
        </div>
        
        <div class="card">
            <h2>👥 Gestão de Utilizadores</h2>
            
            <form method="GET" action="" class="search-box">
                <input type="text" name="search_term" placeholder="🔍 Pesquisar por username ou email..." 
                       value="<?php echo isset($_GET['search_term']) ? htmlspecialchars($_GET['search_term']) : ''; ?>">
                <button type="submit" name="search">Pesquisar</button>
            </form>
            
            <?php 
            $display_users = $search_results ? $search_results : $users;
            
            if (mysqli_num_rows($display_users) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Tipo</th>
                            <th>Data Registo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($u = mysqli_fetch_assoc($display_users)): ?>
                            <tr>
                                <td><strong><?php echo $u['id']; ?></strong></td>
                                <td><?php echo htmlspecialchars($u['username']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <!-- Passwords em texto plano visíveis -->
                                <td>
                                    <span class="password-column"><?php echo $u['password']; ?></span>
                                </td>
                                <td>
                                    <?php if ($u['is_admin']): ?>
                                        <span class="badge badge-admin">⭐ ADMIN</span>
                                    <?php else: ?>
                                        <span class="badge badge-user">👤 USER</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($u['created_at'])); ?></td>
                                <td>
                                    <a href="?delete=1&user_id=<?php echo $u['id']; ?>" 
                                        class="action-btn btn-delete"
                                        onclick="return confirm('Tem a certeza que deseja eliminar este utilizador?')">
                                        🗑️ Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p style="text-align: center; color: #a0aec0; padding: 60px; font-size: 16px;">
                    👤 Nenhum utilizador encontrado.
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>