

<?php $__env->startSection('title', isset($offre) ? 'Modifier une offre d\'emploi' : 'Créer une offre d\'emploi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="flex items-start justify-between gap-4 mb-6 flex-wrap">
        <div>
            <h2 class="text-lg sm:text-xl font-semibold tracking-tight text-slate-900">
                <?php echo e(isset($offre) ? 'Modifier une offre d\'emploi' : 'Créer une offre d\'emploi'); ?>

            </h2>
            <p class="text-sm text-slate-500">
                Les offres actives s'affichent sur la page Recrutement du site.
            </p>
        </div>
        <a href="<?php echo e(route('admin.offre-emplois.index')); ?>"
           class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
            ← Retour à la liste
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <form action="<?php echo e(isset($offre) ? route('admin.offre-emplois.update', $offre->id) : route('admin.offre-emplois.store')); ?>"
              method="POST"
              class="space-y-6">
            <?php echo csrf_field(); ?>
            <?php if(isset($offre)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Titre (français) *</label>
                    <input type="text" name="title"
                           value="<?php echo e(old('title', $offre->title ?? '')); ?>"
                           placeholder="Ingénieur Procédés"
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Titre (anglais)</label>
                    <input type="text" name="title_en"
                           value="<?php echo e(old('title_en', $offre->title_en ?? '')); ?>"
                           placeholder="Process Engineer"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            
            <div class="w-48">
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Nombre de postes disponibles *</label>
                <input type="number" name="positions_count" min="1"
                       value="<?php echo e(old('positions_count', $offre->positions_count ?? 1)); ?>"
                       required
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
            </div>

            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Description (français) *</label>
                    <textarea name="description" rows="4" required
                              placeholder="Résumé du poste..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    ><?php echo e(old('description', $offre->description ?? '')); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Description (anglais)</label>
                    <textarea name="description_en" rows="4"
                              placeholder="Job summary..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    ><?php echo e(old('description_en', $offre->description_en ?? '')); ?></textarea>
                </div>
            </div>

            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Missions principales (français)
                        <span class="text-xs font-normal text-slate-400 ml-1">— une mission par ligne</span>
                    </label>
                    <textarea name="missions" rows="7"
                              placeholder="Mettre en œuvre le plan de communication&#10;Coordonner les actions de visibilité&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    ><?php echo e(old('missions', isset($offre) ? implode("\n", $offre->missions ?? []) : '')); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Missions principales (anglais)
                        <span class="text-xs font-normal text-slate-400 ml-1">— one mission per line</span>
                    </label>
                    <textarea name="missions_en" rows="7"
                              placeholder="Implement the communication plan&#10;Coordinate visibility actions&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    ><?php echo e(old('missions_en', isset($offre) ? implode("\n", $offre->missions_en ?? []) : '')); ?></textarea>
                </div>
            </div>

            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Profil recherché (français)
                        <span class="text-xs font-normal text-slate-400 ml-1">— un critère par ligne</span>
                    </label>
                    <textarea name="profile" rows="7"
                              placeholder="Bac +4/5 en communication&#10;5 à 7 ans d'expérience&#10;Excellentes capacités rédactionnelles&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    ><?php echo e(old('profile', isset($offre) ? implode("\n", $offre->profile ?? []) : '')); ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">
                        Profil recherché (anglais)
                        <span class="text-xs font-normal text-slate-400 ml-1">— one criterion per line</span>
                    </label>
                    <textarea name="profile_en" rows="7"
                              placeholder="Bachelor +4/5 in communication&#10;5 to 7 years experience&#10;Excellent writing skills&#10;..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100"
                    ><?php echo e(old('profile_en', isset($offre) ? implode("\n", $offre->profile_en ?? []) : '')); ?></textarea>
                </div>
            </div>

            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Type de contrat *</label>
                    <input type="text" name="contract_type"
                           value="<?php echo e(old('contract_type', $offre->contract_type ?? '')); ?>"
                           placeholder="CDI, CDD, Temporaire..."
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Département</label>
                    <input type="text" name="department"
                           value="<?php echo e(old('department', $offre->department ?? '')); ?>"
                           placeholder="Direction Technique, RH..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Localisation</label>
                    <input type="text" name="location"
                           value="<?php echo e(old('location', $offre->location ?? '')); ?>"
                           placeholder="Alger, Oran..."
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-800 mb-1.5">Date limite de candidature</label>
                    <input type="date" name="deadline"
                           value="<?php echo e(old('deadline', isset($offre) && $offre->deadline ? $offre->deadline->format('Y-m-d') : '')); ?>"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                </div>
            </div>

            
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Lien détail Odoo (bouton "Détails")</label>
                <input type="url" name="detail_url"
                       value="<?php echo e(old('detail_url', $offre->detail_url ?? '')); ?>"
                       placeholder="https://sar-sirh-....dev.odoo.com/fr/jobs/nom-du-poste-123"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
            </div>

            
            <div>
                <label class="block text-sm font-medium text-slate-800 mb-1.5">Statut *</label>
                <select name="status" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 shadow-sm focus:border-red-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-red-100">
                    <option value="active" <?php echo e(old('status', $offre->status ?? 'active') === 'active' ? 'selected' : ''); ?>>Actif (visible sur le site)</option>
                    <option value="closed" <?php echo e(old('status', $offre->status ?? '') === 'closed' ? 'selected' : ''); ?>>Fermé (masqué du site)</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="<?php echo e(route('admin.offre-emplois.index')); ?>"
                   class="inline-flex items-center rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="inline-flex items-center rounded-full bg-red-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-red-700 transition-colors">
                    <?php echo e(isset($offre) ? 'Mettre à jour' : 'Créer l\'offre'); ?>

                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/offre-emploi-form.blade.php ENDPATH**/ ?>