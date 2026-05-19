<?php
// Exibir phpinfo se solicitado
if (isset($_GET['action']) && $_GET['action'] === 'phpinfo') {
    phpinfo();
    exit;
}

// Configurações de Conexão MySQL (Padrão XAMPP)
$mysqlHost = '127.0.0.1';
$mysqlUser = 'root';
$mysqlPass = '';
$mysqlOnline = false;
$mysqlVersion = 'N/A';
$databases = [];

try {
    // Tenta conectar ao banco com timeout curto para não travar o carregamento
    $db = new PDO("mysql:host=$mysqlHost;charset=utf8", $mysqlUser, $mysqlPass, [
        PDO::ATTR_TIMEOUT => 1,
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $mysqlOnline = true;
    
    // Obter versão do MySQL
    $rawVersion = $db->query('SELECT VERSION()')->fetchColumn();
    if (preg_match('/^([0-9\.]+)/', $rawVersion, $matches)) {
        $mysqlVersion = $matches[1];
    } else {
        $mysqlVersion = $rawVersion;
    }
    
    // Listar bancos de dados criados pelo usuário
    $stmt = $db->query("SHOW DATABASES");
    while ($dbName = $stmt->fetch(PDO::FETCH_COLUMN)) {
        // Ocultar bancos de sistema padrão do MySQL
        if (!in_array($dbName, ['information_schema', 'mysql', 'performance_schema', 'sys'])) {
            $databases[] = $dbName;
        }
    }
} catch (PDOException $e) {
    $mysqlOnline = false;
}

// Diretório a ser escaneado
$scanDir = __DIR__;
$projects = [];
$ignoreList = ['.', '..', '.git', '.vscode', '.idea', '.qodo', 'webalizer', 'xampp', 'img', 'dashboard', 'wampthemes', 'wamplangues'];

if (is_dir($scanDir)) {
    $items = scandir($scanDir);
    foreach ($items as $item) {
        $path = $scanDir . DIRECTORY_SEPARATOR . $item;
        
        // Apenas subdiretórios que não estão na lista de ignorados
        if (is_dir($path) && !in_array($item, $ignoreList)) {
            $techs = [];
            
            // Detectar Git
            if (is_dir($path . DIRECTORY_SEPARATOR . '.git')) {
                $techs[] = 'Git';
            }
            
            // Detectar Composer / PHP
            if (file_exists($path . DIRECTORY_SEPARATOR . 'composer.json')) {
                $techs[] = 'Composer';
            }
            
            // Detectar NodeJS
            if (file_exists($path . DIRECTORY_SEPARATOR . 'package.json')) {
                $techs[] = 'NodeJS';
            }
            
            // Detectar PHP
            $hasPhp = file_exists($path . DIRECTORY_SEPARATOR . 'index.php');
            if (!$hasPhp) {
                // Procurar por qualquer arquivo .php no diretório
                $phpFiles = glob($path . DIRECTORY_SEPARATOR . '*.php');
                if (!empty($phpFiles)) {
                    $hasPhp = true;
                }
            }
            if ($hasPhp) {
                $techs[] = 'PHP';
            }
            
            // Detectar HTML
            $hasHtml = file_exists($path . DIRECTORY_SEPARATOR . 'index.html') || file_exists($path . DIRECTORY_SEPARATOR . 'index.htm');
            if (!$hasHtml && !$hasPhp) {
                $htmlFiles = glob($path . DIRECTORY_SEPARATOR . '*.html');
                if (!empty($htmlFiles)) {
                    $hasHtml = true;
                }
            }
            if ($hasHtml && !in_array('PHP', $techs)) {
                $techs[] = 'HTML';
            }
            
            // Buscar Favicon personalizado
            $faviconUrl = null;
            if (file_exists($path . DIRECTORY_SEPARATOR . 'favicon.ico')) {
                $faviconUrl = $item . '/favicon.ico';
            } elseif (file_exists($path . DIRECTORY_SEPARATOR . 'favicon.png')) {
                $faviconUrl = $item . '/favicon.png';
            }
            
            // Data de última modificação
            $mtime = filemtime($path);
            
            $projects[] = [
                'name' => $item,
                'path' => $item,
                'techs' => $techs,
                'modified' => $mtime,
                'modified_formatted' => date('d/m/Y H:i', $mtime),
                'favicon' => $faviconUrl
            ];
        }
    }
}

// Função para gerar gradiente estético baseado no nome do projeto
function getGradient($name) {
    $char = strtolower(substr($name, 0, 1));
    $gradients = [
        'a' => 'linear-gradient(135deg, #f43f5e, #fb7185)', // Rose
        'b' => 'linear-gradient(135deg, #ec4899, #f472b6)', // Pink
        'c' => 'linear-gradient(135deg, #d946ef, #e879f9)', // Fuchsia
        'd' => 'linear-gradient(135deg, #a855f7, #c084fc)', // Purple
        'e' => 'linear-gradient(135deg, #8b5cf6, #a78bfa)', // Violet
        'f' => 'linear-gradient(135deg, #6366f1, #818cf8)', // Indigo
        'g' => 'linear-gradient(135deg, #3b82f6, #60a5fa)', // Blue
        'h' => 'linear-gradient(135deg, #0ea5e9, #38bdf8)', // Sky
        'i' => 'linear-gradient(135deg, #06b6d4, #22d3ee)', // Cyan
        'j' => 'linear-gradient(135deg, #14b8a6, #2dd4bf)', // Teal
        'k' => 'linear-gradient(135deg, #10b981, #34d399)', // Emerald
        'l' => 'linear-gradient(135deg, #22c55e, #4ade80)', // Green
        'm' => 'linear-gradient(135deg, #84cc16, #a3e635)', // Lime
        'n' => 'linear-gradient(135deg, #eab308, #facc15)', // Yellow
        'o' => 'linear-gradient(135deg, #f97316, #fb923c)', // Orange
        'p' => 'linear-gradient(135deg, #ef4444, #f87171)', // Red
        'q' => 'linear-gradient(135deg, #64748b, #94a3b8)', // Slate
        'r' => 'linear-gradient(135deg, #4f46e5, #818cf8)', // Indigo-light
        's' => 'linear-gradient(135deg, #0284c7, #38bdf8)', // Light blue
        't' => 'linear-gradient(135deg, #4f46e5, #6366f1)', // Indigo medium
        'u' => 'linear-gradient(135deg, #059669, #34d399)', // Emerald-dark
        'v' => 'linear-gradient(135deg, #d97706, #fbbf24)', // Amber
        'w' => 'linear-gradient(135deg, #dc2626, #f87171)', // Red light
        'x' => 'linear-gradient(135deg, #2563eb, #60a5fa)', // Royal Blue
        'y' => 'linear-gradient(135deg, #7c3aed, #a78bfa)', // Violet light
        'z' => 'linear-gradient(135deg, #0891b2, #22d3ee)', // Cyan light
    ];
    
    $code = ord($char);
    if ($code >= 97 && $code <= 122) {
        return $gradients[$char];
    }
    return 'linear-gradient(135deg, #4b5563, #9ca3af)'; // Gray
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Desenvolvedor | Localhost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-color: #0b0f19;
            --card-bg: rgba(22, 28, 45, 0.6);
            --card-border: rgba(255, 255, 255, 0.05);
            --card-border-hover: rgba(99, 102, 241, 0.35);
            --text-main: #f3f4f6;
            --text-muted: #9ca3af;
            --text-dim: #6b7280;
            --primary: #6366f1;
            --primary-glow: rgba(99, 102, 241, 0.15);
            --success: #10b981;
            --success-glow: rgba(16, 185, 129, 0.15);
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-width: 320px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(99, 102, 241, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(16, 185, 129, 0.03) 0%, transparent 40%);
            background-attachment: fixed;
        }

        /* Layout */
        .wrapper {
            display: flex;
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            min-height: 100vh;
        }

        /* Sidebar */
        aside {
            width: var(--sidebar-width);
            background: rgba(15, 23, 42, 0.8);
            border-right: 1px solid var(--card-border);
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            backdrop-filter: blur(20px);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 2.5rem 3rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            overflow-y: auto;
        }

        /* Logo & Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .brand svg {
            width: 32px;
            height: 32px;
            color: var(--primary);
            filter: drop-shadow(0 0 8px var(--primary));
        }

        .brand-title {
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(to right, #fff, #9ca3af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* System Info Widget */
        .widget {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .widget-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .status-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.875rem;
        }

        .status-label {
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-label svg {
            width: 16px;
            height: 16px;
            color: var(--text-dim);
        }

        .status-value {
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.6rem;
            border-radius: 99px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-status.online {
            background: var(--success-glow);
            color: var(--success);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .badge-status.offline {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .pulse-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: currentColor;
            display: inline-block;
        }

        .badge-status.online .pulse-indicator {
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 5px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Database List */
        .db-list-container {
            max-height: 200px;
            overflow-y: auto;
            padding-right: 0.25rem;
        }

        .db-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .db-item {
            font-size: 0.8rem;
            padding: 0.4rem 0.6rem;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .db-item:hover {
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .db-item a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.7rem;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .db-item:hover a {
            opacity: 1;
        }

        .db-item a:hover {
            text-decoration: underline;
        }

        /* Navigation Menu (Tools) */
        .tools-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .tool-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.03);
            transition: all 0.2s;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .tool-link:hover {
            background: rgba(99, 102, 241, 0.08);
            border-color: rgba(99, 102, 241, 0.2);
            color: var(--text-main);
            transform: translateX(3px);
        }

        .tool-link-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .tool-link-left svg {
            width: 18px;
            height: 18px;
            color: var(--text-dim);
            transition: color 0.2s;
        }

        .tool-link:hover .tool-link-left svg {
            color: var(--primary);
        }

        .tool-link svg.arrow {
            width: 14px;
            height: 14px;
            opacity: 0.5;
            transition: transform 0.2s;
        }

        .tool-link:hover svg.arrow {
            opacity: 1;
            transform: translateX(2px);
        }

        /* Header controls */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .search-container {
            position: relative;
            flex: 1;
            max-width: 500px;
        }

        .search-container svg.search-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: var(--text-dim);
            pointer-events: none;
        }

        .search-input {
            width: 100%;
            padding: 0.85rem 1.25rem 0.85rem 2.85rem;
            border-radius: 12px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-main);
            font-size: 0.95rem;
            outline: none;
            transition: all 0.25s;
        }

        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-glow);
            background: rgba(22, 28, 45, 0.8);
        }

        .search-input::placeholder {
            color: var(--text-dim);
        }

        /* Filter Row */
        .controls-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--card-border);
        }

        .filter-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--text-muted);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-btn:hover {
            border-color: rgba(255, 255, 255, 0.15);
            color: var(--text-main);
        }

        .filter-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
            box-shadow: 0 4px 12px var(--primary-glow);
        }

        /* Sorting controls */
        .sort-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .sort-btn {
            background: transparent;
            border: none;
            color: var(--text-dim);
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: color 0.2s;
        }

        .sort-btn:hover, .sort-btn.active {
            color: var(--primary);
        }

        /* Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 1.5rem;
        }

        /* Project Card */
        .project-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.25rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            opacity: 0.8;
            transition: opacity 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
            border-color: var(--card-border-hover);
            box-shadow: 
                0 10px 25px -5px rgba(0, 0, 0, 0.3),
                0 0 15px 0 var(--primary-glow);
            background: rgba(22, 28, 45, 0.8);
        }

        .project-header {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Visual avatar */
        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 12px;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.1);
            padding: 4px;
        }

        .project-details {
            min-width: 0; /* Permite truncamento de texto */
        }

        .project-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-main);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            margin-bottom: 0.25rem;
        }

        .project-date {
            font-size: 0.75rem;
            color: var(--text-dim);
        }

        .project-techs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .tech-badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        /* Tech specific badge colors */
        .tech-badge.git {
            background: rgba(240, 80, 50, 0.1);
            color: #f05032;
            border-color: rgba(240, 80, 50, 0.15);
        }
        .tech-badge.composer {
            background: rgba(136, 150, 168, 0.1);
            color: #b0c0d0;
            border-color: rgba(136, 150, 168, 0.15);
        }
        .tech-badge.nodejs {
            background: rgba(60, 186, 84, 0.1);
            color: #3cba54;
            border-color: rgba(60, 186, 84, 0.15);
        }
        .tech-badge.php {
            background: rgba(119, 123, 179, 0.1);
            color: #8892bf;
            border-color: rgba(119, 123, 179, 0.15);
        }
        .tech-badge.html {
            background: rgba(227, 76, 38, 0.1);
            color: #e34c26;
            border-color: rgba(227, 76, 38, 0.15);
        }

        /* Empty State */
        .empty-state {
            grid-column: 1 / -1;
            padding: 5rem 2rem;
            text-align: center;
            background: var(--card-bg);
            border: 1px dashed var(--card-border);
            border-radius: 20px;
            color: var(--text-muted);
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .empty-state svg {
            width: 48px;
            height: 48px;
            color: var(--text-dim);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.1);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.05);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.1);
        }

        /* Responsividade */
        @media (max-width: 992px) {
            .wrapper {
                flex-direction: column;
            }
            aside {
                width: 100%;
                height: auto;
                position: relative;
                border-right: none;
                border-bottom: 1px solid var(--card-border);
                padding: 2rem;
            }
            main {
                padding: 2rem;
            }
        }
        
        @media (max-width: 640px) {
            header {
                flex-direction: column;
                align-items: stretch;
            }
            .controls-row {
                flex-direction: column;
                align-items: stretch;
            }
            .sort-group {
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar / Controle do Servidor -->
    <aside>
        <div class="brand">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m18 16 4-4-4-4"></path>
                <path d="m6 8-4 4 4 4"></path>
                <path d="m14.5 4-5 16"></path>
            </svg>
            <h1 class="brand-title">Localhost Hub</h1>
        </div>

        <!-- Servidor Status -->
        <div class="widget">
            <h2 class="widget-title">Status do Sistema</h2>
            
            <div class="status-item">
                <span class="status-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="8" x="2" y="2" rx="2" ry="2"></rect><rect width="20" height="8" x="2" y="14" rx="2" ry="2"></rect><line x1="6" x2="6.01" y1="6" y2="6"></line><line x1="6" x2="6.01" y1="18" y2="18"></line></svg>
                    Servidor
                </span>
                <span class="status-value">Apache</span>
            </div>
            
            <div class="status-item">
                <span class="status-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    PHP Versão
                </span>
                <span class="status-value"><?= phpversion(); ?></span>
            </div>

            <div class="status-item">
                <span class="status-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"></path></svg>
                    MySQL Status
                </span>
                <span class="status-value">
                    <?php if ($mysqlOnline): ?>
                        <span class="badge-status online">
                            <span class="pulse-indicator"></span>Online
                        </span>
                    <?php else: ?>
                        <span class="badge-status offline">Offline</span>
                    <?php endif; ?>
                </span>
            </div>

            <?php if ($mysqlOnline): ?>
            <div class="status-item">
                <span class="status-label">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" x2="12" y1="22.08" y2="12"></line></svg>
                    MySQL Versão
                </span>
                <span class="status-value"><?= htmlspecialchars($mysqlVersion); ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Bancos de Dados (se MySQL online) -->
        <?php if ($mysqlOnline && !empty($databases)): ?>
        <div class="widget">
            <h2 class="widget-title">Bancos de Dados (<?= count($databases); ?>)</h2>
            <div class="db-list-container">
                <ul class="db-list">
                    <?php foreach ($databases as $dbName): ?>
                        <li class="db-item">
                            <span><?= htmlspecialchars($dbName); ?></span>
                            <a href="/phpmyadmin/index.php?route=/database/structure&db=<?= urlencode($dbName); ?>" target="_blank" title="Gerenciar no phpMyAdmin">
                                Gerenciar
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <?php endif; ?>

        <!-- Atalhos / Ferramentas -->
        <div class="tools-nav">
            <h2 class="widget-title" style="margin-left: 0.5rem;">Ferramentas</h2>
            
            <a href="/phpmyadmin/" target="_blank" class="tool-link">
                <span class="tool-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"></path></svg>
                    phpMyAdmin
                </span>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>

            <a href="?action=phpinfo" target="_blank" class="tool-link">
                <span class="tool-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" x2="12" y1="16" y2="12"></line><line x1="12" x2="12.01" y1="8" y2="8"></line></svg>
                    PHP Info
                </span>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>

            <a href="/dashboard/" target="_blank" class="tool-link">
                <span class="tool-link-left">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg>
                    Painel XAMPP
                </span>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" x2="19" y1="12" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </aside>

    <!-- Área de Projetos -->
    <main>
        <!-- Topo da página -->
        <header>
            <div class="search-container">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle><line x1="21" x2="16.65" y1="21" y2="16.65"></line>
                </svg>
                <input type="text" id="searchInput" class="search-input" placeholder="Buscar projetos por nome ou tecnologia...">
            </div>
            
            <div style="font-size: 0.9rem; color: var(--text-muted); font-weight: 500;">
                <span id="projectCount"><?= count($projects); ?></span> projetos encontrados
            </div>
        </header>

        <!-- Filtros e Ordenação -->
        <div class="controls-row">
            <div class="filter-group">
                <button class="filter-btn active" data-filter="all">Todos</button>
                <button class="filter-btn" data-filter="php">PHP</button>
                <button class="filter-btn" data-filter="html">HTML</button>
                <button class="filter-btn" data-filter="nodejs">NodeJS</button>
                <button class="filter-btn" data-filter="composer">Composer</button>
                <button class="filter-btn" data-filter="git">Git</button>
            </div>
            
            <div class="sort-group">
                <span>Ordenar por:</span>
                <button id="sortName" class="sort-btn active">
                    Nome A-Z
                </button>
                |
                <button id="sortModified" class="sort-btn">
                    Recentes
                </button>
            </div>
        </div>

        <!-- Grade de Projetos -->
        <section class="projects-grid" id="projectsGrid">
            <?php foreach ($projects as $project): ?>
                <?php 
                $gradient = getGradient($project['name']); 
                $techClasses = array_map('strtolower', $project['techs']);
                $techData = implode(' ', $techClasses);
                ?>
                <a href="/<?= htmlspecialchars($project['path']); ?>/" class="project-card" 
                   data-name="<?= htmlspecialchars(strtolower($project['name'])); ?>"
                   data-modified="<?= $project['modified']; ?>"
                   data-techs="<?= htmlspecialchars($techData); ?>"
                   style="--gradient: <?= $gradient; ?>">
                    
                    <div class="project-header">
                        <div class="avatar">
                            <?php if ($project['favicon']): ?>
                                <img src="/<?= htmlspecialchars($project['favicon']); ?>" alt="" class="avatar-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <span style="display:none;"><?= strtoupper(substr($project['name'], 0, 1)); ?></span>
                            <?php else: ?>
                                <span><?= strtoupper(substr($project['name'], 0, 1)); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="project-details">
                            <h3 class="project-name" title="<?= htmlspecialchars($project['name']); ?>">
                                <?= htmlspecialchars($project['name']); ?>
                            </h3>
                            <span class="project-date">Modificado: <?= $project['modified_formatted']; ?></span>
                        </div>
                    </div>

                    <?php if (!empty($project['techs'])): ?>
                        <div class="project-techs">
                            <?php foreach ($project['techs'] as $tech): ?>
                                <span class="tech-badge <?= strtolower($tech); ?>"><?= htmlspecialchars($tech); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <!-- Estado Vazio -->
            <div class="empty-state" id="emptyState">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle><line x1="21" x2="16.65" y1="21" y2="16.65"></line>
                </svg>
                <p>Nenhum projeto encontrado correspondendo aos termos buscados.</p>
            </div>
        </section>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('searchInput');
        const filterButtons = document.querySelectorAll('.filter-group .filter-btn');
        const sortNameBtn = document.getElementById('sortName');
        const sortModifiedBtn = document.getElementById('sortModified');
        const projectsGrid = document.getElementById('projectsGrid');
        const emptyState = document.getElementById('emptyState');
        const projectCountEl = document.getElementById('projectCount');
        
        let currentFilter = 'all';
        let currentSort = 'name'; // 'name' ou 'modified'
        
        // Pega todos os cards e converte para array para manipulação fácil
        const projectCards = Array.from(document.querySelectorAll('.project-card'));

        // Função de filtro e busca combinada
        function filterAndSearch() {
            const query = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            projectCards.forEach(card => {
                const name = card.getAttribute('data-name');
                const techs = card.getAttribute('data-techs').split(' ');
                
                // Checa busca por texto
                const matchesQuery = name.includes(query) || card.getAttribute('data-techs').includes(query);
                
                // Checa filtro por tag
                const matchesFilter = currentFilter === 'all' || techs.includes(currentFilter);

                if (matchesQuery && matchesFilter) {
                    card.style.display = 'flex';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Atualiza contador de projetos
            projectCountEl.textContent = visibleCount;

            // Gerencia exibição do Estado Vazio
            if (visibleCount === 0) {
                emptyState.style.display = 'flex';
            } else {
                emptyState.style.display = 'none';
            }
        }

        // Função de ordenação
        function sortCards() {
            const sortedCards = [...projectCards];
            
            if (currentSort === 'name') {
                sortedCards.sort((a, b) => {
                    const nameA = a.getAttribute('data-name');
                    const nameB = b.getAttribute('data-name');
                    return nameA.localeCompare(nameB);
                });
            } else if (currentSort === 'modified') {
                sortedCards.sort((a, b) => {
                    const modA = parseInt(a.getAttribute('data-modified'), 10);
                    const modB = parseInt(b.getAttribute('data-modified'), 10);
                    // Decrescente (mais recentes primeiro)
                    return modB - modA;
                });
            }

            // Remove todos os cards temporariamente e adiciona na ordem correta
            // Mantém o estado vazio no final da lista
            sortedCards.forEach(card => {
                projectsGrid.appendChild(card);
            });
            projectsGrid.appendChild(emptyState);
        }

        // Event Listeners para Busca
        searchInput.addEventListener('input', filterAndSearch);

        // Event Listeners para Filtros
        filterButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                currentFilter = btn.getAttribute('data-filter');
                filterAndSearch();
            });
        });

        // Event Listeners para Ordenação
        sortNameBtn.addEventListener('click', () => {
            sortModifiedBtn.classList.remove('active');
            sortNameBtn.classList.add('active');
            currentSort = 'name';
            sortCards();
        });

        sortModifiedBtn.addEventListener('click', () => {
            sortNameBtn.classList.remove('active');
            sortModifiedBtn.classList.add('active');
            currentSort = 'modified';
            sortCards();
        });

        // Ordenação inicial
        sortCards();
    });
</script>
</body>
</html>
