

<?php $__env->startSection('title', 'Demande #' . $demande->id); ?>

<?php $__env->startSection('content'); ?>
    <div class="mb-6 flex items-center gap-3">
        <a href="<?php echo e(route('admin.demande-agrements.index')); ?>"
           class="text-sm text-slate-500 hover:text-slate-700">← Retour à la liste</a>
        <span class="text-slate-300">/</span>
        <span class="text-sm font-medium text-slate-700">Demande #<?php echo e($demande->id); ?> — <?php echo e($demande->company_name); ?></span>
    </div>

    <?php if(session('success')): ?>
        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-semibold">✓</span>
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        
        <div class="lg:col-span-2 space-y-6">

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">En-tête & Contacts</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Entreprise</span><p class="font-medium text-slate-900"><?php echo e($demande->company_name); ?></p></div>
                    <div><span class="text-slate-500">Activité principale</span><p class="font-medium text-slate-900"><?php echo e($demande->activite_principale ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Activité concernée</span><p class="font-medium text-slate-900"><?php echo e($demande->activite_concernee ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Marques représentées</span><p class="font-medium text-slate-900"><?php echo e($demande->marques_rep ?: '—'); ?></p></div>
                </div>
                <?php if($demande->domaines): ?>
                    <div class="mt-3">
                        <span class="text-xs text-slate-500">Domaines</span>
                        <div class="flex flex-wrap gap-1.5 mt-1">
                            <?php $__currentLoopData = $demande->domaines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-xs"><?php echo e($d); ?></span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if($demande->contacts): ?>
                    <div class="mt-4">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Contacts</span>
                        <div class="mt-2 overflow-x-auto">
                            <table class="min-w-full text-xs">
                                <thead><tr class="text-slate-400">
                                    <th class="py-1 pr-3 text-left font-medium">Rôle</th>
                                    <th class="py-1 pr-3 text-left font-medium">Nom</th>
                                    <th class="py-1 pr-3 text-left font-medium">Téléphone</th>
                                    <th class="py-1 text-left font-medium">Email</th>
                                </tr></thead>
                                <tbody>
                                    <?php $__currentLoopData = $demande->contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="border-t border-slate-100">
                                            <td class="py-1 pr-3 text-slate-500"><?php echo e(['Directeur','Resp. Commercial','Resp. Technique','Resp. Qualité / Sécurité'][$i] ?? ''); ?></td>
                                            <td class="py-1 pr-3 text-slate-800"><?php echo e($c['nom'] ?? ''); ?> <?php echo e($c['prenom'] ?? ''); ?></td>
                                            <td class="py-1 pr-3 text-slate-800"><?php echo e($c['telephone'] ?? '—'); ?></td>
                                            <td class="py-1 text-slate-800"><?php echo e($c['email'] ?? '—'); ?></td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-4 grid grid-cols-2 gap-3 text-sm border-t border-slate-100 pt-3">
                    <div><span class="text-slate-500">Signataire</span><p class="font-medium text-slate-900"><?php echo e($demande->sig_nom); ?> <?php echo e($demande->sig_prenom); ?></p></div>
                    <div><span class="text-slate-500">Fonction</span><p class="font-medium text-slate-900"><?php echo e($demande->sig_fonction ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Tél signataire</span><p class="font-medium text-slate-900"><?php echo e($demande->sig_tel ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Email signataire</span><p class="font-medium text-slate-900"><?php echo e($demande->sig_email); ?></p></div>
                    <div><span class="text-slate-500">Date signature</span><p class="font-medium text-slate-900"><?php echo e($demande->sig_date?->format('d/m/Y') ?: '—'); ?></p></div>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Informations Générales</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Raison sociale</span><p class="font-medium text-slate-900"><?php echo e($demande->raison_sociale); ?></p></div>
                    <div><span class="text-slate-500">Statut juridique</span><p class="font-medium text-slate-900"><?php echo e($demande->statut_juridique); ?></p></div>
                    <div class="col-span-2"><span class="text-slate-500">Adresse</span><p class="font-medium text-slate-900"><?php echo e($demande->adresse); ?></p></div>
                    <div><span class="text-slate-500">Ville</span><p class="font-medium text-slate-900"><?php echo e($demande->ville ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Pays</span><p class="font-medium text-slate-900"><?php echo e($demande->pays ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Téléphone</span><p class="font-medium text-slate-900"><?php echo e($demande->telephone); ?></p></div>
                    <div><span class="text-slate-500">Site web</span><p class="font-medium text-slate-900"><?php echo e($demande->site_web ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">RC</span><p class="font-medium text-slate-900"><?php echo e($demande->num_rc ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">NINEA</span><p class="font-medium text-slate-900"><?php echo e($demande->ninea ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Capital (F CFA)</span><p class="font-medium text-slate-900"><?php echo e($demande->capital ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Groupe</span><p class="font-medium text-slate-900"><?php echo e($demande->appartient_groupe === 'oui' ? 'Oui — ' . $demande->nom_groupe : 'Non'); ?></p></div>
                </div>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Activités & RH</h3>

                <?php if($demande->fournisseurs): ?>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Principaux fournisseurs</p>
                    <div class="overflow-x-auto mb-4">
                        <table class="min-w-full text-xs">
                            <thead><tr class="text-slate-400">
                                <th class="py-1 pr-3 text-left font-medium">Fournisseur</th>
                                <th class="py-1 pr-3 text-left font-medium">N (%)</th>
                                <th class="py-1 pr-3 text-left font-medium">N-1 (%)</th>
                                <th class="py-1 text-left font-medium">N-2 (%)</th>
                            </tr></thead>
                            <tbody>
                                <?php $__currentLoopData = $demande->fournisseurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($f['nom'] ?? false): ?>
                                    <tr class="border-t border-slate-100">
                                        <td class="py-1 pr-3 text-slate-800"><?php echo e($f['nom']); ?></td>
                                        <td class="py-1 pr-3 text-slate-800"><?php echo e($f['pctN1'] ?? '—'); ?></td>
                                        <td class="py-1 pr-3 text-slate-800"><?php echo e($f['pctN2'] ?? '—'); ?></td>
                                        <td class="py-1 text-slate-800"><?php echo e($f['pctN3'] ?? '—'); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <?php if($demande->rh): ?>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Ressources Humaines</p>
                    <div class="grid grid-cols-3 gap-2 text-xs mb-4">
                        <?php $rh = $demande->rh; ?>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Salariés Cadres</p>
                            <p class="font-semibold text-slate-800"><?php echo e($rh['salariesCadres'] ?? '—'); ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Salariés AM</p>
                            <p class="font-semibold text-slate-800"><?php echo e($rh['salariesAM'] ?? '—'); ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Salariés Ouvriers</p>
                            <p class="font-semibold text-slate-800"><?php echo e($rh['salariesOuvriers'] ?? '—'); ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Intérim Cadres</p>
                            <p class="font-semibold text-slate-800"><?php echo e($rh['interimCadres'] ?? '—'); ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Intérim AM</p>
                            <p class="font-semibold text-slate-800"><?php echo e($rh['interimAM'] ?? '—'); ?></p>
                        </div>
                        <div class="rounded-lg border border-slate-100 p-2 text-center">
                            <p class="text-slate-500">Intérim Ouvriers</p>
                            <p class="font-semibold text-slate-800"><?php echo e($rh['interimOuvriers'] ?? '—'); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            
            <?php if($demande->experiences): ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Maintenance & Expériences</h3>
                <div class="overflow-x-auto mb-4">
                    <table class="min-w-full text-xs">
                        <thead><tr class="text-slate-400">
                            <th class="py-1 pr-3 text-left font-medium">Société</th>
                            <th class="py-1 text-left font-medium">Descriptif de la mission</th>
                        </tr></thead>
                        <tbody>
                            <?php $__currentLoopData = $demande->experiences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($e['societe'] ?? false): ?>
                                <tr class="border-t border-slate-100">
                                    <td class="py-1 pr-3 text-slate-800"><?php echo e($e['societe']); ?></td>
                                    <td class="py-1 text-slate-800"><?php echo e($e['descriptif'] ?? '—'); ?></td>
                                </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Supervision organisée</span><p class="font-medium text-slate-900"><?php echo e($demande->supervision_org ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Superviseur présent sur site</span><p class="font-medium text-slate-900"><?php echo e($demande->supervision_presence ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Rapports accidents disponibles</span><p class="font-medium text-slate-900"><?php echo e($demande->accidents_rapports ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Système prévention risques</span><p class="font-medium text-slate-900"><?php echo e($demande->qualif_prevention ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">EPI adéquats</span><p class="font-medium text-slate-900"><?php echo e($demande->epi_adequats ?: '—'); ?></p></div>
                </div>
            </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Qualité & Environnement</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-slate-500">Référentiel reconnu</span><p class="font-medium text-slate-900"><?php echo e($demande->referentiel_reconnu ?: '—'); ?><?php echo e($demande->referentiel_lequel ? ' — ' . $demande->referentiel_lequel : ''); ?></p></div>
                    <div><span class="text-slate-500">ISO 14001</span><p class="font-medium text-slate-900"><?php echo e($demande->iso14001 ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">SIES/ISRS</span><p class="font-medium text-slate-900"><?php echo e($demande->sies_isrs ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">MASE</span><p class="font-medium text-slate-900"><?php echo e($demande->mase ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Autre système</span><p class="font-medium text-slate-900"><?php echo e($demande->autre_systeme ?: '—'); ?><?php echo e($demande->autre_systeme_prec ? ' — ' . $demande->autre_systeme_prec : ''); ?></p></div>
                    <div><span class="text-slate-500">Politique sécurité</span><p class="font-medium text-slate-900"><?php echo e($demande->politique_secu ?: '—'); ?></p></div>
                    <div><span class="text-slate-500">Carnets accidents CSS</span><p class="font-medium text-slate-900"><?php echo e($demande->carnets_accidents ?: '—'); ?><?php echo e($demande->carnets_numeros ? ' — ' . $demande->carnets_numeros : ''); ?></p></div>
                </div>
            </div>

            
            <?php $files = $demande->getUploadedFiles(); ?>
            <?php if(count($files) > 0): ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-4">Pièces jointes (<?php echo e(count($files)); ?>)</h3>
                <div class="space-y-2">
                    <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between py-2 px-3 rounded-xl border border-slate-100 bg-slate-50/50">
                            <span class="text-sm text-slate-700"><?php echo e($file['label']); ?></span>
                            <a href="<?php echo e(config('app.url') . '/storage/' . $file['path']); ?>"
                               target="_blank"
                               class="text-xs font-medium text-red-600 hover:text-red-700 hover:underline">
                                Télécharger
                            </a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

        
        <div class="space-y-5">
            
            <?php
                $color = $demande->status_color;
                $bgMap = ['amber'=>'bg-amber-100 text-amber-800','sky'=>'bg-sky-100 text-sky-800','emerald'=>'bg-emerald-100 text-emerald-800','red'=>'bg-red-100 text-red-800'];
            ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 mb-2">Statut actuel</p>
                <span class="inline-flex px-3 py-1 rounded-full text-sm font-semibold <?php echo e($bgMap[$color] ?? 'bg-slate-100 text-slate-800'); ?>">
                    <?php echo e($demande->status_label); ?>

                </span>
                <p class="text-xs text-slate-400 mt-2">Soumise le <?php echo e($demande->created_at->format('d/m/Y à H:i')); ?></p>
            </div>

            
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-3">Mettre à jour le statut</h3>
                <form action="<?php echo e(route('admin.demande-agrements.update-status', $demande->id)); ?>" method="POST" class="space-y-3">
                    <?php echo csrf_field(); ?>
                    <select name="status"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-red-500 focus:outline-none">
                        <option value="pending"  <?php echo e($demande->status === 'pending'  ? 'selected' : ''); ?>>En attente</option>
                        <option value="reviewed" <?php echo e($demande->status === 'reviewed' ? 'selected' : ''); ?>>En cours d'examen</option>
                        <option value="approved" <?php echo e($demande->status === 'approved' ? 'selected' : ''); ?>>Approuvée</option>
                        <option value="rejected" <?php echo e($demande->status === 'rejected' ? 'selected' : ''); ?>>Rejetée</option>
                    </select>
                    <textarea name="admin_notes" rows="4"
                              placeholder="Notes internes (facultatif)…"
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-red-500 focus:outline-none resize-none"><?php echo e($demande->admin_notes); ?></textarea>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                        Enregistrer
                    </button>
                </form>
            </div>

            
            <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5">
                <h3 class="text-sm font-semibold text-slate-800 mb-2">Zone dangereuse</h3>
                <form action="<?php echo e(route('admin.demande-agrements.destroy', $demande->id)); ?>" method="POST"
                      onsubmit="return confirm('Supprimer définitivement cette demande et tous ses fichiers ?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center rounded-full border border-red-200 px-4 py-2 text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 transition-colors">
                        Supprimer la demande
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\hp\Desktop\internet\portail-sar-backend\resources\views/admin/demande-agrement-detail.blade.php ENDPATH**/ ?>