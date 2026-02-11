<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($actualite ? 'Modifier' : 'Créer'); ?> une Actualité - Administration SAR</title>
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
            --background: #fafafa;
            --foreground: #1a1a1a;
            --card: #ffffff;
            --border: #e5e5e5;
            --muted: #6b7280;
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
            max-width: 1000px;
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
        
        .form-container {
            background: var(--card);
            border-radius: 0.5rem;
            border: 1px solid var(--border);
            padding: 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--foreground);
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(229, 38, 33, 0.1);
        }
        
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .form-group small {
            display: block;
            margin-top: 0.25rem;
            color: var(--muted);
            font-size: 0.875rem;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border);
        }
        
        .image-preview {
            margin-top: 1rem;
            max-width: 300px;
        }
        
        .image-preview img {
            width: 100%;
            height: auto;
            border-radius: 0.5rem;
            border: 1px solid var(--border);
        }
        
        .tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--border);
        }
        
        .tab {
            padding: 0.75rem 1.5rem;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            color: var(--muted);
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            transition: all 0.3s ease;
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        @media (max-width: 768px) {
            .admin-content {
                padding: 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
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
                <h2><?php echo e($actualite ? 'Modifier' : 'Créer'); ?> une Actualité</h2>
                <a href="<?php echo e(route('admin.actualites')); ?>" class="btn btn-secondary">
                    ← Retour à la liste
                </a>
            </div>
            
            <div class="form-container">
                <form action="<?php echo e($actualite ? route('admin.actualites.update', $actualite->id) : route('admin.actualites.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php if($actualite): ?>
                        <?php echo method_field('PUT'); ?>
                    <?php endif; ?>
                    
                    <div class="tabs">
                        <button type="button" class="tab active" onclick="switchTab('fr')">Français</button>
                        <button type="button" class="tab" onclick="switchTab('en')">Anglais (optionnel)</button>
                    </div>
                    
                    <!-- Contenu français -->
                    <div id="tab-fr" class="tab-content active">
                        <div class="form-group">
                            <label for="title">Titre (français) *</label>
                            <input type="text" id="title" name="title" value="<?php echo e(old('title', $actualite->title ?? '')); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="content">Contenu (français) *</label>
                            <textarea id="content" name="content" required><?php echo e(old('content', $actualite->content ?? '')); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Contenu anglais -->
                    <div id="tab-en" class="tab-content">
                        <div class="form-group">
                            <label for="title_en">Titre (anglais)</label>
                            <input type="text" id="title_en" name="title_en" value="<?php echo e(old('title_en', $actualite->title_en ?? '')); ?>">
                            <small>Si non renseigné, le titre français sera utilisé</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="content_en">Contenu (anglais)</label>
                            <textarea id="content_en" name="content_en"><?php echo e(old('content_en', $actualite->content_en ?? '')); ?></textarea>
                            <small>Si non renseigné, le contenu français sera utilisé</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Date *</label>
                        <input type="date" id="date" name="date" value="<?php echo e(old('date', $actualite && $actualite->date ? $actualite->date->format('Y-m-d') : date('Y-m-d'))); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                        <small>Formats acceptés : JPEG, PNG, JPG, GIF (max 2MB)</small>
                        
                        <?php if($actualite && $actualite->image): ?>
                            <div class="image-preview">
                                <p style="margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--muted);">Image actuelle :</p>
                                <img src="<?php echo e(asset('media/' . $actualite->image)); ?>" alt="Image actuelle" id="current-image">
                            </div>
                        <?php endif; ?>
                        
                        <div class="image-preview" id="new-image-preview" style="display: none;">
                            <p style="margin-bottom: 0.5rem; font-size: 0.875rem; color: var(--muted);">Nouvelle image :</p>
                            <img id="preview" src="" alt="Aperçu">
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo e($actualite ? 'Mettre à jour' : 'Créer'); ?> l'actualité
                        </button>
                        <a href="<?php echo e(route('admin.actualites')); ?>" class="btn btn-secondary">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script>
        function switchTab(lang) {
            // Masquer tous les contenus
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Masquer tous les onglets
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Afficher le contenu sélectionné
            document.getElementById('tab-' + lang).classList.add('active');
            
            // Activer l'onglet sélectionné
            event.target.classList.add('active');
        }
        
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                    document.getElementById('new-image-preview').style.display = 'block';
                    if (document.getElementById('current-image')) {
                        document.getElementById('current-image').style.display = 'none';
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>








<?php /**PATH C:\Users\HP ZBOOK\Desktop\internet - Copie\backend\resources\views/admin/actualites-form.blade.php ENDPATH**/ ?>