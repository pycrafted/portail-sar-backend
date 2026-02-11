<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Gestion des Actualités - Administration SAR</title>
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
            --success: #10b981;
            --danger: #ef4444;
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
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .page-header h2 {
            color: var(--foreground);
            font-size: 1.875rem;
            font-weight: 600;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 0.5rem;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 2px 4px rgba(229, 38, 33, 0.2);
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(229, 38, 33, 0.3);
        }
        
        .btn-secondary {
            background: var(--muted);
            color: white;
        }
        
        .btn-secondary:hover {
            background: #4b5563;
        }
        
        .btn-danger {
            background: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
        
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid var(--success);
        }
        
        .table-container {
            background: var(--card);
            border-radius: 0.5rem;
            border: 1px solid var(--border);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: var(--background);
        }
        
        th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: var(--foreground);
            border-bottom: 2px solid var(--border);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        td {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        
        tbody tr:hover {
            background: var(--background);
        }
        
        tbody tr:last-child td {
            border-bottom: none;
        }
        
        .actualite-image {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 0.375rem;
        }
        
        .actualite-title {
            font-weight: 500;
            color: var(--foreground);
            margin-bottom: 0.25rem;
        }
        
        .actualite-date {
            font-size: 0.875rem;
            color: var(--muted);
        }
        
        .actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--card);
            border-radius: 0.5rem;
            border: 1px solid var(--border);
        }
        
        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--foreground);
            font-weight: 600;
        }
        
        .empty-state p {
            font-size: 1rem;
            line-height: 1.6;
            color: var(--muted);
            margin-bottom: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .admin-content {
                padding: 1rem;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .admin-nav a {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }
            
            table {
                font-size: 0.875rem;
            }
            
            th, td {
                padding: 0.75rem 1rem;
            }
            
            .actions {
                flex-direction: column;
            }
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
                    <li><a href="<?php echo e(route('admin.index')); ?>">Accueil</a></li>
                    <li><a href="<?php echo e(route('admin.actualites')); ?>" class="active">Actualités</a></li>
                    <li><a href="#" onclick="alert('À venir'); return false;">Médias</a></li>
                    <li><a href="#" onclick="alert('À venir'); return false;">Paramètres</a></li>
                </ul>
            </div>
        </nav>
        
        <main class="admin-content">
            <div class="page-header">
                <h2>Gestion des Actualités</h2>
                <a href="<?php echo e(route('admin.actualites.create')); ?>" class="btn btn-primary">
                    + Ajouter une actualité
                </a>
            </div>
            
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <span>✓</span>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>
            
            <?php if($actualites->count() > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Titre</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $actualites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actualite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <?php if($actualite->image): ?>
                                            <img src="<?php echo e(asset('media/' . $actualite->image)); ?>" alt="<?php echo e($actualite->title); ?>" class="actualite-image">
                                        <?php else: ?>
                                            <div style="width: 80px; height: 60px; background: var(--border); border-radius: 0.375rem; display: flex; align-items: center; justify-content: center; color: var(--muted); font-size: 0.75rem;">
                                                Pas d'image
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="actualite-title"><?php echo e($actualite->title); ?></div>
                                        <div class="actualite-date"><?php echo e($actualite->date ? $actualite->date->format('d/m/Y') : 'Date non définie'); ?></div>
                                    </td>
                                    <td>
                                        <?php echo e($actualite->date ? $actualite->date->format('d/m/Y') : 'Date non définie'); ?>

                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="<?php echo e(route('admin.actualites.edit', $actualite->id)); ?>" class="btn btn-secondary btn-sm">
                                                Modifier
                                            </a>
                                            <form action="<?php echo e(route('admin.actualites.destroy', $actualite->id)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>📰 Aucune actualité</h3>
                    <p>Il n'y a pas encore d'actualités dans la base de données.</p>
                    <a href="<?php echo e(route('admin.actualites.create')); ?>" class="btn btn-primary">
                        + Créer votre première actualité
                    </a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\Users\HP ZBOOK\Desktop\internet - Copie\backend\resources\views/admin/actualites.blade.php ENDPATH**/ ?>