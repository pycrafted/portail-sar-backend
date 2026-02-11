<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(isset($appelOffre) ? 'Modifier' : 'Créer'); ?> un Appel d'Offres - Admin SAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            <?php echo e(isset($appelOffre) ? 'Modifier' : 'Créer'); ?> un Appel d'Offres
                        </h1>
                    </div>
                    <a href="<?php echo e(route('admin.appel-offres.index')); ?>" 
                       class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg font-medium transition-colors">
                        ← Retour à la liste
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <form action="<?php echo e(isset($appelOffre) ? route('admin.appel-offres.update', $appelOffre->id) : route('admin.appel-offres.store')); ?>" 
                  method="POST" 
                  enctype="multipart/form-data"
                  class="bg-white rounded-lg shadow p-8 space-y-6">
                <?php echo csrf_field(); ?>
                <?php if(isset($appelOffre)): ?>
                    <?php echo method_field('PUT'); ?>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Référence -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Référence *</label>
                    <input type="text" 
                           name="reference" 
                           value="<?php echo e(old('reference', $appelOffre->reference ?? '')); ?>"
                           placeholder="AO-SAR-2026-001"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                           required>
                    <p class="mt-1 text-sm text-gray-500">Format: AO-SAR-ANNÉE-NUMÉRO</p>
                </div>

                <!-- Titre (FR) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre (Français) *</label>
                    <input type="text" 
                           name="title" 
                           value="<?php echo e(old('title', $appelOffre->title ?? '')); ?>"
                           placeholder="Fourniture d'équipements de raffinage"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                           required>
                </div>

                <!-- Titre (EN) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Titre (Anglais)</label>
                    <input type="text" 
                           name="title_en" 
                           value="<?php echo e(old('title_en', $appelOffre->title_en ?? '')); ?>"
                           placeholder="Supply of refining equipment"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                </div>

                <!-- Description (FR) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description (Français) *</label>
                    <textarea name="description" 
                              rows="4"
                              placeholder="Description détaillée de l'appel d'offres..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                              required><?php echo e(old('description', $appelOffre->description ?? '')); ?></textarea>
                </div>

                <!-- Description (EN) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description (Anglais)</label>
                    <textarea name="description_en" 
                              rows="4"
                              placeholder="Detailed tender description..."
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"><?php echo e(old('description_en', $appelOffre->description_en ?? '')); ?></textarea>
                </div>

                <!-- Catégorie et Budget -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie *</label>
                        <select name="category" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                                required>
                            <option value="">-- Sélectionner --</option>
                            <option value="equipment" <?php echo e((old('category', $appelOffre->category ?? '') === 'equipment') ? 'selected' : ''); ?>>Équipements</option>
                            <option value="services" <?php echo e((old('category', $appelOffre->category ?? '') === 'services') ? 'selected' : ''); ?>>Services</option>
                            <option value="supplies" <?php echo e((old('category', $appelOffre->category ?? '') === 'supplies') ? 'selected' : ''); ?>>Fournitures</option>
                            <option value="works" <?php echo e((old('category', $appelOffre->category ?? '') === 'works') ? 'selected' : ''); ?>>Travaux</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Budget estimé *</label>
                        <input type="text" 
                               name="budget" 
                               value="<?php echo e(old('budget', $appelOffre->budget ?? '')); ?>"
                               placeholder="150 000 000 FCFA"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               required>
                    </div>
                </div>

                <!-- Dates -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date de publication *</label>
                        <input type="date" 
                               name="publish_date" 
                               value="<?php echo e(old('publish_date', isset($appelOffre) ? $appelOffre->publish_date->format('Y-m-d') : '')); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date limite *</label>
                        <input type="date" 
                               name="deadline" 
                               value="<?php echo e(old('deadline', isset($appelOffre) ? $appelOffre->deadline->format('Y-m-d') : '')); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                               required>
                    </div>
                </div>

                <!-- Statut -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Statut *</label>
                    <select name="status" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                            required>
                        <option value="active" <?php echo e((old('status', $appelOffre->status ?? 'active') === 'active') ? 'selected' : ''); ?>>Actif</option>
                        <option value="closed" <?php echo e((old('status', $appelOffre->status ?? '') === 'closed') ? 'selected' : ''); ?>>Fermé</option>
                    </select>
                </div>

                <!-- Documents existants -->
                <?php if(isset($appelOffre) && $appelOffre->documents): ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Documents actuels</label>
                        <div class="space-y-2">
                            <?php $__currentLoopData = $appelOffre->documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                        </svg>
                                        <span class="text-sm font-medium"><?php echo e($doc['name']); ?></span>
                                        <span class="text-xs text-gray-500">(<?php echo e($doc['size']); ?>)</span>
                                    </div>
                                    <a href="<?php echo e(Storage::url($doc['path'])); ?>" 
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                        Télécharger
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Upload nouveaux documents -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <?php echo e(isset($appelOffre) ? 'Ajouter des documents' : 'Documents (PDF, DOCX, XLSX)'); ?>

                    </label>
                    <input type="file" 
                           name="documents[]" 
                           multiple
                           accept=".pdf,.doc,.docx,.xls,.xlsx"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <p class="mt-1 text-sm text-gray-500">Vous pouvez sélectionner plusieurs fichiers</p>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                    <a href="<?php echo e(route('admin.appel-offres.index')); ?>" 
                       class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Annuler
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                        <?php echo e(isset($appelOffre) ? 'Mettre à jour' : 'Créer l\'appel d\'offres'); ?>

                    </button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/appel-offres-form.blade.php ENDPATH**/ ?>