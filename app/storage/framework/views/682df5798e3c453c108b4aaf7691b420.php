<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Administration - SAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #e52621;
            --primary-dark: #c41e1a;
            --primary-light: #ff4d47;
            --accent: #e52621;
            --background: #fafafa;
            --foreground: #1a1a1a;
            --card: #ffffff;
            --border: #e5e5e5;
            --muted: #6b7280;
            --muted-foreground: #9ca3af;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--background);
            color: var(--foreground);
            min-height: 100vh;
            line-height: 1.6;
        }
        
        .admin-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 2rem 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .admin-header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-header h1 {
            font-size: 1.75rem;
            font-weight: 600;
            margin: 0;
        }
        
        .admin-header p {
            opacity: 0.9;
            font-size: 0.95rem;
            margin-top: 0.25rem;
        }
        
        .admin-nav {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .admin-nav-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        .admin-nav ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 0;
        }
        
        .admin-nav li {
            border-right: 1px solid var(--border);
        }
        
        .admin-nav li:last-child {
            border-right: none;
        }
        
        .admin-nav a {
            display: block;
            padding: 1rem 1.5rem;
            color: var(--muted);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .admin-nav a:hover {
            background: var(--background);
            color: var(--primary);
        }
        
        .admin-nav a.active {
            background: var(--background);
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            margin-bottom: -1px;
        }
        
        .admin-content {
            flex: 1;
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            width: 100%;
        }
        
        .welcome-card {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--card);
            border-radius: 0.5rem;
            border: 1px solid var(--border);
            margin-bottom: 2rem;
        }
        
        .welcome-card h2 {
            color: var(--foreground);
            font-size: 1.875rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .welcome-card p {
            color: var(--muted);
            font-size: 1rem;
            line-height: 1.6;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }
        
        .stat-card {
            background: var(--card);
            padding: 2rem;
            border-radius: 0.5rem;
            text-align: center;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        .stat-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(229, 38, 33, 0.15);
        }
        
        .stat-card h3 {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .stat-card p {
            color: var(--muted);
            font-weight: 500;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <header class="admin-header">
            <div class="admin-header-content">
                <div>
                    <h1>🔐 Administration SAR</h1>
                    <p>Panneau de gestion du site</p>
                </div>
            </div>
        </header>
        
        <nav class="admin-nav">
            <div class="admin-nav-content">
                <ul>
                    <li><a href="<?php echo e(route('admin.index')); ?>" class="active">Accueil</a></li>
                    <li><a href="<?php echo e(route('admin.actualites')); ?>">Actualités</a></li>
                    <li><a href="#" onclick="alert('À venir'); return false;">Médias</a></li>
                    <li><a href="#" onclick="alert('À venir'); return false;">Paramètres</a></li>
                </ul>
            </div>
        </nav>
        
        <main class="admin-content">
            <div class="welcome-card">
                <h2>Bienvenue dans l'administration</h2>
                <p>Cette interface vous permettra de gérer le contenu de votre site.</p>
                <p style="margin-top: 20px; color: #667eea; font-weight: 600;">🚧 Interface en construction 🚧</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3 id="actualites-count">-</h3>
                    <p>Actualités</p>
                </div>
                <div class="stat-card">
                    <h3>-</h3>
                    <p>Médias</p>
                </div>
                <div class="stat-card">
                    <h3>-</h3>
                    <p>Utilisateurs</p>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Charger le nombre d'actualités
        fetch('/api/actualites')
            .then(response => response.json())
            .then(data => {
                document.getElementById('actualites-count').textContent = data.length;
            })
            .catch(error => {
                console.error('Erreur:', error);
            });
    </script>
</body>
</html>

<?php /**PATH C:\Users\HP ZBOOK\Desktop\internet - Copie\backend\resources\views/admin/index.blade.php ENDPATH**/ ?>